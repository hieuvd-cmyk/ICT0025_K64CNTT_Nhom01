<?php
require_once 'Khoi_tao.php';
bat_buoc_dang_nhap();

$user = nguoi_dung_hien_tai();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!kiem_tra_csrf()) {
        $error = 'Phiên làm việc không hợp lệ. Vui lòng thử lại.';
    } else {
        $action = $_POST['action'] ?? '';
        $users = doc_tai_khoan();

        if ($action === 'logout') {
            $_SESSION = [];
            session_destroy();
            header('Location: Dang_nhap.php');
            exit;
        }

        foreach ($users as &$item) {
            if (($item['email'] ?? '') !== $_SESSION['user_email']) continue;

            if ($action === 'update_profile') {
                $ten_moi = trim($_POST['ho_ten'] ?? '');
                $sdt_moi = trim($_POST['so_dien_thoai'] ?? '');
                $gt_moi = $_POST['gioi_tinh'] ?? '';
                if ($ten_moi === '') $error = 'Họ tên không được để trống.';
                elseif ($sdt_moi !== '' && !preg_match('/^[0-9+\s.-]{8,15}$/', $sdt_moi)) $error = 'Số điện thoại không hợp lệ.';
                elseif (!in_array($gt_moi, ['Nam', 'Nữ', 'Khác'], true)) $error = 'Giới tính không hợp lệ.';
                else {
                    $item['ho_ten'] = $ten_moi;
                    $item['so_dien_thoai'] = $sdt_moi;
                    $item['gioi_tinh'] = $gt_moi;
                    $message = 'Cập nhật thông tin thành công.';
                }
            } elseif ($action === 'change_password') {
                $old = $_POST['mat_khau_cu'] ?? '';
                $new = $_POST['mat_khau_moi'] ?? '';
                $confirm = $_POST['xac_nhan_moi'] ?? '';
                if (!password_verify($old, $item['mat_khau'])) $error = 'Mật khẩu hiện tại không đúng.';
                elseif (strlen($new) < 8) $error = 'Mật khẩu mới phải có ít nhất 8 ký tự.';
                elseif ($new !== $confirm) $error = 'Mật khẩu mới xác nhận không khớp.';
                else {
                    $item['mat_khau'] = password_hash($new, PASSWORD_DEFAULT);
                    $message = 'Đổi mật khẩu thành công.';
                }
            }
            break;
        }
        unset($item);

        if (!$error && in_array($action, ['update_profile', 'change_password'], true)) {
            if (!luu_tai_khoan($users)) $error = 'Không thể lưu thay đổi. Hãy kiểm tra thư mục data.';
        }
        $user = nguoi_dung_hien_tai();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang cá nhân</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="home.php">FORM<span>.</span></a>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(tao_csrf()) ?>">
        <input type="hidden" name="action" value="logout">
        <button class="btn btn-small btn-outline" type="submit">Đăng xuất</button>
    </form>
</header>

<main class="dashboard">
    <section class="welcome">
        <p class="eyebrow">TRANG CÁ NHÂN</p>
        <h1>Xin chào, <?= e($user['ho_ten'] ?? '') ?>!</h1>
        <p>Quản lý thông tin tài khoản của bạn tại đây.</p>
    </section>

    <?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <div class="dashboard-grid">
        <section class="panel">
            <h2>Thông tin tài khoản</h2>
            <div class="info-row"><span>Email</span><strong><?= e($user['email'] ?? '') ?></strong></div>
            <div class="info-row"><span>Ngày tham gia</span><strong><?= e($user['ngay_tao'] ?? '') ?></strong></div>

            <h2 class="section-gap">Cập nhật thông tin</h2>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= e(tao_csrf()) ?>">
                <input type="hidden" name="action" value="update_profile">
                <label>Họ và tên</label>
                <input name="ho_ten" value="<?= e($user['ho_ten'] ?? '') ?>" required>
                <label>Số điện thoại</label>
                <input name="so_dien_thoai" value="<?= e($user['so_dien_thoai'] ?? '') ?>">
                <label>Giới tính</label>
                <select name="gioi_tinh" required>
                    <?php foreach (['Nam', 'Nữ', 'Khác'] as $gt): ?>
                        <option value="<?= e($gt) ?>" <?= ($user['gioi_tinh'] ?? '') === $gt ? 'selected' : '' ?>><?= e($gt) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn" type="submit">Lưu thay đổi</button>
            </form>
        </section>

        <section class="panel">
            <h2>Đổi mật khẩu</h2>
            <p class="sub-title">Nên sử dụng mật khẩu khó đoán và không dùng lại mật khẩu cũ.</p>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= e(tao_csrf()) ?>">
                <input type="hidden" name="action" value="change_password">
                <label>Mật khẩu hiện tại</label>
                <input type="password" name="mat_khau_cu" required>
                <label>Mật khẩu mới</label>
                <input type="password" name="mat_khau_moi" minlength="8" required>
                <label>Xác nhận mật khẩu mới</label>
                <input type="password" name="xac_nhan_moi" minlength="8" required>
                <button class="btn" type="submit">Đổi mật khẩu</button>
            </form>
        </section>
    </div>
</main>
</body>
</html>
