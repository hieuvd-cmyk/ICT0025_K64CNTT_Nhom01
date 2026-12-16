<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$activePage = (string)($_GET['page'] ?? ($currentUser ? 'dashboard' : 'login'));
$csrfToken = (string)($csrf ?? Helpers::csrf());
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= $e($csrfToken) ?>">
    <title><?= $e($title ?? 'TaskFlow') ?> · TaskFlow</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
<header class="top">
    <a class="brand" href="?page=<?= $currentUser ? 'dashboard' : 'login' ?>">TaskFlow</a>
    <?php if ($currentUser): ?>
        <nav>
            <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>" href="?page=dashboard">Tổng quan</a>
            <a class="<?= in_array($activePage, ['tasks', 'create', 'edit'], true) ? 'active' : '' ?>" href="?page=tasks">Công việc</a>
            <a class="<?= in_array($activePage, ['projects', 'project_form'], true) ? 'active' : '' ?>" href="?page=projects">Dự án</a>
            <a class="<?= in_array($activePage, ['labels', 'label_form', 'task_labels'], true) ? 'active' : '' ?>" href="?page=labels">Nhãn</a>
            <a class="<?= $activePage === 'reminders' ? 'active' : '' ?>" href="?page=reminders">Nhắc nhở</a>
            <a class="<?= $activePage === 'import' ? 'active' : '' ?>" href="?page=import">Nhập CSV</a>
            <a href="?page=export">Xuất CSV</a>
            <a class="<?= $activePage === 'profile' ? 'active' : '' ?>" href="?page=profile">Hồ sơ</a>
            <?php if ($isAdmin): ?>
                <a class="<?= $activePage === 'users' ? 'active' : '' ?>" href="?page=users">Tài khoản</a>
                <a class="<?= $activePage === 'logs' ? 'active' : '' ?>" href="?page=logs">Nhật ký</a>
            <?php endif; ?>
        </nav>
        <span class="welcome" style="display:inline-flex;align-items:center;gap:8px;">
            <?php if (!empty($currentUser['avatar'])): ?>
                <img src="uploads/avatars/<?= $e($currentUser['avatar']) ?>" alt="Avatar" style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
            <?php endif; ?>
            <?= $e($currentUser['name']) ?> · <?= $e($currentUser['role']) ?>
        </span>
        <form method="post" class="logout">
            <input type="hidden" name="csrf" value="<?= $e($csrfToken) ?>">
            <button name="action" value="logout" class="btn light">Đăng xuất</button>
        </form>
    <?php endif; ?>
</header>
<main class="container">
    <?php if (!empty($flash)): ?>
        <div class="notice">
            <span><?= $e($flash) ?></span>
            <button type="button" class="notice-close" aria-label="Đóng">×</button>
        </div>
    <?php endif; ?>
    <?= $content ?>
</main>
<div id="toast-container" class="toast-container"></div>
<footer>TaskFlow MVC · Quản lý công việc cá nhân</footer>
<script src="assets/js/main.js"></script>
<script src="assets/js/ajax.js"></script>
<script src="assets/js/task-ajax.js"></script>
</body>
</html>
