<?php
/**
 * Giao diện Tổng quan & Thống kê tiến độ (Dashboard)
 * Phân hệ theo dõi công việc (Thành viên 4: Sỏn Sạ Vẳn)
 *
 * Biến đầu vào từ DashboardController::index():
 * - $pageTitle, $userName, $csrfToken
 * - $stats, $priorityStats, $projectProgress, $tagStats
 * - $upcomingTasks, $overdueTasks, $upcomingReminders, $reminderCounts
 */

$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');

$headerFile  = __DIR__ . '/../layouts/header.php';
$sidebarFile = __DIR__ . '/../layouts/sidebar.php';
$footerFile  = __DIR__ . '/../layouts/footer.php';
$hasLayouts  = file_exists($headerFile) && file_exists($footerFile);

$totalTasks     = (int)($stats['tong_congviec'] ?? 0);
$completedTasks = (int)($stats['hoan_thanh'] ?? 0);
$inProgress     = (int)($stats['dang_lam'] ?? 0);
$todoTasks      = (int)($stats['chua_lam'] ?? 0);
$overdueCount   = (int)($stats['qua_han'] ?? 0);
$dueSoonCount   = (int)($stats['sap_den_han'] ?? 0);
$completionRate = (float)($stats['ty_le_hoan_thanh'] ?? 0.0);

$pctTodo       = $totalTasks > 0 ? round(($todoTasks / $totalTasks) * 100, 1) : 0;
$pctInProgress = $totalTasks > 0 ? round(($inProgress / $totalTasks) * 100, 1) : 0;
$pctCompleted  = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;

if ($hasLayouts) {
    require_once $headerFile;
    if (file_exists($sidebarFile)) {
        require_once $sidebarFile;
    }
} else {
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $e($csrfToken ?? '') ?>">
    <title><?= $e($pageTitle ?? 'Tổng quan tiến độ') ?> - Quản lý Công việc Cá nhân</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body class="app-body">
<div class="app-shell">
    <aside class="app-sidebar" id="appSidebar">
        <div class="sidebar-brand">
            <span class="brand-dot"></span>
            <span>Quản lý Công việc</span>
        </div>
        <nav class="sidebar-nav">
            <a href="index.php?route=dashboard" class="nav-link active">Tổng quan</a>
            <a href="index.php?route=tasks" class="nav-link">Công việc</a>
            <a href="index.php?route=projects" class="nav-link">Dự án</a>
            <a href="index.php?route=tags" class="nav-link">Nhãn</a>
            <a href="index.php?route=reminders" class="nav-link">Nhắc việc</a>
            <a href="index.php?route=profile" class="nav-link">Tài khoản</a>
            <a href="index.php?route=logout" class="nav-link nav-link-danger">Đăng xuất</a>
        </nav>
    </aside>
    <main class="app-main">
<?php } ?>

<link rel="stylesheet" href="assets/css/dashboard.css">

