<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$isEdit = $project !== null;
?>
<section class="card formcard">
    <a class="link-more" href="?page=projects">← Quay lại danh sách dự án</a>
    <h1 style="margin-top:8px;"><?= $isEdit ? 'Chỉnh sửa dự án' : 'Tạo dự án mới' ?></h1>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <input type="hidden" name="id" value="<?= $e($project['id'] ?? 0) ?>">
        <input type="hidden" name="action" value="save_project">

        <label for="name">Tên dự án *</label>
        <input id="name" name="name" maxlength="150" required autofocus value="<?= $e($project['name'] ?? '') ?>" placeholder="Ví dụ: Học tập học kỳ 1">

        <label for="description">Mô tả</label>
        <textarea id="description" name="description" rows="4" maxlength="10000" placeholder="Mục tiêu và nội dung chính của dự án..."><?= $e($project['description'] ?? '') ?></textarea>

        <div class="form-actions">
            <button class="btn primary" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Tạo dự án' ?></button>
            <a class="btn light" href="?page=projects">Hủy</a>
        </div>
    </form>
</section>
