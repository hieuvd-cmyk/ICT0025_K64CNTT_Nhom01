<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="auth card">
    <h1>Xác minh OTP</h1>
    <p class="muted">Nhập mã 6 chữ số được gửi đến email của bạn, sau đó tạo mật khẩu mới. Mã có hiệu lực trong 10 phút. Nếu không thấy email, hãy kiểm tra mục <strong>Thư rác (Spam)</strong>.</p>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <label>Email</label>
        <input type="email" name="email" value="<?= $e($email ?? '') ?>" required maxlength="190" autocomplete="email">
        <label>Mã OTP</label>
        <input type="text" name="otp" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" required autocomplete="one-time-code">
        <label>Mật khẩu mới</label>
        <input type="password" name="password" minlength="8" maxlength="200" required autocomplete="new-password">
        <label>Nhập lại mật khẩu mới</label>
        <input type="password" name="confirm_password" minlength="8" maxlength="200" required autocomplete="new-password">
        <button class="btn primary" name="action" value="verify_reset_otp">Xác minh và đổi mật khẩu</button>
    </form>
    <p><a href="?page=forgot_password">Gửi mã OTP mới</a> · <a href="?page=login">Đăng nhập</a></p>
</section>
