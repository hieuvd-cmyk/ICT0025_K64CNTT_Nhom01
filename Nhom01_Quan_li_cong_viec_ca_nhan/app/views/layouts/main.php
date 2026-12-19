<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$activePage = (string)($_GET['page'] ?? ($currentUser ? 'dashboard' : 'login'));
$csrfToken = (string)($csrf ?? Helpers::csrf());
$isActive = static fn(array $pages): bool => in_array($activePage, $pages, true);
$flashClass = (!empty($flash) && preg_match('/không thể|không gửi|không đúng|chưa đúng|không hợp lệ|chưa hợp lệ|quá nhiều|thất bại|hết hạn|lỗi|\bsai\b|chưa được cấu hình|chưa cấu hình/ui', (string)$flash)) ? ' notice-error' : '';
?>
<!doctype html>
<html lang="vi"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= $e($csrfToken) ?>"><meta name="theme-color" content="#f7f8fc">
<title><?= $e($title ?? 'TaskFlow') ?> · TaskFlow</title>
<link rel="stylesheet" href="assets/css/style.css?v=ux1"><link rel="stylesheet" href="assets/css/dashboard.css?v=ux1"><link rel="stylesheet" href="assets/css/modern.css?v=ux1"><link rel="stylesheet" href="assets/css/polish.css?v=ux1"><?php if ($isAdmin): ?><link rel="stylesheet" href="assets/css/admin.css?v=a1"><?php endif; ?>
</head><body>
<?php if ($currentUser): ?>
<div class="app-shell"><aside class="sidebar" id="app-sidebar">
<a class="brand brand-mark" href="?page=dashboard"><span class="brand-icon">✓</span><span>TaskFlow<small><?= $isAdmin ? 'ADMINISTRATION' : 'PERSONAL WORKSPACE' ?></small></span></a>
<?php if ($isAdmin): ?>
<div class="sidebar-label">TRUNG TÂM QUẢN TRỊ</div>
<nav class="side-nav" aria-label="Điều hướng quản trị">
<a class="<?= $isActive(['dashboard']) ? 'active' : '' ?>" href="?page=dashboard"><span class="nav-icon">▦</span>Tổng quan quản trị</a>
<a class="<?= $isActive(['users']) ? 'active' : '' ?>" href="?page=users"><span class="nav-icon">♙</span>Quản lý tài khoản</a>
<a class="<?= $isActive(['logs']) ? 'active' : '' ?>" href="?page=logs"><span class="nav-icon">▤</span>Nhật ký hệ thống</a>
</nav>
<?php else: ?>
<div class="sidebar-label">KHÔNG GIAN LÀM VIỆC</div>
<nav class="side-nav" aria-label="Điều hướng chính">
<a class="<?= $isActive(['dashboard']) ? 'active' : '' ?>" href="?page=dashboard"><span class="nav-icon">⌂</span>Tổng quan</a>
<a class="<?= $isActive(['tasks','create','edit']) ? 'active' : '' ?>" href="?page=tasks"><span class="nav-icon">☷</span>Tất cả công việc</a>
<a class="<?= $isActive(['projects','project_form']) ? 'active' : '' ?>" href="?page=projects"><span class="nav-icon">▣</span>Dự án</a>
<a class="<?= $isActive(['labels','label_form','task_labels']) ? 'active' : '' ?>" href="?page=labels"><span class="nav-icon">◇</span>Nhãn công việc</a>
<a class="<?= $isActive(['notifications']) ? 'active' : '' ?>" href="?page=notifications"><span class="nav-icon">🔔</span>Thông báo</a>
</nav>
<div class="sidebar-label sidebar-label-spaced">DỮ LIỆU</div>
<nav class="side-nav">
<a class="<?= $isActive(['import']) ? 'active' : '' ?>" href="?page=import"><span class="nav-icon">↥</span>Nhập dữ liệu CSV</a>
<a href="?page=export"><span class="nav-icon">↧</span>Xuất dữ liệu CSV</a>
</nav>
<?php endif; ?>
<div class="sidebar-bottom"><div class="profile-mini"><div class="avatar-mini"><?php if (!empty($currentUser['avatar'])): ?><img src="uploads/avatars/<?= $e($currentUser['avatar']) ?>" alt=""><?php else: ?><?= $e(mb_strtoupper(mb_substr((string)$currentUser['name'],0,1,'UTF-8'),'UTF-8')) ?><?php endif; ?></div>
<div class="profile-mini-text"><strong><?= $e($currentUser['name']) ?></strong><span><?= $e($currentUser['role']) ?></span></div><a class="profile-settings" href="?page=profile" aria-label="Hồ sơ cá nhân">⚙</a></div>
<form method="post" action="?page=logout" class="logout">
<input type="hidden" name="csrf" value="<?= $e($csrfToken) ?>">
<button type="submit" name="action" value="logout" class="logout-button" aria-label="Đăng xuất khỏi TaskFlow" title="Đăng xuất">
<span class="logout-icon">↪</span><span>Đăng xuất</span>
</button>
</form></div>
</aside><div class="app-main"><header class="mobile-topbar"><a class="brand" href="?page=dashboard"><span class="brand-icon">✓</span> TaskFlow</a><button type="button" class="mobile-menu-toggle" aria-label="Mở điều hướng" aria-controls="app-sidebar" aria-expanded="false">☰</button></header>
<?php if (!$isAdmin): ?><div class="tf-notif-bar"><button type="button" class="tf-bell-btn" id="tf-bell-toggle" aria-label="Thông báo" aria-haspopup="true" aria-expanded="false">🔔<span class="tf-notif-badge js-notif-badge" hidden>0</span></button><div class="tf-notif-popover" id="tf-notif-popover" hidden><div class="tf-popover-head"><strong>Thông báo</strong><a href="?page=notifications">Xem tất cả</a></div><ul class="tf-popover-list" id="tf-notif-list"><li class="tf-popover-empty">Đang tải...</li></ul></div></div><?php endif; ?>
<main class="container"><?php if (!empty($flash)): ?><div class="notice<?= $flashClass ?>" role="status"><span><?= $e($flash) ?></span><button type="button" class="notice-close" aria-label="Đóng">×</button></div><?php endif; ?><?= $content ?></main>
</div></div>
<?php else: ?><header class="auth-top"><a class="brand" href="?page=login"><span class="brand-icon">✓</span> TaskFlow</a></header><main class="container auth-container"><?php if (!empty($flash)): ?><div class="notice<?= $flashClass ?>" role="status"><span><?= $e($flash) ?></span><button type="button" class="notice-close" aria-label="Đóng">×</button></div><?php endif; ?><?= $content ?></main><?php endif; ?>
<div id="toast-container" class="toast-container"></div>
<script src="assets/js/main.js"></script>
<script src="assets/js/ajax.js"></script>
<script src="assets/js/task-ajax.js"></script>
<script src="assets/js/modern.js"></script>
<?php if ($isAdmin): ?><script src="assets/js/admin.js?v=a1"></script><?php else: ?><script src="assets/js/notifications.js"></script><?php endif; ?>
</body></html>
