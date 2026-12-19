<?php
declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\LabelController;
use App\Controllers\ProfileController;
use App\Controllers\ProjectController;
use App\Controllers\TaskController;
use App\Core\Router;
use App\Controllers\NotificationController;


return static function (Router $router): void {
    // Auth
    $router->get('login', [AuthController::class, 'showLogin']);
    $router->post('login', [AuthController::class, 'login']);
    $router->get('forgot_password', [AuthController::class, 'showForgotPassword']);
    $router->post('forgot_password', [AuthController::class, 'sendResetLink']);
    $router->get('verify_reset_otp', [AuthController::class, 'showVerifyResetOtp']);
    $router->post('verify_reset_otp', [AuthController::class, 'verifyResetOtp']);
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

    // Nhắc nhở được tạo/cập nhật ngay trong biểu mẫu công việc.
    // Các endpoint AJAX vẫn được giữ để gửi email và cập nhật trạng thái.
    $router->post('ajax_reminder_status', [\App\Controllers\ReminderController::class, 'ajaxStatus']);
    $router->post('ajax_due_notify', [\App\Controllers\ReminderController::class, 'ajaxDueNotify']);

    // Profile
    $router->get('profile', [ProfileController::class, 'index']);
    $router->post('upload_avatar', [ProfileController::class, 'uploadAvatar']);
    $router->post('change_password', [ProfileController::class, 'changePassword']);

    // Admin
    $router->get('users', [AdminController::class, 'users']);
    $router->post('admin_toggle_role', [AdminController::class, 'toggleRole']);
    $router->post('admin_delete_user', [AdminController::class, 'deleteUser']);
    $router->post('admin_toggle_active', [AdminController::class, 'toggleActive']);
    $router->post('admin_create_user', [AdminController::class, 'createUser']);
    $router->post('admin_reset_password', [AdminController::class, 'resetPassword']);
    $router->post('admin_force_logout', [AdminController::class, 'forceLogout']);
    $router->get('logs', [AdminController::class, 'logs']);

    // Notifications V1
    $router->get('notifications', [NotificationController::class, 'index']);
    $router->post('ajax_notifications_poll', [NotificationController::class, 'ajaxPoll']);
    $router->post('ajax_notification_read', [NotificationController::class, 'ajaxRead']);
    $router->post('notification_read_all', [NotificationController::class, 'markAllRead']);
    $router->post('notification_delete', [NotificationController::class, 'delete']);
    $router->post('notification_delete_read', [NotificationController::class, 'deleteRead']);
    $router->post('notification_settings', [NotificationController::class, 'saveSettings']);


};
