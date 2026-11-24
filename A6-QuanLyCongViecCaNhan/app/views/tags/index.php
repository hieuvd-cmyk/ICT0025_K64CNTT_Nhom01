<?php
$extraCss = ['projects.css'];
$extraJs = ['project.js'];
require __DIR__ . '/../layouts/header.php';
$errors = $errors ?? [];
$old = $old ?? [];
?>
<header class="page-head">
    <div>
        <h1>Nhãn</h1>
        <p class="lede">Gắn nhãn để lọc công việc theo chủ đề, ví dụ "gấp", "học tập", "cá nhân".</p>
    </div>
</header>

<form class="tag-add" method="post" action="<?= $base ?>/tags/store" data-validate novalidate>
    <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
        <label for="tag-name">Tên nhãn mới</label>
        <div class="tag-add-row">
            <input class="input" type="text" id="tag-name" name="name" maxlength="50" required
                   value="<?= esc($old['name'] ?? '') ?>" aria-describedby="tag-name-error">
            <input type="color" name="color" value="<?= esc($old['color'] ?? '#0e7c66') ?>" aria-label="Màu nhãn">
            <button type="submit" class="btn btn-primary">Thêm nhãn</button>
        </div>
        <p class="field-error" id="tag-name-error"><?= esc($errors['name'] ?? '') ?></p>
    </div>
</form>

<?php if (empty($tags)): ?>
    <section class="empty">
        <h2>Chưa có nhãn nào</h2>
        <p>Nhập tên ở ô phía trên và chọn một màu để tạo nhãn đầu tiên.</p>
    </section>
<?php else: ?>
    <ul class="tag-list">
        <?php foreach ($tags as $t): ?>
            <li class="tag-row" style="--c: <?= esc($t['color']) ?>">
                <span class="tag-chip"><?= esc($t['name']) ?></span>
                <span class="tag-count"><?= (int)$t['task_count'] ?> công việc</span>
                <span class="tag-actions">
                    <button type="button" class="btn btn-ghost btn-sm"
                            data-edit-tag
                            data-action="<?= $base ?>/tags/update/<?= (int)$t['id'] ?>"
                            data-name="<?= esc($t['name']) ?>"
                            data-color="<?= esc($t['color']) ?>">Sửa</button>
                    <button type="button" class="btn btn-ghost btn-sm btn-danger-text"
                            data-confirm
                            data-action="<?= $base ?>/tags/delete/<?= (int)$t['id'] ?>"
                            data-title="Xóa nhãn này?"
                            data-text="Nhãn &quot;<?= esc($t['name']) ?>&quot; sẽ được gỡ khỏi <?= (int)$t['task_count'] ?> công việc đang gắn.">Xóa</button>
                </span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<dialog id="tag-dialog" class="dialog" aria-labelledby="tag-dialog-title">
    <form method="post" id="tag-edit-form" data-validate novalidate>
        <h2 id="tag-dialog-title">Sửa nhãn</h2>
        <div class="field">
            <label for="tag-edit-name">Tên nhãn</label>
            <input class="input" type="text" id="tag-edit-name" name="name" maxlength="50" required>
            <p class="field-error"></p>
        </div>
        <div class="field">
            <label for="tag-edit-color">Màu nhãn</label>
            <input type="color" id="tag-edit-color" name="color" value="#0e7c66">
        </div>
        <div class="dialog-actions">
            <button type="button" class="btn btn-ghost" data-close-dialog>Hủy</button>
            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
        </div>
    </form>
</dialog>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
