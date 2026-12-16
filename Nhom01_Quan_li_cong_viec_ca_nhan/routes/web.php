<?php
declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\LabelController;
use App\Controllers\ProfileController;
use App\Controllers\ProjectController;
use App\Controllers\ReminderController;
use App\Controllers\TaskController;
use App\Core\Router;

return static function (Router $router): void {
    // Auth
    $router->get('login', [AuthController::class, 'showLogin']);
    $router->post('login', [AuthController::class, 'login']);
    $router->get('register', [AuthController::class, 'showRegister']);
    $router->post('register', [AuthController::class, 'register']);
    $router->post('logout', [AuthController::class, 'logout']);

    // Dashboard
    $router->get('dashboard', [DashboardController::class, 'index']);

    // Tasks & CSV
    $router->get('tasks', [TaskController::class, 'index']);
    $router->get('create', [TaskController::class, 'createForm']);
    $router->get('edit', [TaskController::class, 'editForm']);
    $router->post('save_task', [TaskController::class, 'save']);
    $router->post('delete_task', [TaskController::class, 'delete']);
    $router->post('ajax_status', [TaskController::class, 'ajaxStatus']);
    $router->get('import', [TaskController::class, 'importForm']);
    $router->post('import_csv', [TaskController::class, 'importCsv']);
    $router->get('export', [TaskController::class, 'exportCsv']);

    // Projects
    $router->get('projects', [ProjectController::class, 'index']);
    $router->get('project_form', [ProjectController::class, 'form']);
    $router->post('save_project', [ProjectController::class, 'save']);
    $router->post('delete_project', [ProjectController::class, 'delete']);

    // Labels & Task Labels
    $router->get('labels', [LabelController::class, 'index']);
    $router->get('label_form', [LabelController::class, 'form']);
    $router->post('save_label', [LabelController::class, 'save']);
    $router->post('delete_label', [LabelController::class, 'delete']);
    $router->get('task_labels', [LabelController::class, 'taskLabels']);
    $router->post('save_task_labels', [LabelController::class, 'saveTaskLabels']);

    // Reminders
    $router->get('reminders', [ReminderController::class, 'index']);
    $router->post('save_reminder', [ReminderController::class, 'save']);
    $router->post('delete_reminder', [ReminderController::class, 'delete']);
    $router->post('ajax_reminder_status', [ReminderController::class, 'ajaxStatus']);
    $router->post('ajax_due_notify', [ReminderController::class, 'ajaxDueNotify']);

    // Profile
    $router->get('profile', [ProfileController::class, 'index']);
    $router->post('upload_avatar', [ProfileController::class, 'uploadAvatar']);

    // Admin
    $router->get('users', [AdminController::class, 'users']);
    $router->post('admin_toggle_role', [AdminController::class, 'toggleRole']);
    $router->post('admin_reset_password', [AdminController::class, 'resetPassword']);
    $router->post('admin_delete_user', [AdminController::class, 'deleteUser']);
    $router->get('logs', [AdminController::class, 'logs']);

};
