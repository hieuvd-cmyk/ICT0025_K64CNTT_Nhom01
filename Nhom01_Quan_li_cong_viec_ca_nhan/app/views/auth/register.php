<?php

if ($page === 'register') {
    layout_start('Đăng ký', $flash); ?>
    <section class="auth card">
        <h1>Tạo tài khoản</h1>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <label>Họ và tên</label><input name="full_name" required maxlength="120">
            <label>Email</label><input type="email" name="email" required>
            <label>Mật khẩu (ít nhất 8 ký tự)</label><input type="password" name="password" minlength="8" required>
            <button class="btn primary" name="action" value="register">Đăng ký</button>
        </form>
        <p><a href="?page=login">Quay lại đăng nhập</a></p>
    </section>
    <?php layout_end(); exit;
}

