<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$av = !empty($currentUser['avatar']) ? 'uploads/avatars/' . $e($currentUser['avatar']) : '';
?>
<section class="card formcard">
    <h1>Hồ sơ cá nhân</h1>
    <p class="muted"><?= $e($currentUser['name']) ?> (<?= $e($currentUser['email']) ?>) · Vai trò: <?= $e($currentUser['role']) ?></p>
    <?php if ($av): ?>
        <img src="<?= $av ?>" alt="Avatar" style="width:96px;height:96px;border-radius:50%;object-fit:cover;margin:12px 0;border:2px solid #e2e8f0;">
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <label>Đổi ảnh đại diện (JPG, PNG, WEBP — tối đa 2MB)</label>
        <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,image/*" required>
        <button class="btn primary" name="action" value="upload_avatar">Tải ảnh lên</button>
    </form>
</section>
