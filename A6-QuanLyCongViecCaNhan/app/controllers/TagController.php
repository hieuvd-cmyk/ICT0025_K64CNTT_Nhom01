<?php
/**
 * TagController - xử lý quản lý nhãn
 * Trang quản lý nhãn nằm gọn trong một view (tags/index) gồm danh sách + form thêm/sửa.
 * Các action: index, store, update, delete
 */
class TagController extends Controller
{
    private $tagModel;

    public function __construct()
    {
        if (get_parent_class($this) && method_exists(get_parent_class($this), '__construct')) {
            parent::__construct();
        }
        if (empty($_SESSION['user_id'])) {
            $this->redirectTo('/login');
        }
        $this->tagModel = new Tag();
    }

    /** Danh sách nhãn (kèm form thêm nhãn) */
    public function index()
    {
        $this->view('tags/index', [
            'title' => 'Nhãn',
            'tags' => $this->tagModel->getAllByUser($_SESSION['user_id']),
            'errors' => $_SESSION['errors'] ?? [],
            'old' => $_SESSION['old'] ?? [],
        ]);
        unset($_SESSION['errors'], $_SESSION['old']);
    }

    /** Thêm nhãn */
    public function store()
    {
        $this->requirePost();
        $data = $this->collectInput();
        $errors = $this->validate($data, null);

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $data;
            $this->redirectTo('/tags');
        }

        $this->tagModel->createTag($_SESSION['user_id'], $data['name'], $data['color']);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã thêm nhãn mới.'];
        $this->redirectTo('/tags');
    }

    /** Sửa nhãn */
    public function update($id)
    {
        $this->requirePost();
        $id = (int)$id;
        if (!$this->tagModel->findByUser($id, $_SESSION['user_id'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Không tìm thấy nhãn.'];
            $this->redirectTo('/tags');
        }

        $data = $this->collectInput();
        $errors = $this->validate($data, $id);

        if ($errors) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => implode(' ', $errors)];
            $this->redirectTo('/tags');
        }

        $this->tagModel->updateTag($id, $_SESSION['user_id'], $data['name'], $data['color']);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã cập nhật nhãn.'];
        $this->redirectTo('/tags');
    }

    /** Xóa nhãn */
    public function delete($id)
    {
        $this->requirePost();
        $ok = $this->tagModel->deleteTag((int)$id, $_SESSION['user_id']);
        $_SESSION['flash'] = $ok
            ? ['type' => 'success', 'message' => 'Đã xóa nhãn.']
            : ['type' => 'danger', 'message' => 'Không thể xóa nhãn.'];
        $this->redirectTo('/tags');
    }

    /* ---------- Hàm hỗ trợ ---------- */

    private function collectInput()
    {
        return [
            'name' => trim($_POST['name'] ?? ''),
            'color' => trim($_POST['color'] ?? '#10b981'),
        ];
    }

    private function validate($data, $excludeId)
    {
        $errors = [];
        if ($data['name'] === '') {
            $errors['name'] = 'Tên nhãn không được để trống.';
        } elseif (mb_strlen($data['name']) > 50) {
            $errors['name'] = 'Tên nhãn tối đa 50 ký tự.';
        } elseif ($this->tagModel->nameExists($_SESSION['user_id'], $data['name'], $excludeId)) {
            $errors['name'] = 'Tên nhãn đã tồn tại.';
        }
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $data['color'])) {
            $errors['color'] = 'Màu không hợp lệ.';
        }
        return $errors;
    }

    private function requirePost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectTo('/tags');
        }
    }

    private function redirectTo($path)
    {
        $base = defined('BASE_URL') ? BASE_URL : '';
        header('Location: ' . $base . $path);
        exit;
    }
}
