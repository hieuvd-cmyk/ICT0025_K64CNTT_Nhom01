<?php
require_once 'khoi_tao.php';
$error = '';
$thanh_cong = false;
$email_nhap = '';
$matkhau_nhap = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email_nhap = trim($_POST['email']);
    $matkhau_nhap = $_POST['matkhau'];

    if (empty($email_nhap) || empty($matkhau_nhap)) {
        $error = 'Vui lòng nhập đầy đủ thông tin!';
    } else {
        $logged_in = null;
        foreach ($_SESSION['all_users'] as $u) {
            if ($u['email'] === $email_nhap && password_verify($matkhau_nhap, $u['matkhau'])) {
                $logged_in = $u;
                break;
            }
        }

        if ($logged_in) {
            if (isset($logged_in['trang_thai']) && $logged_in['trang_thai'] == 'khoa') {
                $error = 'Tài khoản của bạn đã bị khóa!';
            } else {
                $_SESSION['user'] = $logged_in;
                $thanh_cong = true; // Kích hoạt hiển thị giao diện thành công như ảnh
            }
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
    <style>
        /* CSS bổ sung riêng cho bảng thông tin đăng nhập thành công giống hình */
        .info-table {
            width: 100%;
            margin: 15px 0 20px 0;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 10px 0;
            border-bottom: 1px solid #edf2f7;
            font-size: 14px;
        }
        .info-table td:first-child {
            font-weight: 600;
            color: #4a5568;
            width: 35%;
        }
        .info-table td:last-child {
            color: #2d3748;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (!$thanh_cong): ?>
            <!-- FORM ĐĂNG NHẬP BAN ĐẦU -->
            <h2>Đăng Nhập</h2>
            <?php if (!empty($error)) echo "<div class='alert alert-error'>$error</div>"; ?>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label>Địa chỉ Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($email_nhap); ?>" required>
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

        <?php else: ?>
            <!-- GIAO DIỆN HIỂN THỊ SAU KHI ĐĂNG NHẬP THÀNH CÔNG (GIỐNG ẢNH) -->
            <h2 style="margin-bottom: 5px;">Đăng nhập thành công</h2>
            <p style="text-align: center; color: #718096; font-size: 14px; margin-bottom: 15px;">Bạn đã nhập các thông tin sau:</p>
            
            <table class="info-table">
                <tr>
                    <td>Email</td>
                    <td><?php echo htmlspecialchars($email_nhap); ?></td>
                </tr>
                <tr>
                    <td>Mật khẩu</td>
                    <td><?php echo mb_strlen($matkhau_nhap) . ' ký tự'; ?></td>
                </tr>
            </table>

            <a href="dang_nhap.php" class="btn" style="margin-bottom: 15px;">Quay lại</a>
            
            <div class="switch-link" style="margin-top: 0;">
                <a href="index.php">← Trang chủ</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>