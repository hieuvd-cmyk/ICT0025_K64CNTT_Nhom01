<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Models\Project;
use PDO;

final class ProjectController extends Controller
{
    private Project $projects;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->projects = new Project($db);
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $q = trim((string)($_GET['q'] ?? ''));
        $projects = $this->projects->allForUser((int)$user['id'], Helpers::isAdmin(), $q);

        $this->render('projects/index', [
            'title' => 'Quản lý dự án',
            'projects' => $projects,
            'q' => $q,
            'countProjects' => count($projects),
            'totalTasks' => array_sum(array_map(static fn($p) => (int)$p['total_tasks'], $projects)),
            'completedTasks' => array_sum(array_map(static fn($p) => (int)$p['completed_tasks'], $projects)),
        ]);
    }

    public function form(): void
    {
        $user = $this->requireAuth();
        $id = max(0, (int)($_GET['id'] ?? 0));
        $project = $id ? $this->projects->find($id, (int)$user['id'], Helpers::isAdmin()) : null;

        if ($id && !$project) {
            http_response_code(404);
            exit('Dự án không tồn tại hoặc bạn không có quyền truy cập.');
        }

        $this->render('projects/form', [
            'title' => $id ? 'Chỉnh sửa dự án' : 'Tạo dự án',
            'project' => $project,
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
        $description = trim((string)($_POST['description'] ?? ''));

        if ($name === '' || mb_strlen($name, 'UTF-8') > 150 || mb_strlen($description, 'UTF-8') > 10000) {
            Helpers::flash('Tên dự án không được để trống (tối đa 150 ký tự); mô tả tối đa 10.000 ký tự.');
            $this->redirect($id ? '?page=project_form&id=' . $id : '?page=project_form');
        }

        if ($id > 0) {
            if (!$this->projects->find($id, $userId, $isAdmin)) {
                http_response_code(404);
                exit('Dự án không tồn tại hoặc bạn không có quyền chỉnh sửa.');
            }
            $this->projects->update($id, $userId, $name, $description !== '' ? $description : null, $isAdmin);
            Helpers::log('UPDATE_PROJECT', "ID=$id | $name");
            Helpers::flash('Đã cập nhật dự án.');
        } else {
            $newId = $this->projects->create($userId, $name, $description !== '' ? $description : null);
            Helpers::log('CREATE_PROJECT', "ID=$newId | $name");
            Helpers::flash('Đã tạo dự án mới.');
        }

        $this->redirect('?page=projects');
    }

    public function delete(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $id = max(0, (int)($_POST['id'] ?? 0));

        if (!$this->projects->delete($id, (int)$user['id'], Helpers::isAdmin())) {
            http_response_code(404);
            exit('Dự án không tồn tại hoặc bạn không có quyền xóa.');
        }

        Helpers::log('DELETE_PROJECT', "ID=$id");
        Helpers::flash('Đã xóa dự án. Các công việc liên quan vẫn được giữ lại.');
        $this->redirect('?page=projects');
    }
}
