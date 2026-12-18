<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="auth card">
    <?php if (!empty($newRecoveryCode)): ?>
        <div class="notice" style="padding:14px;margin-bottom:16px;border:1px solid #d6a84b;border-radius:8px;">
            <strong>Mã khôi phục của bạn — hãy lưu lại ngay</strong>
            <p style="font-size:20px;letter-spacing:2px;overflow-wrap:anywhere;"><?= $e($newRecoveryCode) ?></p>
            <p class="muted">Mã chỉ hiển thị một lần. Hãy lưu ở nơi an toàn. Nếu mất mã, bạn có thể tạo mã mới trong Hồ sơ cá nhân khi còn đăng nhập.</p>
        </div>
    <?php endif; ?>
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
