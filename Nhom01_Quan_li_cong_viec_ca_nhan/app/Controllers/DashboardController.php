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
                        SUM(CASE WHEN r.name <> 'admin' THEN 1 ELSE 0 END) AS members
                 FROM users u JOIN roles r ON r.id = u.role_id"
            )->fetch() ?: [];

            $projectTotal = (int)$this->db->query("SELECT COUNT(*) FROM projects")->fetchColumn();

            $recentUsers = $this->db->query(
                "SELECT u.id, u.full_name, u.email, u.created_at, r.name AS role
                 FROM users u JOIN roles r ON r.id = u.role_id
                 ORDER BY u.created_at DESC, u.id DESC LIMIT 5"
            )->fetchAll();

            $recentTasks = $this->db->query(
                "SELECT t.id, t.title, t.status, t.priority, t.due_date,
                        u.full_name AS owner, p.name AS project_name
                 FROM tasks t JOIN users u ON u.id = t.user_id
                 LEFT JOIN projects p ON p.id = t.project_id
                 ORDER BY t.updated_at DESC, t.id DESC LIMIT 7"
            )->fetchAll();

            $this->render('admin/dashboard', [
                'title' => 'Tổng quan quản trị',
                'taskSummary' => array_map('intval', $taskSummary),
                'userSummary' => array_map('intval', $userSummary),
                'projectTotal' => $projectTotal,
                'recentUsers' => $recentUsers,
                'recentTasks' => $recentTasks,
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
