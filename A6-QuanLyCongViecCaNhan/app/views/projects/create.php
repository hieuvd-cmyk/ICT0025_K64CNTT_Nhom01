<?php
$extraCss = ['projects.css'];
$extraJs = ['project.js'];
require __DIR__ . '/../layouts/header.php';
$errors = $errors ?? [];
$old = $old ?? [];
$color = $old['color'] ?? '#0e7c66';
?>
<header class="page-head">
    <div>
        <h1>Thêm dự án</h1>
        <p class="lede">Đặt tên, chọn màu để nhận ra dự án nhanh trong danh sách.</p>
    </div>
</header>

<form class="form" method="post" action="<?= $base ?>/projects/store" data-validate novalidate>
    <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
        <label for="name">Tên dự án</label>
        <input class="input" type="text" id="name" name="name" maxlength="100" required
               value="<?= esc($old['name'] ?? '') ?>" aria-describedby="name-error">
        <p class="field-error" id="name-error"><?= esc($errors['name'] ?? '') ?></p>
    </div>

    <div class="field<?= isset($errors['description']) ? ' has-error' : '' ?>">
        <label for="description">Mô tả <span class="optional">(không bắt buộc)</span></label>
        <textarea class="input" id="description" name="description" rows="4" maxlength="500"
                  data-counter="desc-counter"><?= esc($old['description'] ?? '') ?></textarea>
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
        <button type="submit" class="btn btn-primary">Lưu dự án</button>
    </div>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
