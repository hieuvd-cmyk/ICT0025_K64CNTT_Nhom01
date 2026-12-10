<?php
declare(strict_types=1);

function layout_start(string $title, string $flash): void { ?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> · TaskFlow</title><link rel="stylesheet" href="assets/css/style.css"><link rel="stylesheet" href="assets/css/dashboard.css"><link rel="stylesheet" href="assets/css/a6.css"></head><body>
<header class="top">
    <a class="brand" href="?page=tasks">TaskFlow</a>
    <?php if (user()): ?>
        <nav>
            <a href="?page=tasks">Công việc</a>
            <a href="?page=projects">Dự án</a>
            <a href="?page=labels">Nhãn</a>
            <a href="?page=task_labels">Gắn nhãn</a>
            <a href="?page=create">Thêm mới</a>
            <a href="?page=import">Nhập CSV</a>
            <a href="?page=export">Xuất CSV</a>
            <a href="?page=profile">Hồ sơ</a>
            <?php if (is_admin()): ?>
                <a href="?page=users">Tài khoản</a>
                <a href="?page=logs">Nhật ký</a>
            <?php endif; ?>
        </nav>
        <span class="welcome" style="display:inline-flex;align-items:center;gap:8px;">
            <?php if (!empty(user()['avatar'])): ?>
                <img src="uploads/avatars/<?= e(user()['avatar']) ?>" alt="Avatar" style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
            <?php endif; ?>
            <?= e(user()['name']) ?> · <?= e(user()['role']) ?>
        </span>
        <form method="post" class="logout"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button name="action" value="logout" class="btn light">Đăng xuất</button></form>
    <?php endif; ?>
</header>
<main class="container">
<?php if ($flash): ?><div class="notice"><?= e($flash) ?></div><?php endif; ?>
<?php }

function layout_end(): void { ?></main><footer>TaskFlow · Quản lý công việc cá nhân</footer></body></html><?php }