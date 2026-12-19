<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Models\Project;
use App\Models\Reminder;
use App\Models\Task;
use PDO;

final class DashboardController extends Controller
{
    private Task $tasks;
    private Reminder $reminders;
    private Project $projects;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->tasks = new Task($db);
        $this->reminders = new Reminder($db);
        $this->projects = new Project($db);
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        if ($isAdmin) {
            $taskSummary = $this->db->query(
                "SELECT COUNT(*) AS total,
                        SUM(CASE WHEN status = 'Chưa thực hiện' THEN 1 ELSE 0 END) AS todo,
                        SUM(CASE WHEN status = 'Đang thực hiện' THEN 1 ELSE 0 END) AS doing,
                        SUM(CASE WHEN status = 'Hoàn thành' THEN 1 ELSE 0 END) AS done,
                        SUM(CASE WHEN status <> 'Hoàn thành' AND due_date IS NOT NULL AND due_date < CURDATE() THEN 1 ELSE 0 END) AS overdue
                 FROM tasks"
            )->fetch() ?: [];

            $userSummary = $this->db->query(
                "SELECT COUNT(*) AS total,
                        SUM(CASE WHEN r.name = 'admin' THEN 1 ELSE 0 END) AS admins,
                        SUM(CASE WHEN r.name <> 'admin' THEN 1 ELSE 0 END) AS members,
                        SUM(CASE WHEN u.is_active = 0 THEN 1 ELSE 0 END) AS locked,
                        SUM(CASE WHEN u.created_at >= (NOW() - INTERVAL 7 DAY) THEN 1 ELSE 0 END) AS new7
                 FROM users u JOIN roles r ON r.id = u.role_id"
            )->fetch() ?: [];

            $projectTotal = (int)$this->db->query("SELECT COUNT(*) FROM projects")->fetchColumn();

            $recentUsers = $this->db->query(
                "SELECT u.id, u.full_name, u.email, u.created_at, r.name AS role
                 FROM users u JOIN roles r ON r.id = u.role_id
                 ORDER BY u.created_at DESC, u.id DESC LIMIT 5"
            )->fetchAll();


            // Số lần đăng nhập sai còn lưu trong 24 giờ qua (bảng login_attempts tự dọn sau 24 giờ).
            try {
                $failedLogins = (int)$this->db->query(
                    'SELECT COUNT(*) FROM login_attempts WHERE attempted_at >= (NOW() - INTERVAL 24 HOUR)'
                )->fetchColumn();
            } catch (\Throwable $e) {
                $failedLogins = 0;
            }

            // Đăng ký mới 7 ngày gần nhất (đủ 7 cột, ngày không có đăng ký = 0).
            $signupRows = $this->db->query(
                'SELECT DATE(created_at) AS d, COUNT(*) AS c FROM users
                 WHERE created_at >= (CURDATE() - INTERVAL 6 DAY) GROUP BY DATE(created_at)'
            )->fetchAll();
            $byDay = [];
            foreach ($signupRows as $row) {
                $byDay[(string)$row['d']] = (int)$row['c'];
            }
            $signups = [];
            for ($i = 6; $i >= 0; $i--) {
                $day = date('Y-m-d', strtotime("-$i day"));
                $signups[] = ['label' => date('d/m', strtotime($day)), 'count' => $byDay[$day] ?? 0];
            }

            $this->render('admin/dashboard', [
                'title' => 'Tổng quan quản trị',
                'taskSummary' => array_map('intval', $taskSummary),
                'userSummary' => array_map('intval', $userSummary),
                'projectTotal' => $projectTotal,
                'recentUsers' => $recentUsers,
                'failedLogins' => $failedLogins,
                'signups' => $signups,
            ]);
            return;
        }

        $stats = $this->tasks->getStats($userId, $isAdmin);
        $total = $stats['total'];

        $this->render('dashboard/index', [
            'title' => 'Tổng quan',
            'stats' => $stats,
            'donePct' => $total > 0 ? (int)round(($stats['done'] / $total) * 100) : 0,
            'highPct' => $total > 0 ? (int)round(($stats['high_priority'] / $total) * 100) : 0,
            'medPct' => $total > 0 ? (int)round(($stats['medium_priority'] / $total) * 100) : 0,
            'lowPct' => $total > 0 ? (int)round(($stats['low_priority'] / $total) * 100) : 0,
            'upcomingTasks' => $this->tasks->upcomingWithinDays($userId, $isAdmin, 7, 6),
            'todayTasks' => $this->tasks->todayTasks($userId, $isAdmin, 8),
            'upcomingReminders' => $this->reminders->upcomingPending($userId, $isAdmin, 5),
            'projectCount' => count($this->projects->allForUser($userId, $isAdmin)),
        ]);
    }
}
