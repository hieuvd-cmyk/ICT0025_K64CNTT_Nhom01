<?php
// Giao dien danh sach cong viec, bo loc va thong ke nhanh

$tasks = $tasks ?? [];
$filters = $filters ?? [];
$statusCounts = $statusCounts ?? [
    'all' => 0,
    'pending' => 0,
    'in_progress' => 0,
    'completed' => 0,
    'cancelled' => 0,
];
$projects = $projects ?? [];
$tags = $tags ?? [];
$csrfToken = $csrfToken ?? '';
$flashSuccess = $flashSuccess ?? null;
$flashError = $flashError ?? null;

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

<main class="task-page" data-csrf-token="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <div class="task-page__header">
        <div>
            <h1 class="task-page__title">Quan ly cong viec</h1>
            <p class="task-page__subtitle">Theo doi, loc, cap nhat tien do va xu ly cong viec ca nhan</p>
        </div>
        <div class="task-page__actions">
            <a href="index.php?route=tasks/create" class="btn btn-primary">+ Them cong viec</a>
        </div>
    </div>

    <?php if (!empty($flashSuccess)): ?>
        <div class="alert alert-success" role="alert">
            <?= htmlspecialchars((string)$flashSuccess, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($flashError)): ?>
        <div class="alert alert-error" role="alert">
            <?= htmlspecialchars((string)$flashError, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <section class="task-stats" aria-label="Thong ke trang thai cong viec">
        <a href="index.php?route=tasks" class="stat-card <?= empty($filters['status']) ? 'is-active' : '' ?>">
            <span class="stat-card__label">Tat ca</span>
            <strong class="stat-card__value" data-count-status="all"><?= (int)$statusCounts['all'] ?></strong>
        </a>
        <a href="index.php?route=tasks&status=pending" class="stat-card <?= (($filters['status'] ?? '') === 'pending') ? 'is-active' : '' ?>">
            <span class="stat-card__label">Cho xu ly</span>
            <strong class="stat-card__value" data-count-status="pending"><?= (int)$statusCounts['pending'] ?></strong>
        </a>
        <a href="index.php?route=tasks&status=in_progress" class="stat-card <?= (($filters['status'] ?? '') === 'in_progress') ? 'is-active' : '' ?>">
            <span class="stat-card__label">Dang lam</span>
            <strong class="stat-card__value" data-count-status="in_progress"><?= (int)$statusCounts['in_progress'] ?></strong>
        </a>
        <a href="index.php?route=tasks&status=completed" class="stat-card <?= (($filters['status'] ?? '') === 'completed') ? 'is-active' : '' ?>">
            <span class="stat-card__label">Hoan thanh</span>
            <strong class="stat-card__value" data-count-status="completed"><?= (int)$statusCounts['completed'] ?></strong>
        </a>
        <a href="index.php?route=tasks&status=cancelled" class="stat-card <?= (($filters['status'] ?? '') === 'cancelled') ? 'is-active' : '' ?>">
            <span class="stat-card__label">Da huy</span>
            <strong class="stat-card__value" data-count-status="cancelled"><?= (int)$statusCounts['cancelled'] ?></strong>
        </a>
    </section>

    <section class="task-filter-box">
        <form method="GET" action="index.php" class="task-filter-form" id="taskFilterForm">
            <input type="hidden" name="route" value="tasks">

            <div class="filter-group">
                <label for="filterSearch">Tim kiem</label>
                <input
                    type="text"
                    id="filterSearch"
                    name="search"
                    value="<?= htmlspecialchars((string)($filters['search'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Nhap tieu de hoac mo ta..."
                >
            </div>

            <div class="filter-group">
                <label for="filterStatus">Trang thai</label>
                <select id="filterStatus" name="status">
                    <option value="">-- Tat ca --</option>
                    <?php foreach ($statusLabels as $stKey => $stText): ?>
                        <option value="<?= $stKey ?>" <?= (($filters['status'] ?? '') === $stKey) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($stText, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="filterPriority">Do uu tien</label>
                <select id="filterPriority" name="priority">
                    <option value="">-- Tat ca --</option>
                    <?php foreach ($priorityLabels as $prKey => $prText): ?>
                        <option value="<?= $prKey ?>" <?= (($filters['priority'] ?? '') === $prKey) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($prText, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="filterProject">Du an</label>
                <select id="filterProject" name="project_id">
                    <option value="">-- Tat ca du an --</option>
                    <?php foreach ($projects as $proj): ?>
                        <option value="<?= (int)$proj['id'] ?>" <?= ((string)($filters['project_id'] ?? '') === (string)$proj['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string)$proj['name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="filterTag">Nhan</label>
                <select id="filterTag" name="tag_id">
                    <option value="">-- Tat ca nhan --</option>
                    <?php foreach ($tags as $tag): ?>
                        <option value="<?= (int)$tag['id'] ?>" <?= ((string)($filters['tag_id'] ?? '') === (string)$tag['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string)$tag['name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="filterSort">Sap xep</label>
                <select id="filterSort" name="sort">
                    <option value="created_desc" <?= (($filters['sort'] ?? 'created_desc') === 'created_desc') ? 'selected' : '' ?>>Moi nhat</option>
                    <option value="due_asc" <?= (($filters['sort'] ?? '') === 'due_asc') ? 'selected' : '' ?>>Han chot gan nhat</option>
                    <option value="due_desc" <?= (($filters['sort'] ?? '') === 'due_desc') ? 'selected' : '' ?>>Han chot xa nhat</option>
                    <option value="priority_desc" <?= (($filters['sort'] ?? '') === 'priority_desc') ? 'selected' : '' ?>>Uu tien cao nhat</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-secondary">Loc ket qua</button>
                <a href="index.php?route=tasks" class="btn btn-light">Dat lai</a>
            </div>
        </form>
    </section>

    <section class="task-list-section">
        <?php if (empty($tasks)): ?>
            <div class="empty-state">
                <p>Chua co cong viec nao phu hop voi dieu kien hien tai.</p>
                <a href="index.php?route=tasks/create" class="btn btn-primary">Tao cong viec dau tien</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="task-table">
                    <thead>
                        <tr>
                            <th>Cong viec</th>
                            <th>Du an</th>
                            <th>Nhan</th>
                            <th>Uu tien</th>
                            <th>Trang thai</th>
                            <th>Han chot</th>
                            <th>Thao tac</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $task): ?>
                            <?php
                            $taskId = (int)$task['id'];
                            $st = (string)($task['status'] ?? 'pending');
                            $pr = (string)($task['priority'] ?? 'medium');
                            $dueDate = !empty($task['due_date']) ? htmlspecialchars((string)$task['due_date'], ENT_QUOTES, 'UTF-8') : 'Chua dat';
                            $projColor = !empty($task['project_color']) ? htmlspecialchars((string)$task['project_color'], ENT_QUOTES, 'UTF-8') : '#64748b';
                            ?>
                            <tr data-task-id="<?= $taskId ?>">
                                <td class="task-cell-title">
                                    <a href="index.php?route=tasks/detail&id=<?= $taskId ?>" class="task-title-link">
                                        <?= htmlspecialchars((string)$task['title'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                    <?php if (!empty($task['description'])): ?>
                                        <p class="task-desc-preview">
                                            <?= htmlspecialchars(mb_strimwidth((string)$task['description'], 0, 110, '...'), ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($task['project_name'])): ?>
                                        <span class="project-badge" style="border-left: 3px solid <?= $projColor ?>;">
                                            <?= htmlspecialchars((string)$task['project_name'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">Khong co</span>
                                    <?php endif; ?>
                                </td>
                                <td>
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
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="priority-badge priority-<?= htmlspecialchars($pr, ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($priorityLabels[$pr] ?? $pr, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="index.php?route=tasks/status" class="inline-status-form" data-ajax-status>
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= $taskId ?>">
                                        <select name="status" class="status-select status-<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" aria-label="Trang thai cong viec">
                                            <?php foreach ($statusLabels as $stKey => $stText): ?>
                                                <option value="<?= $stKey ?>" <?= ($st === $stKey) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($stText, ENT_QUOTES, 'UTF-8') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </td>
                                <td><?= $dueDate ?></td>
                                <td class="task-cell-actions">
                                    <a href="index.php?route=tasks/detail&id=<?= $taskId ?>" class="btn btn-sm btn-light">Chi tiet</a>
                                    <a href="index.php?route=tasks/edit&id=<?= $taskId ?>" class="btn btn-sm btn-secondary">Sua</a>
                                    <form method="POST" action="index.php?route=tasks/delete" class="inline-form delete-task-form" data-task-title="<?= htmlspecialchars((string)$task['title'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= $taskId ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Xoa</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<script src="assets/js/task.js"></script>

<?php
if (file_exists($footerPath)) {
    require_once $footerPath;
}
?>