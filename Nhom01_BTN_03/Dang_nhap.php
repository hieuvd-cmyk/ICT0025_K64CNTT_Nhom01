<?php
<<<<<<< HEAD
// Khởi tạo session và danh sách tài khoản dùng chung với các tệp khác.
require_once __DIR__ . '/Khoi_tao.php';
=======
require_once 'Khoi_tao.php';

if (nguoi_dung_hien_tai()) {
    header('Location: home.php');
    exit;
}
>>>>>>> 3294710bec07b68bfe30e9ca8a3da03e5a303b75

$error = '';
$email = '';

<<<<<<< HEAD
// Nếu người dùng đã đăng nhập thì chuyển thẳng đến trang chủ.
if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
    header('Location: home.php');
    exit;
}

// Chỉ xử lý khi biểu mẫu được gửi bằng phương thức POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = $_POST['email'] ?? '';
    $passwordInput = $_POST['matkhau'] ?? '';

    // Kiểm tra dữ liệu đầu vào để tránh lỗi khi nhận dữ liệu không phải chuỗi.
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

            // Tìm tài khoản theo email và xác minh mật khẩu đã được băm.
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
                // Tạo ID session mới sau khi xác thực thành công.
                session_regenerate_id(true);

                // Chỉ lưu các thông tin cần dùng ở trang chủ, không lưu hash mật khẩu.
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

            // Dùng thông báo chung, không tiết lộ email có tồn tại hay không.
            $error = 'Email hoặc mật khẩu không chính xác!';
        }
=======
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
>>>>>>> 3294710bec07b68bfe30e9ca8a3da03e5a303b75
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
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
=======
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
>>>>>>> 3294710bec07b68bfe30e9ca8a3da03e5a303b75
</body>
</html>
