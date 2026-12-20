<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="auth card">
    <h1>Quên mật khẩu</h1>
    <p class="muted">Nhập email đã đăng ký. Chúng tôi sẽ gửi mã OTP gồm 6 chữ số (hiệu lực 10 phút) để bạn đặt lại mật khẩu.</p>
    <p class="muted"><strong>Lưu ý:</strong> nếu chưa thấy email sau 1–2 phút, hãy kiểm tra mục <strong>Thư rác (Spam)</strong> và bấm "Không phải thư rác".</p>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <label>Email tài khoản</label>
        <input type="email" name="email" required maxlength="190" autocomplete="email">
        <button class="btn primary" name="action" value="forgot_password">Gửi mã OTP</button>
    </form>
    <p><a href="?page=verify_reset_otp">Tôi đã có mã OTP</a> · <a href="?page=login">Quay lại đăng nhập</a></p>
</section>
