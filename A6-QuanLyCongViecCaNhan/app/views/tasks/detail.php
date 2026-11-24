<?php
// Giao dien xem chi tiet mot cong viec

$task = $task ?? [];
$csrfToken = $csrfToken ?? '';
$taskId = (int)($task['id'] ?? 0);

$statusLabels = [
    'pending' => 'Cho xu ly',
    'in_progress' => 'Dang lam',
    'completed' => 'Hoan thanh',
    'cancelled' => 'Da huy',
];

$priorityLabels = [
    'low' => 'Thap',
    'medium' => 'Trung binh',
    'high' => 'Cao',
    'urgent' => 'Khan cap',
];

$st = (string)($task['status'] ?? 'pending');
$pr = (string)($task['priority'] ?? 'medium');

$headerPath = __DIR__ . '/../layouts/header.php';
$sidebarPath = __DIR__ . '/../layouts/sidebar.php';
$footerPath = __DIR__ . '/../layouts/footer.php';

if (file_exists($headerPath)) {
    require_once $headerPath;
}
if (file_exists($sidebarPath)) {
    require_once $sidebarPath;
}
?>

<link rel="stylesheet" href="assets/css/tasks.css">

<main class="task-page">
    <div class="task-page__header">
        <div>
            <h1 class="task-page__title"><?= htmlspecialchars((string)($task['title'] ?? 'Chi tiet cong viec'), ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="task-page__subtitle">Ma cong viec: #<?= $taskId ?></p>
        </div>
        <div class="task-page__actions">
            <a href="index.php?route=tasks/edit&id=<?= $taskId ?>" class="btn btn-secondary">Chinh sua</a>
            <a href="index.php?route=tasks" class="btn btn-light">Quay lai danh sach</a>
        </div>
    </div>

    <section class="task-detail-card">
        <div class="detail-meta-grid">
            <div class="detail-meta-item">
                <span class="meta-label">Trang thai</span>
                <span class="status-badge status-<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($statusLabels[$st] ?? $st, ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>

            <div class="detail-meta-item">
                <span class="meta-label">Do uu tien</span>
                <span class="priority-badge priority-<?= htmlspecialchars($pr, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($priorityLabels[$pr] ?? $pr, ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>

            <div class="detail-meta-item">
                <span class="meta-label">Du an</span>
                <span class="meta-value">
                    <?= !empty($task['project_name']) ? htmlspecialchars((string)$task['project_name'], ENT_QUOTES, 'UTF-8') : 'Khong co du an' ?>
                </span>
            </div>

            <div class="detail-meta-item">
                <span class="meta-label">Han chot</span>
                <span class="meta-value">
                    <?= !empty($task['due_date']) ? htmlspecialchars((string)$task['due_date'], ENT_QUOTES, 'UTF-8') : 'Chua dat han chot' ?>
                </span>
            </div>

            <div class="detail-meta-item">
                <span class="meta-label">Ngay tao</span>
                <span class="meta-value">
                    <?= !empty($task['created_at']) ? htmlspecialchars((string)$task['created_at'], ENT_QUOTES, 'UTF-8') : '-' ?>
                </span>
            </div>

            <div class="detail-meta-item">
                <span class="meta-label">Cap nhat lan cuoi</span>
                <span class="meta-value">
                    <?= !empty($task['updated_at']) ? htmlspecialchars((string)$task['updated_at'], ENT_QUOTES, 'UTF-8') : '-' ?>
                </span>
            </div>
        </div>

        <div class="detail-section">
            <h3>Nhan phan loai</h3>
            <?php if (!empty($task['tags'])): ?>
                <div class="tag-list">
                    <?php foreach ($task['tags'] as $tg): ?>
                        <?php $tagColor = !empty($tg['color']) ? htmlspecialchars((string)$tg['color'], ENT_QUOTES, 'UTF-8') : '#475569'; ?>
                        <span class="tag-badge" style="background-color: <?= $tagColor ?>20; color: <?= $tagColor ?>; border-color: <?= $tagColor ?>55;">
                            <?= htmlspecialchars((string)$tg['name'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted">Chua gan nhan nao cho cong viec nay.</p>
            <?php endif; ?>
        </div>

        <div class="detail-section">
            <h3>Mo ta chi tiet</h3>
            <div class="detail-description">
                <?php if (!empty($task['description'])): ?>
                    <?= nl2br(htmlspecialchars((string)$task['description'], ENT_QUOTES, 'UTF-8')) ?>
                <?php else: ?>
                    <p class="text-muted">Khong co mo ta chi tiet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="detail-footer-actions">
            <form method="POST" action="index.php?route=tasks/status" class="inline-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= $taskId ?>">
                <input type="hidden" name="status" value="<?= ($st === 'completed') ? 'in_progress' : 'completed' ?>">
                <button type="submit" class="btn btn-primary">
                    <?= ($st === 'completed') ? 'Chuyen sang Dang lam' : 'Danh dau Hoan thanh' ?>
                </button>
            </form>

            <form method="POST" action="index.php?route=tasks/delete" class="inline-form delete-task-form" data-task-title="<?= htmlspecialchars((string)($task['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= $taskId ?>">
                <button type="submit" class="btn btn-danger">Xoa cong viec</button>
            </form>
        </div>
    </section>
</main>

<script src="assets/js/task.js"></script>

<?php
if (file_exists($footerPath)) {
    require_once $footerPath;
}
?>