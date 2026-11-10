<?php
require_once __DIR__ . '/Khoi_tao.php';

$error = '';
$email = '';

if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
    header('Location: home.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = $_POST['email'] ?? '';
    $passwordInput = $_POST['matkhau'] ?? '';

    if (!is_string($emailInput) || !is_string($passwordInput)) {
        $error = 'Dữ liệu gửi lên không hợp lệ!';
    } else {
        $email = trim($emailInput);
        $matkhau = $passwordInput;

        if ($email === '' || $matkhau === '') {
            $error = 'Vui lòng nhập đầy đủ email và mật khẩu!';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Địa chỉ email không hợp lệ!';
        } else {
            $loggedInUser = null;
            $allUsers = $_SESSION['all_users'] ?? [];

            if (is_array($allUsers)) {
                foreach ($allUsers as $user) {
                    if (
                        is_array($user)
                        && isset($user['email'], $user['matkhau'])
                        && is_string($user['email'])
                        && is_string($user['matkhau'])
                        && $user['email'] === $email
                        && password_verify($matkhau, $user['matkhau'])
                    ) {
                        $loggedInUser = $user;
                        break;
                    }
                }
            }

            if ($loggedInUser !== null) {
                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id' => $loggedInUser['id'] ?? null,
                    'hovaten' => $loggedInUser['hovaten'] ?? '',
                    'email' => $loggedInUser['email'],
                    'sodienthoai' => $loggedInUser['sodienthoai'] ?? '',
                    'vai_tro' => $loggedInUser['vai_tro'] ?? 'user'
                ];

                header('Location: home.php');
                exit;
            }

            $error = 'Email hoặc mật khẩu không chính xác!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <div class="container">
        <h2>Đăng Nhập Hệ Thống</h2>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form action="Dang_nhap.php" method="POST">
            <div class="form-group">
                <label for="email">Địa chỉ Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="matkhau">Mật khẩu</label>
                <input
                    type="password"
                    id="matkhau"
                    name="matkhau"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn">Đăng Nhập</button>
        </form>

        <div class="switch-link">
            Chưa có tài khoản?
            <a href="Dang_ky.php">Đăng ký ngay</a>
        </div>
    </div>
</body>
</html>
