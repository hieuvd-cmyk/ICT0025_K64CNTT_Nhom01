<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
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
