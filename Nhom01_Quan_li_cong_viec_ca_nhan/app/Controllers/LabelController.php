<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Models\Label;
use App\Models\Task;
use PDO;
use PDOException;

final class LabelController extends Controller
{
    private Label $labels;
    private Task $tasks;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->labels = new Label($db);
        $this->tasks = new Task($db);
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $this->render('labels/index', [
            'title' => 'Quản lý nhãn',
            'labels' => $this->labels->allForUser((int)$user['id'], Helpers::isAdmin()),
        ]);
    }

    public function form(): void
    {
        $user = $this->requireAuth();
        $id = max(0, (int)($_GET['id'] ?? 0));
        $label = $id ? $this->labels->find($id, (int)$user['id'], Helpers::isAdmin()) : null;

        if ($id && !$label) {
            http_response_code(404);
            exit('Nhãn không tồn tại hoặc bạn không có quyền truy cập.');
        }

        $this->render('labels/form', [
            'title' => $id ? 'Chỉnh sửa nhãn' : 'Tạo nhãn',
            'label' => $label,
        ]);
    }

    public function save(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $id = max(0, (int)($_POST['id'] ?? 0));
        $name = trim((string)($_POST['name'] ?? ''));
        $color = strtoupper(trim((string)($_POST['color'] ?? '#6366F1')));

        if ($name === '' || mb_strlen($name, 'UTF-8') > 100 || !preg_match('/^#[0-9A-F]{6}$/', $color)) {
            Helpers::flash('Tên nhãn không được để trống (tối đa 100 ký tự) và phải chọn mã màu HEX hợp lệ.');
            $this->redirect($id ? '?page=label_form&id=' . $id : '?page=label_form');
        }

        try {
            if ($id > 0) {
                if (!$this->labels->find($id, $userId, $isAdmin)) {
                    http_response_code(404);
                    exit('Nhãn không tồn tại hoặc bạn không có quyền chỉnh sửa.');
                }
                $this->labels->update($id, $userId, $name, $color, $isAdmin);
                Helpers::log('UPDATE_LABEL', "ID=$id | $name");
                Helpers::flash('Đã cập nhật nhãn.');
            } else {
                $newId = $this->labels->create($userId, $name, $color);
                Helpers::log('CREATE_LABEL', "ID=$newId | $name");
                Helpers::flash('Đã tạo nhãn mới.');
            }
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Helpers::flash('Tên nhãn này đã tồn tại trong tài khoản của bạn.');
                $this->redirect($id ? '?page=label_form&id=' . $id : '?page=label_form');
            }
            throw $e;
        }

        $this->redirect('?page=labels');
    }

    public function delete(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $id = max(0, (int)($_POST['id'] ?? 0));

        if (!$this->labels->delete($id, (int)$user['id'], Helpers::isAdmin())) {
            http_response_code(404);
            exit('Nhãn không tồn tại hoặc bạn không có quyền xóa.');
        }

        Helpers::log('DELETE_LABEL', "ID=$id");
        Helpers::flash('Đã xóa nhãn.');
        $this->redirect('?page=labels');
    }

    public function taskLabels(): void
    {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $tasks = $this->tasks->allForUser($userId, $isAdmin);
        $selectedMap = [];
        foreach ($tasks as $t) {
            $selectedMap[(int)$t['id']] = $this->tasks->getLabelIds((int)$t['id']);
        }

        $this->render('task_labels/index', [
            'title' => 'Gắn nhãn công việc',
            'labels' => $this->labels->allForUser($userId, $isAdmin),
            'tasks' => $tasks,
            'selectedMap' => $selectedMap,
        ]);
    }

    public function saveTaskLabels(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $taskId = max(0, (int)($_POST['task_id'] ?? 0));
        if (!$this->tasks->find($taskId, $userId, $isAdmin)) {
            http_response_code(404);
            exit('Công việc không tồn tại hoặc không thuộc quyền của bạn.');
        }

        $rawIds = $_POST['label_ids'] ?? [];
        $labelIds = is_array($rawIds)
            ? array_values(array_unique(array_filter(array_map('intval', $rawIds), static fn($v) => $v > 0)))
            : [];

        if ($labelIds && $this->labels->countOwnedIds($userId, $labelIds, $isAdmin) !== count($labelIds)) {
            http_response_code(403);
            exit('Một hoặc nhiều nhãn không thuộc tài khoản của bạn.');
        }

        $this->tasks->syncLabels($taskId, $labelIds);
        Helpers::log('SET_TASK_LABELS', "Task ID=$taskId | Labels=" . implode(',', $labelIds));
        Helpers::flash('Đã cập nhật nhãn cho công việc.');
        $this->redirect('?page=task_labels');
    }
}
