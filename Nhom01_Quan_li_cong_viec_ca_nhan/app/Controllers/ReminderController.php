<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Models\Reminder;
use App\Models\Task;
use PDO;

final class ReminderController extends Controller
{
    private Reminder $reminders;
    private Task $tasks;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->reminders = new Reminder($db);
        $this->tasks = new Task($db);
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $statusFilter = (string)($_GET['status'] ?? '');
        $editId = (int)($_GET['edit_id'] ?? 0);
        $editing = $editId > 0 ? $this->reminders->find($editId, $userId, $isAdmin) : null;

        $this->render('reminders/index', [
            'title' => 'Quản lý nhắc nhở',
            'reminders' => $this->reminders->allForUser($userId, $isAdmin, $statusFilter),
            'tasks' => $this->tasks->allForUser($userId, $isAdmin),
            'editing' => $editing,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function save(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $id = (int)($_POST['id'] ?? 0);
        $taskId = (int)($_POST['task_id'] ?? 0);
        $remindAtRaw = trim((string)($_POST['remind_at'] ?? ''));
        $note = trim((string)($_POST['note'] ?? ''));
        $status = (string)($_POST['status'] ?? 'Chưa nhắc');
        $validStatuses = ['Chưa nhắc', 'Đã nhắc', 'Đã hủy'];

        $remindAt = str_replace('T', ' ', $remindAtRaw);
        if (strlen($remindAt) === 16) {
            $remindAt .= ':00';
        }

        $task = $this->tasks->find($taskId, $userId, $isAdmin);
        if (!$task || $remindAtRaw === '' || strtotime($remindAt) === false || !in_array($status, $validStatuses, true)) {
            Helpers::flash('Dữ liệu nhắc nhở không hợp lệ. Vui lòng chọn công việc hợp lệ và thời gian đúng.');
            $this->redirect($id ? '?page=reminders&edit_id=' . $id : '?page=reminders');
        }

        if (mb_strlen($note, 'UTF-8') > 255) {
            $note = mb_substr($note, 0, 255, 'UTF-8');
        }

        if ($id > 0) {
            if (!$this->reminders->find($id, $userId, $isAdmin)) {
                http_response_code(403);
                exit('Bạn không có quyền sửa nhắc nhở này.');
            }
            $this->reminders->update($id, $userId, $taskId, $remindAt, $note, $status, $isAdmin);
            Helpers::log('UPDATE_REMINDER', "ID=$id | Task#$taskId | $remindAt");
            Helpers::flash('Đã cập nhật nhắc nhở.');
        } else {
            $ownerId = $isAdmin ? (int)$task['user_id'] : $userId;
            $this->reminders->create($taskId, $ownerId, $remindAt, $note, $status);
            Helpers::log('CREATE_REMINDER', "Task#$taskId | $remindAt");
            Helpers::flash('Đã tạo nhắc nhở mới.');
        }

        $this->redirect('?page=reminders');
    }

    public function delete(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $id = (int)($_POST['id'] ?? 0);

        if (!$this->reminders->delete($id, (int)$user['id'], Helpers::isAdmin())) {
            http_response_code(403);
            exit('Bạn không có quyền xóa nhắc nhở này.');
        }

        Helpers::log('DELETE_REMINDER', "ID=$id");
        Helpers::flash('Đã xóa nhắc nhở.');
        $this->redirect('?page=reminders');
    }

    public function ajaxStatus(): void
    {
        $user = Helpers::user();
        if (!$user) {
            $this->json(['ok' => false, 'message' => 'Bạn cần đăng nhập.'], 401);
        }
        if (!Helpers::verifyCsrf()) {
            $this->json(['ok' => false, 'message' => 'CSRF không hợp lệ'], 403);
        }

        $id = (int)($_POST['id'] ?? 0);
        $nextStatus = (string)($_POST['status'] ?? 'Đã nhắc');
        if (!in_array($nextStatus, ['Chưa nhắc', 'Đã nhắc', 'Đã hủy'], true)) {
            $this->json(['ok' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
        }

        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();
        if (!$this->reminders->find($id, $userId, $isAdmin)) {
            $this->json(['ok' => false, 'message' => 'Không có quyền thao tác'], 403);
        }

        $this->reminders->updateStatus($id, $userId, $nextStatus, $isAdmin);
        Helpers::log('AJAX_REMINDER_STATUS', "ID=$id -> $nextStatus");

        $this->json([
            'ok' => true,
            'status' => $nextStatus,
            'pending_count' => $this->reminders->countPending($userId, $isAdmin),
        ]);
    }
}