<section class="dashboard-page" data-csrf="<?= $e($csrfToken ?? '') ?>">
    <header class="page-header">
        <div>
            <button type="button" class="btn-icon mobile-menu-btn" id="sidebarToggle" aria-label="Mở menu">☰</button>
            <h1 class="page-title">Tổng quan tiến độ công việc</h1>
            <p class="page-subtitle">
                Xin chào, <strong><?= $e($userName ?? 'Người dùng') ?></strong> — theo dõi hiệu suất, hạn hoàn thành và nhắc việc của bạn.
            </p>
        </div>
        <div class="page-actions">
            <button type="button" class="btn btn-outline" id="btnRefreshDashboard" data-url="index.php?route=dashboard/stats">
                ↻ Làm mới thống kê
            </button>
            <a href="index.php?route=tasks/create" class="btn btn-primary">+ Thêm công việc</a>
        </div>
    </header>

    <!-- Khu vực cảnh báo nhắc việc đến giờ (AJAX) -->
    <div id="dueReminderBanner" class="due-banner" hidden></div>

    <!-- 4 thẻ KPI tổng quan -->
    <div class="kpi-grid">
        <article class="kpi-card kpi-total">
            <div class="kpi-label">Tổng số công việc</div>
            <div class="kpi-value" id="kpiTotal"><?= $totalTasks ?></div>
            <div class="kpi-meta">Sắp đến hạn (7 ngày): <strong id="kpiDueSoon"><?= $dueSoonCount ?></strong></div>
        </article>

        <article class="kpi-card kpi-done">
            <div class="kpi-label">Đã hoàn thành</div>
            <div class="kpi-value" id="kpiDone"><?= $completedTasks ?></div>
            <div class="kpi-meta">Tỷ lệ hoàn thành: <strong id="kpiRate"><?= $completionRate ?>%</strong></div>
        </article>

        <article class="kpi-card kpi-progress">
            <div class="kpi-label">Đang thực hiện</div>
            <div class="kpi-value" id="kpiInProgress"><?= $inProgress ?></div>
            <div class="kpi-meta">Chưa bắt đầu: <strong id="kpiTodo"><?= $todoTasks ?></strong></div>
        </article>

        <article class="kpi-card kpi-overdue">
            <div class="kpi-label">Công việc quá hạn</div>
            <div class="kpi-value" id="kpiOverdue"><?= $overdueCount ?></div>
            <div class="kpi-meta">
                Nhắc việc chờ: <strong id="kpiPendingReminders"><?= (int)($reminderCounts['chua_nhac'] ?? 0) ?></strong>
            </div>
        </article>
    </div>

    <!-- Thanh tiến độ tổng thể & Phân bố theo mức độ ưu tiên -->
    <div class="dashboard-grid-2">
        <article class="panel-card">
            <div class="panel-header">
                <h2>Phân bố trạng thái công việc</h2>
                <span class="panel-badge" id="lastUpdatedBadge">Cập nhật: <?= date('H:i') ?></span>
            </div>

            <div class="stacked-bar" role="img" aria-label="Tỷ lệ trạng thái công việc">
                <span class="bar-seg seg-done" style="width: <?= $pctCompleted ?>%" title="Hoàn thành: <?= $pctCompleted ?>%"></span>
                <span class="bar-seg seg-progress" style="width: <?= $pctInProgress ?>%" title="Đang làm: <?= $pctInProgress ?>%"></span>
                <span class="bar-seg seg-todo" style="width: <?= $pctTodo ?>%" title="Chưa làm: <?= $pctTodo ?>%"></span>
            </div>

            <div class="status-legend">
                <div class="legend-item">
                    <span class="dot dot-done"></span>
                    <span>Hoàn thành</span>
                    <strong><?= $completedTasks ?> (<?= $pctCompleted ?>%)</strong>
                </div>
                <div class="legend-item">
                    <span class="dot dot-progress"></span>
                    <span>Đang làm</span>
                    <strong><?= $inProgress ?> (<?= $pctInProgress ?>%)</strong>
                </div>
                <div class="legend-item">
                    <span class="dot dot-todo"></span>
                    <span>Chưa làm</span>
                    <strong><?= $todoTasks ?> (<?= $pctTodo ?>%)</strong>
                </div>
            </div>
        </article>

        <article class="panel-card">
            <div class="panel-header">
                <h2>Thống kê theo mức độ ưu tiên</h2>
                <a href="index.php?route=tasks" class="panel-link">Xem tất cả →</a>
            </div>
            <?php
            $priorities = [
                'Cao'        => ['class' => 'prio-high',   'count' => (int)($priorityStats['Cao'] ?? 0)],
                'Trung bình' => ['class' => 'prio-medium', 'count' => (int)($priorityStats['Trung bình'] ?? 0)],
                'Thấp'       => ['class' => 'prio-low',    'count' => (int)($priorityStats['Thấp'] ?? 0)],
            ];
            ?>
            <div class="priority-list">
                <?php foreach ($priorities as $label => $info):
                    $pct = $totalTasks > 0 ? round(($info['count'] / $totalTasks) * 100, 1) : 0;
                ?>
                    <div class="priority-row">
                        <div class="priority-row-head">
                            <span class="badge <?= $info['class'] ?>"><?= $e($label) ?></span>
                            <span><strong><?= $info['count'] ?></strong> công việc (<?= $pct ?>%)</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill <?= $info['class'] ?>" style="width: <?= $pct ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>
    </div>

    <!-- Tiến độ theo dự án & Phân bố nhãn -->
    <div class="dashboard-grid-2">
        <article class="panel-card">
            <div class="panel-header">
                <h2>Tiến độ theo dự án</h2>
                <a href="index.php?route=projects" class="panel-link">Quản lý dự án →</a>
            </div>
            <?php if (empty($projectProgress)): ?>
                <p class="empty-state">Chưa có dự án nào. Hãy tạo dự án đầu tiên để nhóm công việc.</p>
            <?php else: ?>
                <div class="project-progress-list">
                    <?php foreach ($projectProgress as $proj): ?>
                        <div class="project-progress-item">
                            <div class="project-row-head">
                                <strong><?= $e($proj['tenduan']) ?></strong>
                                <span class="muted">
                                    <?= (int)$proj['hoan_thanh'] ?>/<?= (int)$proj['tong_cv'] ?> hoàn thành
                                    (<?= (float)$proj['phan_tram'] ?>%)
                                </span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill fill-primary" style="width: <?= (float)$proj['phan_tram'] ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>

        <article class="panel-card">
            <div class="panel-header">
                <h2>Phân bố công việc theo nhãn</h2>
                <a href="index.php?route=tags" class="panel-link">Quản lý nhãn →</a>
            </div>
            <?php if (empty($tagStats)): ?>
                <p class="empty-state">Chưa có nhãn phân loại nào.</p>
            <?php else: ?>
                <div class="tag-cloud">
                    <?php foreach ($tagStats as $tag):
                        $color = preg_match('/^#[0-9a-fA-F]{3,6}$/', (string)($tag['mau'] ?? '')) ? $tag['mau'] : '#2563eb';
                    ?>
                        <span class="tag-pill" style="--tag-color: <?= $e($color) ?>">
                            <span class="tag-dot"></span>
                            <?= $e($tag['tennhan']) ?>
                            <span class="tag-count"><?= (int)$tag['so_congviec'] ?></span>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>
    </div>

    <!-- Công việc sắp đến hạn & Nhắc việc sắp tới -->
    <div class="dashboard-grid-2">
        <article class="panel-card">
            <div class="panel-header">
                <h2>Công việc sắp đến hạn</h2>
                <?php if (!empty($overdueTasks)): ?>
                    <span class="badge prio-high"><?= count($overdueTasks) ?> quá hạn</span>
                <?php endif; ?>
            </div>

            <?php if (!empty($overdueTasks)): ?>
                <div class="sub-list-title text-danger">Cần xử lý ngay (Quá hạn)</div>
                <ul class="task-mini-list">
                    <?php foreach ($overdueTasks as $t): ?>
                        <li class="task-mini-item is-overdue">
                            <div>
                                <a href="index.php?route=tasks/detail&id=<?= (int)$t['congviec_id'] ?>" class="task-mini-link">
                                    <?= $e($t['tieude']) ?>
                                </a>
                                <div class="muted small">
                                    <?= $e($t['tenduan'] ?? 'Không thuộc dự án') ?> · Hạn: <?= $e(date('d/m/Y H:i', strtotime((string)$t['hanhoanthanh']))) ?>
                                </div>
                            </div>
                            <span class="badge prio-high"><?= $e($t['mucuutien']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <div class="sub-list-title">Sắp đến hạn</div>
            <?php if (empty($upcomingTasks)): ?>
                <p class="empty-state">Không có công việc sắp đến hạn.</p>
            <?php else: ?>
                <ul class="task-mini-list">
                    <?php foreach ($upcomingTasks as $t): ?>
                        <li class="task-mini-item">
                            <div>
                                <a href="index.php?route=tasks/detail&id=<?= (int)$t['congviec_id'] ?>" class="task-mini-link">
                                    <?= $e($t['tieude']) ?>
                                </a>
                                <div class="muted small">
                                    <?= $e($t['tenduan'] ?? 'Không thuộc dự án') ?> · Hạn: <?= $e(date('d/m/Y H:i', strtotime((string)$t['hanhoanthanh']))) ?>
                                </div>
                            </div>
                            <span class="badge status-badge"><?= $e($t['trangthai']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </article>

        <article class="panel-card">
            <div class="panel-header">
                <h2>Nhắc việc sắp tới</h2>
                <a href="index.php?route=reminders" class="panel-link">Xem tất cả →</a>
            </div>
            <?php if (empty($upcomingReminders)): ?>
                <p class="empty-state">Chưa có lịch nhắc việc nào đang chờ.</p>
            <?php else: ?>
                <ul class="reminder-mini-list" id="dashboardReminderList">
                    <?php foreach ($upcomingReminders as $rm):
                        $isPast = strtotime((string)$rm['thoigian_nhac']) < time();
                    ?>
                        <li class="reminder-mini-item <?= $isPast ? 'is-overdue' : '' ?>" data-reminder-id="<?= (int)$rm['nhacnho_id'] ?>">
                            <div>
                                <strong><?= $e($rm['congviec_tieude']) ?></strong>
                                <div class="muted small">
                                    ⏰ <?= $e(date('d/m/Y H:i', strtotime((string)$rm['thoigian_nhac']))) ?>
                                    <?= $isPast ? '<span class="text-danger"> (Đã quá giờ)</span>' : '' ?>
                                </div>
                            </div>
                            <button
                                type="button"
                                class="btn btn-sm btn-success js-reminder-status"
                                data-id="<?= (int)$rm['nhacnho_id'] ?>"
                                data-status="Đã nhắc"
                                data-url="index.php?route=reminders/status"
                            >
                                ✓ Đã nhắc
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </article>
    </div>
</section>

<div id="toastContainer" class="toast-container" aria-live="polite"></div>

<script src="assets/js/main.js"></script>
<script src="assets/js/ajax.js"></script>

<?php
if ($hasLayouts) {
    require_once $footerFile;
} else {
    echo '</main></div></body></html>';
}
