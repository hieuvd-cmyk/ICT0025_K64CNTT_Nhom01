<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Models\User;
use PDO;

final class AdminController extends Controller
{
    private User $users;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->users = new User($db);
    }

    public function users(): void
    {
        $this->requireAdmin();
        $this->render('admin/users', [
            'title' => 'Quản lý tài khoản',
            'users' => $this->users->all(),
        ]);
    }

    public function toggleRole(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $current = Helpers::user();
        $targetId = (int)($_POST['id'] ?? 0);

        if ($targetId <= 0 || $targetId === (int)($current['id'] ?? 0)) {
            Helpers::flash('Không thể tự thay đổi vai trò của chính tài khoản đang đăng nhập.');
            $this->redirect('?page=users');
        }

        $target = $this->users->findById($targetId);
        if (!$target) {
            Helpers::flash('Không tìm thấy tài khoản cần cập nhật.');
            $this->redirect('?page=users');
        }

        $nextRole = ($target['role'] === 'admin') ? 'user' : 'admin';
        $this->users->updateRoleByName($targetId, $nextRole);

        Helpers::log('ADMIN_CHANGE_ROLE', "User#$targetId ({$target['email']}) -> $nextRole");
        Helpers::flash("Đã đổi vai trò của {$target['full_name']} thành {$nextRole}.");
        $this->redirect('?page=users');
    }

    public function resetPassword(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $current = Helpers::user();
        $targetId = (int)($_POST['id'] ?? 0);

        if ($targetId <= 0 || $targetId === (int)($current['id'] ?? 0)) {
            Helpers::flash('Không thể đặt lại mật khẩu chính mình tại đây. Hãy dùng mục Hồ sơ.');
            $this->redirect('?page=users');
        }

        $target = $this->users->findById($targetId);
        if (!$target) {
            Helpers::flash('Không tìm thấy tài khoản.');
            $this->redirect('?page=users');
        }

        $defaultPass = '123456';
        $this->users->resetPassword($targetId, $defaultPass);

        Helpers::log('ADMIN_RESET_PASSWORD', "User#$targetId ({$target['email']})");
        Helpers::flash("Đã đặt lại mật khẩu cho {$target['full_name']} thành: {$defaultPass}");
        $this->redirect('?page=users');
    }

    public function deleteUser(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $current = Helpers::user();
        $targetId = (int)($_POST['id'] ?? 0);

        if ($targetId <= 0 || $targetId === (int)($current['id'] ?? 0)) {
            Helpers::flash('Không thể tự xóa tài khoản quản trị đang đăng nhập.');
            $this->redirect('?page=users');
        }

        $target = $this->users->findById($targetId);
        if (!$target) {
            Helpers::flash('Tài khoản không tồn tại.');
            $this->redirect('?page=users');
        }

        $this->users->delete($targetId);

        Helpers::log('ADMIN_DELETE_USER', "User#$targetId ({$target['email']})");
        Helpers::flash("Đã xóa tài khoản {$target['full_name']}.");
        $this->redirect('?page=users');
    }

    public function logs(): void
    {
        $this->requireAdmin();
        $logFile = dirname(__DIR__, 2) . '/logs/activity.log';
        $lines = is_file($logFile) ? array_reverse(file($logFile, FILE_IGNORE_NEW_LINES)) : [];

        $this->render('admin/logs', [
            'title' => 'Nhật ký hoạt động',
            'lines' => array_slice($lines, 0, 100),
        ]);
    }
}
