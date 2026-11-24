<?php
/** Layout: thanh điều hướng bên trái. Mục đang mở được nhận biết qua URL hiện tại. */
$base = defined('BASE_URL') ? BASE_URL : '';
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($base !== '' && strpos($currentPath, $base) === 0) {
    $currentPath = substr($currentPath, strlen($base));
}

$navItems = [
    ['/dashboard', 'Tổng quan'],
    ['/tasks', 'Công việc'],
    ['/projects', 'Dự án'],
    ['/tags', 'Nhãn'],
    ['/reminders', 'Nhắc nhở'],
    ['/profile', 'Hồ sơ'],
];
$userName = $_SESSION['user_name'] ?? '';
?>
<aside class="sidebar">
    <a class="brand" href="<?= $base ?>/dashboard">Sổ việc</a>
    <nav class="nav" aria-label="Điều hướng chính">
        <?php foreach ($navItems as $item):
            $active = strpos($currentPath, $item[0]) === 0;
        ?>
            <a href="<?= $base . $item[0] ?>"
               class="nav-link<?= $active ? ' is-active' : '' ?>"
               <?= $active ? 'aria-current="page"' : '' ?>><?= esc($item[1]) ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-foot">
        <?php if ($userName !== ''): ?>
            <span class="sidebar-user"><?= esc($userName) ?></span>
        <?php endif; ?>
        <a class="nav-link" href="<?= $base ?>/logout">Đăng xuất</a>
    </div>
</aside>
