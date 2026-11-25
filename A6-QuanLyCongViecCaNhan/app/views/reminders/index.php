<?php
/**
 * Giao diện Quản lý danh sách Nhắc việc (`nhac_nho`)
 * Phân hệ theo dõi công việc (Thành viên 4: Sỏn Sạ Vẳn)
 *
 * Biến đầu vào từ ReminderController::index():
 * - $pageTitle, $csrfToken, $filterStatus, $keyword
 * - $reminders, $reminderCounts, $tasks, $flashSuccess, $flashError
 */

$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');

$headerFile  = __DIR__ . '/../layouts/header.php';
$sidebarFile = __DIR__ . '/../layouts/sidebar.php';
$footerFile  = __DIR__ . '/../layouts/footer.php';
$hasLayouts  = file_exists($headerFile) && file_exists($footerFile);

$filterStatus = $filterStatus ?? '';
$keyword      = $keyword ?? '';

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
    <title><?= $e($pageTitle ?? 'Quản lý nhắc việc') ?> - Quản lý Công việc Cá nhân</title>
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
            <a href="index.php?route=dashboard" class="nav-link">Tổng quan</a>
            <a href="index.php?route=tasks" class="nav-link">Công việc</a>
            <a href="index.php?route=projects" class="nav-link">Dự án</a>
            <a href="index.php?route=tags" class="nav-link">Nhãn</a>
            <a href="index.php?route=reminders" class="nav-link active">Nhắc việc</a>
            <a href="index.php?route=profile" class="nav-link">Tài khoản</a>
            <a href="index.php?route=logout" class="nav-link nav-link-danger">Đăng xuất</a>
        </nav>
    </aside>
    <main class="app-main">
<?php } ?>

<link rel="stylesheet" href="assets/css/dashboard.css">

