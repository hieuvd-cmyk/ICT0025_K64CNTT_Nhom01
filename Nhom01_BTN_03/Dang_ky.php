<?php
require_once 'Khoi_tao.php';

if (nguoi_dung_hien_tai()) {
    header('Location: home.php');
    exit;
}

$errors = [];
$ho_ten = $email = $so_dien_thoai = $gioi_tinh = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ho_ten = trim($_POST['ho_ten'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $so_dien_thoai = trim($_POST['so_dien_thoai'] ?? '');
    $gioi_tinh = $_POST['gioi_tinh'] ?? '';
    $mat_khau = $_POST['mat_khau'] ?? '';
    $xac_nhan = $_POST['xac_nhan_mat_khau'] ?? '';

    if (!kiem_tra_csrf()) $errors[] = 'Phiên gửi biểu mẫu không hợp lệ. Vui lòng thử lại.';
    if ($ho_ten === '') $errors[] = 'Vui lòng nhập họ và tên.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
    if ($so_dien_thoai !== '' && !preg_match('/^[0-9+\s.-]{8,15}$/', $so_dien_thoai)) {
        $errors[] = 'Số điện thoại không hợp lệ.';
    }
    if (!in_array($gioi_tinh, ['Nam', 'Nữ', 'Khác'], true)) $errors[] = 'Vui lòng chọn giới tính.';
    if (strlen($mat_khau) < 8) $errors[] = 'Mật khẩu phải có ít nhất 8 ký tự.';
    if ($mat_khau !== $xac_nhan) $errors[] = 'Mật khẩu xác nhận không khớp.';

    $users = doc_tai_khoan();
    foreach ($users as $user) {
        if (($user['email'] ?? '') === $email) {
            $errors[] = 'Email này đã được đăng ký.';
            break;
        }
    }

    if (!$errors) {
        $users[] = [
            'id' => bin2hex(random_bytes(8)),
            'ho_ten' => $ho_ten,
            'email' => $email,
            'so_dien_thoai' => $so_dien_thoai,
            'gioi_tinh' => $gioi_tinh,
            'mat_khau' => password_hash($mat_khau, PASSWORD_DEFAULT),
            'ngay_tao' => date('d/m/Y H:i')
        ];

        if (luu_tai_khoan($users)) {
            header('Location: Dang_nhap.php?registered=1');
            exit;
        } else {
            $errors[] = 'Không thể lưu dữ liệu. Hãy kiểm tra quyền ghi của thư mục data.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
<main class="auth-card">
    <div class="brand">FORM<span>.</span></div>
    <h1>Tạo tài khoản</h1>
    <p class="sub-title">Điền thông tin để tham gia hệ thống</p>

    <?php if ($errors): ?>
        <div class="alert error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= e(tao_csrf()) ?>">
        <label>Họ và tên</label>
        <input type="text" name="ho_ten" value="<?= e($ho_ten) ?>" placeholder="Nguyễn Văn A" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= e($email) ?>" placeholder="name@example.com" required>

        <label>Số điện thoại</label>
        <input type="tel" name="so_dien_thoai" value="<?= e($so_dien_thoai) ?>" placeholder="Không bắt buộc">

        <label>Giới tính</label>
        <select name="gioi_tinh" required>
            <option value="">-- Chọn giới tính --</option>
            <?php foreach (['Nam', 'Nữ', 'Khác'] as $gt): ?>
                <option value="<?= e($gt) ?>" <?= $gioi_tinh === $gt ? 'selected' : '' ?>><?= e($gt) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Mật khẩu</label>
        <input type="password" name="mat_khau" placeholder="Ít nhất 8 ký tự" required>

        <label>Xác nhận mật khẩu</label>
        <input type="password" name="xac_nhan_mat_khau" placeholder="Nhập lại mật khẩu" required>

        <button type="submit" class="btn">Đăng ký</button>
    </form>
    <p class="switch">Đã có tài khoản? <a href="Dang_nhap.php">Đăng nhập</a></p>
</main>
</body>
</html>
