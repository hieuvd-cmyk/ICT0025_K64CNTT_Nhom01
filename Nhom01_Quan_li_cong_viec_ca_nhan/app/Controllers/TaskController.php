<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Models\Label;
use App\Models\Project;
use App\Models\Task;
use PDO;
use Throwable;

final class TaskController extends Controller
{
    private Task $tasks;
    private Project $projects;
    private Label $labels;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->tasks = new Task($db);
        $this->projects = new Project($db);
        $this->labels = new Label($db);
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $filters = [
            'q' => trim((string)($_GET['q'] ?? '')),
            'status' => (string)($_GET['status'] ?? ''),
            'priority' => (string)($_GET['priority'] ?? ''),
            'project_id' => (int)($_GET['project_id'] ?? 0),
        ];

        $this->render('tasks/index', [
            'title' => 'Công việc',
            'tasks' => $this->tasks->allForUser($userId, $isAdmin, $filters),
            'stats' => $this->tasks->getStats($userId, $isAdmin),
            'projects' => $this->projects->allForUser($userId, $isAdmin),
            'taskLabelsMap' => $this->tasks->getLabelsMapForUser($userId, $isAdmin),
            'filters' => $filters,
        ]);
    }

    public function createForm(): void
    {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $this->render('tasks/form', [
            'title' => 'Thêm công việc',
            'task' => null,
            'projects' => $this->projects->allForUser($userId, $isAdmin),
            'labels' => $this->labels->allForUser($userId, $isAdmin),
            'selectedLabelIds' => [],
        ]);
    }

    public function editForm(): void
    {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();
        $id = (int)($_GET['id'] ?? 0);

        $task = $this->tasks->find($id, $userId, $isAdmin);
        if (!$task) {
            http_response_code(404);
            exit('Công việc không tồn tại hoặc bạn không có quyền.');
        }

        $this->render('tasks/form', [
            'title' => 'Sửa công việc',
            'task' => $task,
            'projects' => $this->projects->allForUser($userId, $isAdmin),
            'labels' => $this->labels->allForUser($userId, $isAdmin),
            'selectedLabelIds' => $this->tasks->getLabelIds($id),
        ]);
    }

    public function save(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $id = (int)($_POST['id'] ?? 0);
        $title = trim((string)($_POST['title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $priority = (string)($_POST['priority'] ?? 'Trung bình');
        $status = (string)($_POST['status'] ?? 'Chưa thực hiện');
        $startDate = ($_POST['start_date'] ?? '') !== '' ? (string)$_POST['start_date'] : null;
        $dueDate = ($_POST['due_date'] ?? '') !== '' ? (string)$_POST['due_date'] : null;
        $projectId = (int)($_POST['project_id'] ?? 0);
        $projectIdVal = $projectId > 0 ? $projectId : null;

        $priorities = ['Thấp', 'Trung bình', 'Cao'];
        $statuses = ['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'];

        if ($title === '' || !in_array($priority, $priorities, true) || !in_array($status, $statuses, true) || ($startDate && $dueDate && $startDate > $dueDate)) {
            Helpers::flash('Dữ liệu không hợp lệ: cần tên công việc, mức ưu tiên/trạng thái đúng và ngày kết thúc không trước ngày bắt đầu.');
            $this->redirect($id ? '?page=edit&id=' . $id : '?page=create');
        }

        if ($projectIdVal !== null && !$this->projects->find($projectIdVal, $userId, $isAdmin)) {
            Helpers::flash('Dự án được chọn không hợp lệ.');
            $this->redirect($id ? '?page=edit&id=' . $id : '?page=create');
        }

        $rawLabelIds = $_POST['label_ids'] ?? [];
        $labelIds = is_array($rawLabelIds)
            ? array_values(array_unique(array_filter(array_map('intval', $rawLabelIds), static fn($v) => $v > 0)))
            : [];
        if ($labelIds && $this->labels->countOwnedIds($userId, $labelIds, $isAdmin) !== count($labelIds)) {
            Helpers::flash('Danh sách nhãn gắn kèm không hợp lệ.');
            $this->redirect($id ? '?page=edit&id=' . $id : '?page=create');
        }

        $payload = [
            'project_id' => $projectIdVal,
            'title' => $title,
            'description' => $description,
            'priority' => $priority,
            'status' => $status,
            'start_date' => $startDate,
            'due_date' => $dueDate,
        ];

        if ($id > 0) {
            if (!$this->tasks->find($id, $userId, $isAdmin)) {
                http_response_code(403);
                exit('Bạn không có quyền sửa công việc này.');
            }
            $this->tasks->update($id, $userId, $payload, $isAdmin);
            $this->tasks->syncLabels($id, $labelIds);
            Helpers::log('UPDATE_TASK', "ID=$id | $title");
            Helpers::flash('Đã cập nhật công việc.');
        } else {
            $newId = $this->tasks->create($userId, $payload);
            $this->tasks->syncLabels($newId, $labelIds);
            Helpers::log('CREATE_TASK', "ID=$newId | $title");
            Helpers::flash('Đã thêm công việc.');
        }

        $this->redirect('?page=tasks');
    }

    public function delete(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $id = (int)($_POST['id'] ?? 0);

        if (!$this->tasks->delete($id, (int)$user['id'], Helpers::isAdmin())) {
            http_response_code(403);
            exit('Bạn không có quyền xóa công việc này.');
        }

        Helpers::log('DELETE_TASK', "ID=$id");
        Helpers::flash('Đã xóa công việc.');
        $this->redirect('?page=tasks');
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
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $task = $this->tasks->find($id, $userId, $isAdmin);
        if (!$task) {
            $this->json(['ok' => false, 'message' => 'Không có quyền thao tác'], 403);
        }

        $next = $task['status'] === 'Hoàn thành' ? 'Chưa thực hiện' : 'Hoàn thành';
        $this->tasks->updateStatus($id, $userId, $next, $isAdmin);
        Helpers::log('AJAX_STATUS', "ID=$id -> $next");
        $this->json(['ok' => true, 'status' => $next]);
    }

    public function importForm(): void
    {
        $this->requireAuth();
        $this->render('tasks/import', ['title' => 'Nhập CSV']);
    }

    public function importCsv(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $userId = (int)$user['id'];

        if (empty($_FILES['csv']['tmp_name'])) {
            Helpers::flash('Hãy chọn tệp CSV.');
            $this->redirect('?page=import');
        }

        $f = fopen($_FILES['csv']['tmp_name'], 'r');
        $header = fgetcsv($f);
        $expected = ['title', 'description', 'priority', 'status', 'start_date', 'due_date'];

        if ($header && isset($header[0])) {
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
            $header = array_map(static fn($col) => strtolower(trim((string)$col)), $header);
        }

        if (!$header || $header !== $expected) {
            fclose($f);
            Helpers::flash('CSV sai tiêu đề. Hãy tải tệp mẫu.');
            $this->redirect('?page=import');
        }

        $count = 0;
        $errors = 0;
        $duplicates = 0;

        while (($row = fgetcsv($f)) !== false) {
            if (count($row) !== 6) {
                $errors++;
                continue;
            }
            [$title, $desc, $priority, $status, $start, $due] = array_map('trim', $row);
            $startVal = $start !== '' ? $start : null;
            $dueVal = $due !== '' ? $due : null;

            if (
                $title === ''
                || !in_array($priority, ['Thấp', 'Trung bình', 'Cao'], true)
                || !in_array($status, ['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'], true)
                || ($startVal && $dueVal && $startVal > $dueVal)
            ) {
                $errors++;
                continue;
            }

            if ($this->tasks->existsDuplicate($userId, $title, $dueVal)) {
                $duplicates++;
                continue;
            }

            try {
                $this->tasks->create($userId, [
                    'title' => $title,
                    'description' => $desc,
                    'priority' => $priority,
                    'status' => $status,
                    'start_date' => $startVal,
                    'due_date' => $dueVal,
                ]);
                $count++;
            } catch (Throwable $e) {
                $errors++;
            }
        }
        fclose($f);

        Helpers::log('IMPORT_CSV', "Thành công: $count, Trùng: $duplicates, Lỗi: $errors");
        Helpers::flash("Nhập CSV xong: $count dòng thành công, $duplicates dòng trùng bị bỏ qua, $errors dòng lỗi.");
        $this->redirect('?page=tasks');
    }

    public function exportCsv(): void
    {
        $user = $this->requireAuth();
        $rows = $this->tasks->allForUser((int)$user['id'], Helpers::isAdmin());
        Helpers::log('EXPORT_CSV', count($rows) . ' dòng');

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="cong_viec.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['title', 'description', 'priority', 'status', 'start_date', 'due_date']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['title'],
                $r['description'],
                $r['priority'],
                $r['status'],
                $r['start_date'],
                $r['due_date'],
            ]);
        }
        fclose($out);
        exit;
    }
}
