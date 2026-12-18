<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="auth card">
    <h1>Khôi phục mật khẩu</h1>
    <p class="muted">Nhập email đăng ký, mã khôi phục đã lưu và mật khẩu mới. Mã khôi phục chỉ sử dụng được một lần.</p>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <label>Email tài khoản</label>
        <input type="email" name="email" required maxlength="190" autocomplete="email">
        <label>Mã khôi phục (24 ký tự)</label>
        <input type="text" name="recovery_code" required minlength="24" maxlength="24" pattern="[A-Fa-f0-9]{24}" autocomplete="off">
        <label>Mật khẩu mới (ít nhất 12 ký tự)</label>
        <input type="password" name="password" minlength="12" maxlength="200" required autocomplete="new-password">
        <label>Nhập lại mật khẩu mới</label>
        <input type="password" name="confirm_password" minlength="12" maxlength="200" required autocomplete="new-password">
        <button class="btn primary" name="action" value="forgot_password">Đặt lại mật khẩu</button>
    </form>
    <p><a href="?page=login">Quay lại đăng nhập</a></p>
</section>
