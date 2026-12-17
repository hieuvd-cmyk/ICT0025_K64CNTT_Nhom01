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
