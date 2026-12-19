<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="auth card">
    <h1>Đăng nhập</h1>
    <p class="muted">Tiếp tục quản lý công việc của bạn.</p>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Mật khẩu</label>
        <input type="password" name="password" required>
        <p class="auth-link"><a href="?page=forgot_password">Quên mật khẩu?</a></p>
        <button class="btn primary" name="action" value="login">Đăng nhập</button>
    </form>
    <p>Chưa có tài khoản? <a href="?page=register">Đăng ký</a></p>
</section>
