<?php
declare(strict_types=1);

// Điều phối giao diện theo page; mỗi màn hình nằm trong một file riêng.
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$publicPages = ['login', 'register'];
if (!in_array($page, $publicPages, true)) {
    require_login();
}

$viewMap = [
    'login' => __DIR__ . '/views/auth/login.php',
    'register' => __DIR__ . '/views/auth/register.php',
    'profile' => __DIR__ . '/views/profile.php',
    'logs' => __DIR__ . '/views/admin/logs.php',
    'create' => __DIR__ . '/views/tasks/form.php',
    'edit' => __DIR__ . '/views/tasks/form.php',
    'import' => __DIR__ . '/views/tasks/import.php',
    'users' => __DIR__ . '/views/admin/users.php',
    'tasks' => __DIR__ . '/views/tasks/index.php',
    'projects' => __DIR__ . '/views/projects/index.php',
    'project_form' => __DIR__ . '/views/projects/form.php',
    'labels' => __DIR__ . '/views/labels/index.php',
    'label_form' => __DIR__ . '/views/labels/form.php',
    'task_labels' => __DIR__ . '/views/task_labels/index.php',
];

if (!isset($viewMap[$page])) {
    go('?page=tasks');
}
require $viewMap[$page];
