<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$isEdit = $label !== null;
$color = ($label && preg_match('/^#[0-9A-Fa-f]{6}$/', (string)$label['color'])) ? $label['color'] : '#6366F1';
?>
<section class="card formcard">
    <a class="link-more" href="?page=labels">← Quay lại danh sách nhãn</a>
    <h1 style="margin-top:8px;"><?= $isEdit ? 'Chỉnh sửa nhãn' : 'Tạo nhãn mới' ?></h1>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <input type="hidden" name="id" value="<?= $e($label['id'] ?? 0) ?>">
        <input type="hidden" name="action" value="save_label">

        <label for="name">Tên nhãn *</label>
        <input id="name" name="name" maxlength="100" required autofocus value="<?= $e($label['name'] ?? '') ?>" placeholder="Ví dụ: Học tập">

        <label for="color">Màu nhãn</label>
        <input id="color" type="color" name="color" value="<?= $e($color) ?>" style="height:44px;padding:4px;">

        <div class="form-actions">
            <button class="btn primary" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Tạo nhãn' ?></button>
            <a class="btn light" href="?page=labels">Hủy</a>
        </div>
    </form>
</section>