<section class="reminders-page" data-csrf="<?= $e($csrfToken ?? '') ?>">
    <header class="page-header">
        <div>
            <button type="button" class="btn-icon mobile-menu-btn" id="sidebarToggle" aria-label="Mở menu">☰</button>
            <h1 class="page-title">Quản lý nhắc việc</h1>
            <p class="page-subtitle">Thiết lập thời gian nhắc nhở cho từng công việc để không bỏ lỡ hạn hoàn thành.</p>
        </div>
        <div class="page-actions">
            <a href="index.php?route=dashboard" class="btn btn-outline">← Quay lại Tổng quan</a>
        </div>
    </header>

    <?php if (!empty($flashSuccess)): ?>
        <div class="alert alert-success js-auto-dismiss"><?= $e($flashSuccess) ?></div>
    <?php endif; ?>
    <?php if (!empty($flashError)): ?>
        <div class="alert alert-danger js-auto-dismiss"><?= $e($flashError) ?></div>
    <?php endif; ?>

    <!-- Thống kê nhanh nhắc việc -->
    <div class="kpi-grid kpi-grid-4">
        <div class="kpi-card">
            <div class="kpi-label">Tổng số nhắc việc</div>
            <div class="kpi-value" id="rmCountTotal"><?= (int)($reminderCounts['total'] ?? 0) ?></div>
        </div>
        <div class="kpi-card kpi-progress">
            <div class="kpi-label">Chưa nhắc</div>
            <div class="kpi-value" id="rmCountPending"><?= (int)($reminderCounts['chua_nhac'] ?? 0) ?></div>
        </div>
        <div class="kpi-card kpi-done">
            <div class="kpi-label">Đã nhắc</div>
            <div class="kpi-value" id="rmCountSent"><?= (int)($reminderCounts['da_nhac'] ?? 0) ?></div>
        </div>
        <div class="kpi-card kpi-overdue">
            <div class="kpi-label">Đã hủy</div>
            <div class="kpi-value" id="rmCountCancelled"><?= (int)($reminderCounts['da_huy'] ?? 0) ?></div>
        </div>
    </div>

    <div class="reminders-layout">
        <!-- Form thêm nhắc việc mới -->
        <article class="panel-card">
            <div class="panel-header">
                <h2>Tạo nhắc việc mới</h2>
            </div>

            <form
                id="createReminderForm"
                action="index.php?route=reminders/create"
                method="POST"
                class="stack-form"
            >
                <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">

                <div class="form-group">
                    <label for="congviec_id">Chọn công việc <span class="text-danger">*</span></label>
                    <select id="congviec_id" name="congviec_id" required>
                        <option value="">-- Chọn công việc cần nhắc --</option>
                        <?php foreach ($tasks ?? [] as $task): ?>
                            <option value="<?= (int)$task['congviec_id'] ?>">
                                <?= $e($task['tieude']) ?>
                                <?= !empty($task['tenduan']) ? ' (' . $e($task['tenduan']) . ')' : '' ?>
                                [<?= $e($task['trangthai']) ?>]
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="thoigian_nhac">Thời gian nhắc <span class="text-danger">*</span></label>
                    <input
                        type="datetime-local"
                        id="thoigian_nhac"
                        name="thoigian_nhac"
                        value="<?= $e(date('Y-m-d\TH:i', strtotime('+1 hour'))) ?>"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-block">+ Lưu nhắc việc</button>
            </form>
        </article>

        <!-- Danh sách nhắc việc + Bộ lọc -->
        <article class="panel-card">
            <div class="panel-header">
                <h2>Danh sách lịch nhắc</h2>
                <form method="GET" action="index.php" class="filter-bar">
                    <input type="hidden" name="route" value="reminders">
                    <input
                        type="search"
                        name="q"
                        value="<?= $e($keyword) ?>"
                        placeholder="Tìm theo tên công việc..."
                        class="input-sm"
                    >
                    <select name="trangthai" class="input-sm" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        <option value="Chưa nhắc" <?= $filterStatus === 'Chưa nhắc' ? 'selected' : '' ?>>Chưa nhắc</option>
                        <option value="Đã nhắc" <?= $filterStatus === 'Đã nhắc' ? 'selected' : '' ?>>Đã nhắc</option>
                        <option value="Đã hủy" <?= $filterStatus === 'Đã hủy' ? 'selected' : '' ?>>Đã hủy</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline">Lọc</button>
                </form>
            </div>

            <?php if (empty($reminders)): ?>
                <p class="empty-state">Chưa có nhắc việc nào phù hợp với bộ lọc hiện tại.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" id="remindersTable">
                        <thead>
                            <tr>
                                <th>Công việc</th>
                                <th>Thời gian nhắc</th>
                                <th>Trạng thái</th>
                                <th class="text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reminders as $rm):
                                $status = (string)$rm['trangthai'];
                                $badgeClass = match ($status) {
                                    'Đã nhắc'   => 'badge-success',
                                    'Đã hủy'    => 'badge-muted',
                                    default     => 'badge-warning',
                                };
                                $isLate = ($status === 'Chưa nhắc') && (strtotime((string)$rm['thoigian_nhac']) < time());
                                $dtInputVal = date('Y-m-d\TH:i', strtotime((string)$rm['thoigian_nhac']));
                            ?>
                                <tr data-reminder-row="<?= (int)$rm['nhacnho_id'] ?>" class="<?= $isLate ? 'row-overdue' : '' ?>">
                                    <td>
                                        <div class="cell-title">
                                            <a href="index.php?route=tasks/detail&id=<?= (int)$rm['congviec_id'] ?>">
                                                <?= $e($rm['congviec_tieude']) ?>
                                            </a>
                                        </div>
                                        <div class="muted small">
                                            <?= $e($rm['tenduan'] ?? 'Không thuộc dự án') ?> · Ưu tiên: <?= $e($rm['mucuutien']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?= $e(date('d/m/Y H:i', strtotime((string)$rm['thoigian_nhac']))) ?></strong>
                                        <?php if ($isLate): ?>
                                            <div class="small text-danger">Đã quá giờ nhắc</div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $badgeClass ?> js-status-badge"><?= $e($status) ?></span>
                                    </td>
                                    <td class="text-right action-cell">
                                        <?php if ($status !== 'Đã nhắc'): ?>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-success js-reminder-status"
                                                data-id="<?= (int)$rm['nhacnho_id'] ?>"
                                                data-status="Đã nhắc"
                                                data-url="index.php?route=reminders/status"
                                            >
                                                Đã nhắc
                                            </button>
                                        <?php endif; ?>

                                        <?php if ($status === 'Chưa nhắc'): ?>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline js-reminder-status"
                                                data-id="<?= (int)$rm['nhacnho_id'] ?>"
                                                data-status="Đã hủy"
                                                data-url="index.php?route=reminders/status"
                                            >
                                                Hủy
                                            </button>
                                        <?php else: ?>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline js-reminder-status"
                                                data-id="<?= (int)$rm['nhacnho_id'] ?>"
                                                data-status="Chưa nhắc"
                                                data-url="index.php?route=reminders/status"
                                            >
                                                Đặt lại
                                            </button>
                                        <?php endif; ?>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline js-open-edit-reminder"
                                            data-id="<?= (int)$rm['nhacnho_id'] ?>"
                                            data-task-id="<?= (int)$rm['congviec_id'] ?>"
                                            data-time="<?= $e($dtInputVal) ?>"
                                            data-status="<?= $e($status) ?>"
                                        >
                                            Sửa
                                        </button>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger js-reminder-delete"
                                            data-id="<?= (int)$rm['nhacnho_id'] ?>"
                                            data-url="index.php?route=reminders/delete"
                                        >
                                            Xóa
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </article>
    </div>
</section>

<!-- Modal sửa nhắc việc -->
<div class="modal-backdrop" id="editReminderModal" hidden>
    <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="editReminderTitle">
        <div class="modal-header">
            <h3 id="editReminderTitle">Chỉnh sửa nhắc việc</h3>
            <button type="button" class="btn-icon js-close-modal" aria-label="Đóng">✕</button>
        </div>
        <form id="editReminderForm" action="index.php?route=reminders/update" method="POST" class="stack-form">
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
            <input type="hidden" name="nhacnho_id" id="edit_nhacnho_id">

            <div class="form-group">
                <label for="edit_congviec_id">Công việc</label>
                <select id="edit_congviec_id" name="congviec_id" required>
                    <?php foreach ($tasks ?? [] as $task): ?>
                        <option value="<?= (int)$task['congviec_id'] ?>"><?= $e($task['tieude']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="edit_thoigian_nhac">Thời gian nhắc</label>
                <input type="datetime-local" id="edit_thoigian_nhac" name="thoigian_nhac" required>
            </div>

            <div class="form-group">
                <label for="edit_trangthai">Trạng thái</label>
                <select id="edit_trangthai" name="trangthai" required>
                    <option value="Chưa nhắc">Chưa nhắc</option>
                    <option value="Đã nhắc">Đã nhắc</option>
                    <option value="Đã hủy">Đã hủy</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline js-close-modal">Đóng</button>
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

<div id="toastContainer" class="toast-container" aria-live="polite"></div>

<script src="assets/js/main.js"></script>
<script src="assets/js/ajax.js"></script>

<?php
if ($hasLayouts) {
    require_once $footerFile;
} else {
    echo '</main></div></body></html>';
}
