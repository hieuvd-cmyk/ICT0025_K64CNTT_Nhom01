<?php
$extraCss = ['projects.css'];
$extraJs = ['project.js'];
require __DIR__ . '/../layouts/header.php';
$errors = $errors ?? [];
$old = $old ?? [];
// Ưu tiên dữ liệu người dùng vừa nhập (khi lỗi), nếu không dùng dữ liệu đã lưu
$name = $old['name'] ?? $project['name'];
$description = $old['description'] ?? $project['description'];
$color = $old['color'] ?? $project['color'];
?>
<header class="page-head">
    <div>
        <h1>Sửa dự án</h1>
        <p class="lede">Chỉnh thông tin của dự án "<?= esc($project['name']) ?>".</p>
    </div>
</header>

<form class="form" method="post" action="<?= $base ?>/projects/update/<?= (int)$project['id'] ?>" data-validate novalidate>
    <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
        <label for="name">Tên dự án</label>
        <input class="input" type="text" id="name" name="name" maxlength="100" required
               value="<?= esc($name) ?>" aria-describedby="name-error">
        <p class="field-error" id="name-error"><?= esc($errors['name'] ?? '') ?></p>
    </div>

    <div class="field<?= isset($errors['description']) ? ' has-error' : '' ?>">
        <label for="description">Mô tả <span class="optional">(không bắt buộc)</span></label>
        <textarea class="input" id="description" name="description" rows="4" maxlength="500"
                  data-counter="desc-counter"><?= esc($description) ?></textarea>
        <p class="field-hint"><span id="desc-counter">0</span>/500 ký tự</p>
        <p class="field-error"><?= esc($errors['description'] ?? '') ?></p>
    </div>

    <div class="field<?= isset($errors['color']) ? ' has-error' : '' ?>">
        <label for="color">Màu nhận diện</label>
        <div class="color-field">
            <input type="color" id="color" name="color" value="<?= esc($color) ?>">
            <div class="swatches" role="group" aria-label="Màu gợi ý">
                <?php foreach (['#0e7c66', '#2563eb', '#7c3aed', '#c2410c', '#be185d', '#4b5563'] as $s): ?>
                    <button type="button" class="swatch" data-color="<?= $s ?>" style="--c: <?= $s ?>" aria-label="Chọn màu <?= $s ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
        <p class="field-error"><?= esc($errors['color'] ?? '') ?></p>
    </div>

    <div class="form-actions">
        <a class="btn btn-ghost" href="<?= $base ?>/projects">Hủy</a>
        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
    </div>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
