<?php
/**
 * ProjectController - xử lý quản lý dự án
 * Giả định lớp cha Controller có hàm: view($tenView, $duLieu = [])
 * Các action: index, create, store, edit, update, delete
 */
class ProjectController extends Controller
{
    private $projectModel;

    public function __construct()
    {
        if (get_parent_class($this) && method_exists(get_parent_class($this), '__construct')) {
            parent::__construct();
        }
        if (empty($_SESSION['user_id'])) {
            $this->redirectTo('/login');
        }
        $this->projectModel = new Project();
    }

    /** Danh sách dự án */
    public function index()
    {
        $projects = $this->projectModel->getAllByUser($_SESSION['user_id']);
        $this->view('projects/index', [
            'title' => 'Dự án',
            'projects' => $projects,
        ]);
    }

    /** Form thêm dự án */
    public function create()
    {
        $this->view('projects/create', [
            'title' => 'Thêm dự án',
            'errors' => $_SESSION['errors'] ?? [],
            'old' => $_SESSION['old'] ?? [],
        ]);
        unset($_SESSION['errors'], $_SESSION['old']);
    }

    /** Lưu dự án mới */
    public function store()
    {
        $this->requirePost();
        $data = $this->collectInput();
        $errors = $this->validate($data, null);

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $data;
            $this->redirectTo('/projects/create');
        }

        $this->projectModel->createProject(
            $_SESSION['user_id'], $data['name'], $data['description'], $data['color']
        );
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã thêm dự án mới.'];
        $this->redirectTo('/projects');
    }

    /** Form sửa dự án */
    public function edit($id)
    {
        $project = $this->projectModel->findByUser((int)$id, $_SESSION['user_id']);
        if (!$project) {
            $this->notFound();
        }
        $this->view('projects/edit', [
            'title' => 'Sửa dự án',
            'project' => $project,
            'errors' => $_SESSION['errors'] ?? [],
            'old' => $_SESSION['old'] ?? [],
        ]);
        unset($_SESSION['errors'], $_SESSION['old']);
    }

    /** Cập nhật dự án */
    public function update($id)
    {
        $this->requirePost();
        $id = (int)$id;
        if (!$this->projectModel->findByUser($id, $_SESSION['user_id'])) {
            $this->notFound();
        }

        $data = $this->collectInput();
        $errors = $this->validate($data, $id);

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $data;
            $this->redirectTo('/projects/edit/' . $id);
        }

        $this->projectModel->updateProject(
            $id, $_SESSION['user_id'], $data['name'], $data['description'], $data['color']
        );
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã cập nhật dự án.'];
        $this->redirectTo('/projects');
    }

    /** Xóa dự án */
    public function delete($id)
    {
        $this->requirePost();
        $ok = $this->projectModel->deleteProject((int)$id, $_SESSION['user_id']);
        $_SESSION['flash'] = $ok
            ? ['type' => 'success', 'message' => 'Đã xóa dự án.']
            : ['type' => 'danger', 'message' => 'Không thể xóa dự án.'];
        $this->redirectTo('/projects');
    }

    /* ---------- Hàm hỗ trợ ---------- */

    private function collectInput()
    {
        return [
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'color' => trim($_POST['color'] ?? '#3b82f6'),
        ];
    }

    private function validate($data, $excludeId)
    {
        $errors = [];
        if ($data['name'] === '') {
            $errors['name'] = 'Tên dự án không được để trống.';
        } elseif (mb_strlen($data['name']) > 100) {
            $errors['name'] = 'Tên dự án tối đa 100 ký tự.';
        } elseif ($this->projectModel->nameExists($_SESSION['user_id'], $data['name'], $excludeId)) {
            $errors['name'] = 'Tên dự án đã tồn tại.';
        }
        if (mb_strlen($data['description']) > 500) {
            $errors['description'] = 'Mô tả tối đa 500 ký tự.';
        }
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $data['color'])) {
            $errors['color'] = 'Màu không hợp lệ.';
        }
        return $errors;
    }

    private function requirePost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectTo('/projects');
        }
    }

    private function redirectTo($path)
    {
        $base = defined('BASE_URL') ? BASE_URL : '';
        header('Location: ' . $base . $path);
        exit;
    }

    private function notFound()
    {
        http_response_code(404);
        echo 'Không tìm thấy dự án.';
        exit;
    }
}
