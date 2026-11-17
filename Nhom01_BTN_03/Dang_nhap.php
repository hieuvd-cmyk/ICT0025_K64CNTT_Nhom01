<?php
require_once 'Khoi_tao.php';

if (nguoi_dung_hien_tai()) {
    header('Location: home.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $mat_khau = $_POST['mat_khau'] ?? '';

    if (!kiem_tra_csrf()) {
        $error = 'Phiên gửi biểu mẫu không hợp lệ. Vui lòng tải lại trang.';
    } else {
        foreach (doc_tai_khoan() as $user) {
            if (($user['email'] ?? '') === $email && password_verify($mat_khau, $user['mat_khau'] ?? '')) {
                session_regenerate_id(true);
                $_SESSION['user_email'] = $email;
                header('Location: home.php');
                exit;
            }
        }
        $error = 'Email hoặc mật khẩu không chính xác.';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
<main class="auth-card">
    <div class="brand">FORM<span>.</span></div>
    <h1>Chào mừng trở lại</h1>
    <p class="sub-title">Đăng nhập để tiếp tục</p>

    <?php if (isset($_GET['registered'])): ?>
        <div class="alert success">Đăng ký thành công! Bạn có thể đăng nhập.</div>
    <?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= e(tao_csrf()) ?>">
        <label>Email</label>
        <input type="email" name="email" value="<?= e($email) ?>" placeholder="name@example.com" required>

        <label>Mật khẩu</label>
        <input type="password" name="mat_khau" placeholder="Nhập mật khẩu" required>

        <button type="submit" class="btn">Đăng nhập</button>
    </form>
    <p class="switch">Chưa có tài khoản? <a href="Dang_ky.php">Đăng ký ngay</a></p>
</main>
</body>
</html>
