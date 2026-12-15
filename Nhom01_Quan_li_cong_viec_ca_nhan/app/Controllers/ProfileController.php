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
