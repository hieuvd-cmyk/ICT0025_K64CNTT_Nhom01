<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Models\User;
use PDO;

final class ProfileController extends Controller
{
    private User $users;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->users = new User($db);
    }

    public function index(): void
    {
        $this->requireAuth();
        $this->render('profile/index', ['title' => 'Hồ sơ cá nhân']);
    }

    public function changePassword(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');
        $record = $this->users->findById((int)$user['id']);

        if (!$record || !password_verify($currentPassword, (string)$record['password_hash'])) {
            Helpers::flash('Mật khẩu hiện tại không chính xác.');
            $this->redirect('?page=profile');
        }
        if (strlen($newPassword) < 12 || strlen($newPassword) > 200 || $newPassword !== $confirmPassword) {
            Helpers::flash('Mật khẩu mới phải từ 12 đến 200 ký tự và hai lần nhập phải trùng nhau.');
            $this->redirect('?page=profile');
        }
        if (hash_equals($currentPassword, $newPassword)) {
            Helpers::flash('Mật khẩu mới phải khác mật khẩu hiện tại.');
            $this->redirect('?page=profile');
        }

        $this->users->updatePassword((int)$user['id'], $newPassword);
        $fresh = $this->users->findById((int)$user['id']);
        $_SESSION['auth_version'] = (int)($fresh['auth_version'] ?? 0);
        $_SESSION['created_at'] = time();
        $_SESSION['last_activity'] = time();
        session_regenerate_id(true);
        Helpers::log('CHANGE_PASSWORD', 'Người dùng tự đổi mật khẩu');
        Helpers::flash('Đổi mật khẩu thành công.');
        $this->redirect('?page=profile');
    }

    public function generateRecoveryCode(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $code = strtoupper(bin2hex(random_bytes(12)));
        $this->users->setRecoveryCode((int)$user['id'], $code);
        $_SESSION['new_recovery_code'] = $code;
        Helpers::log('RECOVERY_CODE_REGENERATED', 'Người dùng tạo lại mã khôi phục');
        Helpers::flash('Đã tạo mã khôi phục mới. Hãy lưu mã ngay; mã cũ đã mất hiệu lực.');
        $this->redirect('?page=profile');
    }

    public function uploadAvatar(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();

        if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            Helpers::flash('Vui lòng chọn tệp ảnh hợp lệ.');
            $this->redirect('?page=profile');
        }

        $file = $_FILES['avatar'];
        if ($file['size'] > 2 * 1024 * 1024) {
            Helpers::flash('Ảnh quá lớn (tối đa 2MB).');
            $this->redirect('?page=profile');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime])) {
            Helpers::flash('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
            $this->redirect('?page=profile');
        }

        $uploadDir = dirname(__DIR__, 2) . '/public/uploads/avatars';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = 'u' . $user['id'] . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        if (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $newName)) {
            if (!empty($user['avatar']) && is_file($uploadDir . '/' . $user['avatar'])) {
                @unlink($uploadDir . '/' . $user['avatar']);
            }
            $this->users->updateAvatar((int)$user['id'], $newName);
            $_SESSION['user']['avatar'] = $newName;
            Helpers::log('UPLOAD_AVATAR', $newName);
            Helpers::flash('Cập nhật ảnh đại diện thành công!');
        } else {
            Helpers::flash('Không thể lưu tệp ảnh.');
        }

        $this->redirect('?page=profile');
    }
}
