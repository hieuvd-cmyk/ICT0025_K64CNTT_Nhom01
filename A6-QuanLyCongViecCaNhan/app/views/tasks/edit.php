<?php
// Giao dien chinh sua cong viec

$task = $task ?? [];
$projects = $projects ?? [];
$tags = $tags ?? [];
$csrfToken = $csrfToken ?? '';
$errors = $errors ?? [];
$old = $old ?? [];

$taskId = (int)($task['id'] ?? 0);
$selectedTagIds = array_map('intval', is_array($old['tag_ids'] ?? null) ? $old['tag_ids'] : []);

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
            <h1 class="task-page__title">Chinh sua cong viec #<?= $taskId ?></h1>
            <p class="task-page__subtitle">Cap nhat noi dung, trang thai, muc do uu tien va nhan</p>
        </div>
        <div class="task-page__actions">
            <a href="index.php?route=tasks/detail&id=<?= $taskId ?>" class="btn btn-light">Xem chi tiet</a>
            <a href="index.php?route=tasks" class="btn btn-light">Danh sach</a>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Vui long kiem tra lai du lieu:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars((string)$err, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <section class="task-form-card">
        <form method="POST" action="index.php?route=tasks/update" id="taskEditForm" class="task-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id" value="<?= $taskId ?>">

            <div class="form-row">
                <label for="taskTitle">Tieu de cong viec <span class="required">*</span></label>
                <input
                    type="text"
                    id="taskTitle"
                    name="title"
                    maxlength="255"
                    required
                    value="<?= htmlspecialchars((string)($old['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                >
                <?php if (!empty($errors['title'])): ?>
                    <small class="field-error"><?= htmlspecialchars((string)$errors['title'], ENT_QUOTES, 'UTF-8') ?></small>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <label for="taskDescription">Mo ta chi tiet</label>
                <textarea
                    id="taskDescription"
                    name="description"
                    rows="5"
                ><?= htmlspecialchars((string)($old['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="form-grid-2">
                <div class="form-row">
                    <label for="taskStatus">Trang thai</label>
                    <select id="taskStatus" name="status">
                        <option value="pending" <?= (($old['status'] ?? '') === 'pending') ? 'selected' : '' ?>>Cho xu ly</option>
                        <option value="in_progress" <?= (($old['status'] ?? '') === 'in_progress') ? 'selected' : '' ?>>Dang lam</option>
                        <option value="completed" <?= (($old['status'] ?? '') === 'completed') ? 'selected' : '' ?>>Hoan thanh</option>
                        <option value="cancelled" <?= (($old['status'] ?? '') === 'cancelled') ? 'selected' : '' ?>>Da huy</option>
                    </select>
                </div>

                <div class="form-row">
                    <label for="taskPriority">Do uu tien</label>
                    <select id="taskPriority" name="priority">
                        <option value="low" <?= (($old['priority'] ?? '') === 'low') ? 'selected' : '' ?>>Thap</option>
                        <option value="medium" <?= (($old['priority'] ?? '') === 'medium') ? 'selected' : '' ?>>Trung binh</option>
                        <option value="high" <?= (($old['priority'] ?? '') === 'high') ? 'selected' : '' ?>>Cao</option>
                        <option value="urgent" <?= (($old['priority'] ?? '') === 'urgent') ? 'selected' : '' ?>>Khan cap</option>
                    </select>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-row">
                    <label for="taskProject">Du an</label>
                    <select id="taskProject" name="project_id">
                        <option value="">-- Khong thuoc du an nao --</option>
                        <?php foreach ($projects as $proj): ?>
                            <option value="<?= (int)$proj['id'] ?>" <?= ((string)($old['project_id'] ?? '') === (string)$proj['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars((string)$proj['name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <label for="taskDueDate">Han chot</label>
                    <input
                        type="date"
                        id="taskDueDate"
                        name="due_date"
                        value="<?= htmlspecialchars((string)($old['due_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>
            </div>

            <div class="form-row">
                <label>Nhan phan loai</label>
                <?php if (empty($tags)): ?>
                    <p class="text-muted">Chua co nhan nao.</p>
                <?php else: ?>
                    <div class="checkbox-group">
                        <?php foreach ($tags as $tag): ?>
                            <?php $tid = (int)$tag['id']; ?>
                            <label class="checkbox-item">
                                <input
                                    type="checkbox"
                                    name="tag_ids[]"
                                    value="<?= $tid ?>"
                                    <?= in_array($tid, $selectedTagIds, true) ? 'checked' : '' ?>
                                >
                                <span><?= htmlspecialchars((string)$tag['name'], ENT_QUOTES, 'UTF-8') ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Cap nhat cong viec</button>
                <a href="index.php?route=tasks" class="btn btn-light">Huy bo</a>
            </div>
        </form>
    </section>
</main>

<script src="assets/js/task.js"></script>

<?php
if (file_exists($footerPath)) {
    require_once $footerPath;
}
?>