<?php
require_once 'khoi_tao.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $matkhau = $_POST['matkhau'];

    if (empty($email) || empty($matkhau)) {
        $error = 'Vui lòng nhập đầy đủ email và mật khẩu!';
    } else {
        $logged_in = null;
        foreach ($_SESSION['all_users'] as $u) {
            if ($u['email'] === $email && password_verify($matkhau, $u['matkhau'])) {
                $logged_in = $u;
                break;
            }
        }

        if ($logged_in) {
            $_SESSION['user'] = $logged_in;
            header('Location: index.php');
            exit();
        } else {
            $error = 'Email hoặc mật khẩu không chính xác!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Đăng Nhập Hệ Thống</h2>
        <?php if (!empty($error)) echo "<div class='alert alert-error'>$error</div>"; ?>
        
        <form action="" method="POST">
            <div class="form-group">
                <label>Địa chỉ Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="matkhau" required>
            </div>
            <button type="submit" class="btn">Đăng Nhập</button>
        </form>
        <div class="switch-link">
            Chưa có tài khoản? <a href="dang_ky.php">Đăng ký ngay</a>
        </div>
    </div>
</body>
</html>