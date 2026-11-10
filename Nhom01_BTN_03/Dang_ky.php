<?php
require_once 'khoi_tao.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hovaten = trim($_POST['hovaten']);
    $email = trim($_POST['email']);
    $matkhau = $_POST['matkhau'];
    $nhap_lai = $_POST['nhap_lai_matkhau'];

    if (empty($hovaten) || empty($email) || empty($matkhau)) {
        $error = 'Vui lòng điền đầy đủ thông tin!';
    } elseif ($matkhau !== $nhap_lai) {
        $error = 'Mật khẩu nhập lại không khớp!';
    } else {
        $exists = false;
        foreach ($_SESSION['all_users'] as $u) {
            if ($u['email'] === $email) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $error = 'Email này đã được đăng ký từ trước!';
        } else {
            $new_user = [
                'id' => time(),
                'hovaten' => $hovaten,
                'email' => $email,
                'matkhau' => password_hash($matkhau, PASSWORD_DEFAULT),
                'sodienthoai' => '',
                'vai_tro' => 'user'
            ];
            // Thêm trực tiếp vào mảng trong Session
            $_SESSION['all_users'][] = $new_user;
            $success = 'Đăng ký thành công! <a href="dang_nhap.php">Đăng nhập ngay</a>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Ký Tài Khoản</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Đăng Ký Thành Viên</h2>
        <?php if (!empty($error)) echo "<div class='alert alert-error'>$error</div>"; ?>
        <?php if (!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
        
        <form action="" method="POST">
            <div class="form-group">
                <label>Họ và Tên</label>
                <input type="text" name="hovaten" required>
            </div>
            <div class="form-group">
                <label>Địa chỉ Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="matkhau" required>
            </div>
            <div class="form-group">
                <label>Nhập lại mật khẩu</label>
                <input type="password" name="nhap_lai_matkhau" required>
            </div>
            <button type="submit" class="btn">Đăng Ký</button>
        </form>
        <div class="switch-link">
            Đã có tài khoản? <a href="dang_nhap.php">Đăng nhập ngay</a>
        </div>
    </div>
</body>
</html>