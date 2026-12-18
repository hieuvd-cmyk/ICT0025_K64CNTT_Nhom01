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

<section class="card formcard" style="margin-top:18px;">
    <h2>Đổi mật khẩu</h2>
    <p class="muted">Dùng mật khẩu dài, riêng biệt và không chia sẻ với người khác.</p>
    <form method="post" action="?page=profile">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <label>Mật khẩu hiện tại</label>
        <input type="password" name="current_password" autocomplete="current-password" required>
        <label>Mật khẩu mới (ít nhất 12 ký tự)</label>
        <input type="password" name="new_password" minlength="12" maxlength="200" autocomplete="new-password" required>
        <label>Nhập lại mật khẩu mới</label>
        <input type="password" name="confirm_password" minlength="12" maxlength="200" autocomplete="new-password" required>
        <button class="btn primary" name="action" value="change_password">Cập nhật mật khẩu</button>
    </form>
</section>

<section class="card formcard" style="margin-top:18px;">
    <h2>Mã khôi phục mật khẩu</h2>
    <p class="muted">Tạo mã khôi phục để sử dụng khi quên mật khẩu. Mỗi mã chỉ dùng được một lần; tạo mã mới sẽ vô hiệu hóa mã cũ.</p>
    <?php if (!empty($_SESSION['new_recovery_code'])): ?>
        <p><strong>Mã khôi phục mới (hãy lưu lại ngay):</strong></p>
        <p style="font-size:20px;letter-spacing:2px;overflow-wrap:anywhere;"><?= $e($_SESSION['new_recovery_code']) ?></p>
        <?php unset($_SESSION['new_recovery_code']); ?>
    <?php endif; ?>
    <form method="post" action="?page=profile">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <button class="btn primary" name="action" value="generate_recovery_code">Tạo / cấp lại mã khôi phục</button>
    </form>
</section>
