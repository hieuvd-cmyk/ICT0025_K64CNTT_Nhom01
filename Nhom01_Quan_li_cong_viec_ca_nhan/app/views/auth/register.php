<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="auth card">
    <h1>Tạo tài khoản</h1>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <label>Họ và tên</label>
        <input name="full_name" required maxlength="120">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Mật khẩu (ít nhất 12 ký tự)</label>
        <input type="password" name="password" minlength="12" maxlength="200" required>
        <button class="btn primary" name="action" value="register">Đăng ký</button>
    </form>
    <p><a href="?page=login">Quay lại đăng nhập</a></p>
</section>
