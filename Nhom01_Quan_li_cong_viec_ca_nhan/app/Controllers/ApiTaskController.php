<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Models\Project;
use App\Models\Task;
use PDO;

final class ApiTaskController extends Controller
{
    private Task $tasks;
    private Project $projects;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->tasks = new Task($db);
        $this->projects = new Project($db);
    }

    private function authApi(bool $checkCsrf = false): array
    {
        $user = Helpers::user();
        if (!$user) {
            $this->json(['success' => false, 'message' => 'Bạn cần đăng nhập.'], 401);
        }
        if ($checkCsrf && !Helpers::verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'CSRF token không hợp lệ.'], 403);
        }
        return $user;
    }

    public function index(): void
    {
        $user = $this->authApi(false);
        $data = $this->tasks->allForUser((int)$user['id'], Helpers::isAdmin());
        $this->json(['success' => true, 'data' => $data]);
    }

    public function show(string $id): void
    {
        $user = $this->authApi(false);
        $task = $this->tasks->find((int)$id, (int)$user['id'], Helpers::isAdmin());
        if (!$task) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy công việc.'], 404);
        }
        $this->json(['success' => true, 'data' => $task]);
    }

    public function store(): void
    {
        $user = $this->authApi(true);
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $input = $this->readJson();
        $data = $this->validate($input, $userId, $isAdmin);
        if (isset($data['error'])) {
            $this->json(['success' => false, 'message' => $data['error']], 422);
        }

        $newId = $this->tasks->create($userId, $data);
        Helpers::log('API_CREATE_TASK', "ID=$newId");
        $this->json([
            'success' => true,
            'message' => 'Đã tạo công việc.',
            'data' => $this->tasks->find($newId, $userId, $isAdmin),
        ], 201);
    }

    public function update(string $id): void
    {
        $user = $this->authApi(true);
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();
        $taskId = (int)$id;

        if (!$this->tasks->find($taskId, $userId, $isAdmin)) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy công việc.'], 404);
        }

        $input = $this->readJson();
        $data = $this->validate($input, $userId, $isAdmin);
        if (isset($data['error'])) {
            $this->json(['success' => false, 'message' => $data['error']], 422);
        }

        $this->tasks->update($taskId, $userId, $data, $isAdmin);
        Helpers::log('API_UPDATE_TASK', "ID=$taskId");
        $this->json([
            'success' => true,
            'message' => 'Đã cập nhật công việc.',
            'data' => $this->tasks->find($taskId, $userId, $isAdmin),
        ]);
    }

    public function destroy(string $id): void
    {
        $user = $this->authApi(true);
        $taskId = (int)$id;
        if (!$this->tasks->delete($taskId, (int)$user['id'], Helpers::isAdmin())) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy công việc hoặc không có quyền xóa.'], 404);
        }
        Helpers::log('API_DELETE_TASK', "ID=$taskId");
        $this->json(['success' => true, 'message' => 'Đã xóa công việc.']);
    }

    private function readJson(): array
    {
        $raw = file_get_contents('php://input') ?: '';
        $input = json_decode($raw, true);
        if (!is_array($input)) {
            $this->json(['success' => false, 'message' => 'Body phải là JSON hợp lệ.'], 400);
        }
        return $input;
    }

    private function validate(array $input, int $userId, bool $isAdmin): array
    {
        $title = trim((string)($input['title'] ?? ''));
        $priority = (string)($input['priority'] ?? 'Trung bình');
        $status = (string)($input['status'] ?? 'Chưa thực hiện');
        $start = ($input['start_date'] ?? '') !== '' ? (string)$input['start_date'] : null;
        $due = ($input['due_date'] ?? '') !== '' ? (string)$input['due_date'] : null;
        $projectId = isset($input['project_id']) && $input['project_id'] !== '' ? (int)$input['project_id'] : null;

        if ($title === '' || mb_strlen($title, 'UTF-8') > 255) {
            return ['error' => 'Tên công việc bắt buộc và tối đa 255 ký tự.'];
        }
        if (!in_array($priority, ['Thấp', 'Trung bình', 'Cao'], true)) {
            return ['error' => 'Mức ưu tiên không hợp lệ.'];
        }
        if (!in_array($status, ['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'], true)) {
            return ['error' => 'Trạng thái không hợp lệ.'];
        }
        foreach ([$start, $due] as $date) {
            if ($date !== null && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                return ['error' => 'Ngày phải có định dạng YYYY-MM-DD.'];
            }
        }
        if ($start && $due && $due < $start) {
            return ['error' => 'Ngày kết thúc không được trước ngày bắt đầu.'];
        }
        if ($projectId !== null && !$this->projects->find($projectId, $userId, $isAdmin)) {
            return ['error' => 'Dự án không tồn tại hoặc không thuộc quyền sở hữu.'];
        }

        return [
            'project_id' => $projectId,
            'title' => $title,
            'description' => trim((string)($input['description'] ?? '')),
            'priority' => $priority,
            'status' => $status,
            'start_date' => $start,
            'due_date' => $due,
        ];
    }
}
