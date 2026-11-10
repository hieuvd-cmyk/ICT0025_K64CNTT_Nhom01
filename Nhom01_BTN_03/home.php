<?php
require_once 'khoi_tao.php';
if (!isset($_SESSION['user'])) {
    header('Location: dang_nhap.php');
    exit();
}

$action = $_GET['action'] ?? 'home';
$success = '';

// Xử lý cập nhật thông tin cá nhân
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'profile') {
    $hovaten = trim($_POST['hovaten']);
    $sodienthoai = trim($_POST['sodienthoai']);
    $matkhau_moi = $_POST['matkhau_moi'];

    foreach ($_SESSION['all_users'] as &$u) {
        if ($u['id'] == $_SESSION['user']['id']) {
            $u['hovaten'] = $hovaten;
            $u['sodienthoai'] = $sodienthoai;
            if (!empty($matkhau_moi)) {
                $u['matkhau'] = password_hash($matkhau_moi, PASSWORD_DEFAULT);
            }
            $_SESSION['user'] = $u;
        }
    }
    $success = 'Cập nhật thông tin thành công!';
}

// Xử lý xóa user dành cho Admin
if ($action == 'delete' && $_SESSION['user']['vai_tro'] == 'admin') {
    $del_id = $_GET['id'] ?? 0;
    $_SESSION['all_users'] = array_values(array_filter($_SESSION['all_users'], function($u) use ($del_id) {
        return $u['id'] != $del_id || $u['id'] == $_SESSION['user']['id'];
    }));
    header('Location: index.php?action=admin');
    exit();
}

// Đăng xuất
if ($action == 'logout') {
    unset($_SESSION['user']);
    header('Location: dang_nhap.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ thống quản lý</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if ($action == 'home'): ?>
    <div class="container" style="text-align: center;">
        <h2>Xin chào, <?php echo htmlspecialchars($_SESSION['user']['hovaten']); ?>! 👋</h2>
        <p style="margin-bottom: 20px; color: #666;">Đăng nhập thành công (Không cần CSDL/File JSON).</p>
        
        <div style="display: flex; flex-direction: column; gap: 10px;">
            <a href="index.php?action=profile" class="btn">Cập nhật tài khoản</a>
            <?php if ($_SESSION['user']['vai_tro'] == 'admin'): ?>
                <a href="index.php?action=admin" class="btn" style="background: #3182ce;">Trang Quản Trị (Admin)</a>
            <?php endif; ?>
            <a href="index.php?action=logout" class="btn" style="background: #e53e3e;">Đăng xuất</a>
        </div>
    </div>

<?php elseif ($action == 'profile'): ?>
    <div class="container">
        <h2>Hồ Sơ Cá Nhân</h2>
        <?php if($success) echo "<div class='alert alert-success'>$success</div>"; ?>
        
        <form action="" method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" value="<?php echo htmlspecialchars($_SESSION['user']['email']); ?>" disabled style="background: #edf2f7;">
            </div>
            <div class="form-group">
                <label>Họ và Tên</label>
                <input type="text" name="hovaten" value="<?php echo htmlspecialchars($_SESSION['user']['hovaten']); ?>" required>
            </div>
            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="sodienthoai" value="<?php echo htmlspecialchars($_SESSION['user']['sodienthoai'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Mật khẩu mới (Bỏ trống nếu không đổi)</label>
                <input type="password" name="matkhau_moi" placeholder="Nhập mật khẩu mới...">
            </div>
            <button type="submit" class="btn">Lưu Thay Đổi</button>
        </form>
        <div class="switch-link">
            <a href="index.php">← Quay lại trang chủ</a>
        </div>
    </div>

<?php elseif ($action == 'admin' && $_SESSION['user']['vai_tro'] == 'admin'): ?>
    <div class="container container-wide">
        <h2>Quản Trị Thành Viên</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Họ Tên</th>
                <th>Email</th>
                <th>Số Điện Thoại</th>
                <th>Vai Trò</th>
                <th>Hành Động</th>
            </tr>
            <?php foreach ($_SESSION['all_users'] as $u): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['hovaten']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><?php echo htmlspecialchars($u['sodienthoai'] ?? 'Chưa cập nhật'); ?></td>
                <td>
                    <span class="<?php echo ($u['vai_tro'] == 'admin') ? 'badge-admin' : 'badge-user'; ?>">
                        <?php echo strtoupper($u['vai_tro']); ?>
                    </span>
                </td>
                <td>
                    <?php if ($u['id'] != $_SESSION['user']['id']): ?>
                        <a href="index.php?action=delete&id=<?php echo $u['id']; ?>" onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?')" style="color: #e53e3e; font-weight: bold; text-decoration: none;">Xóa</a>
                    <?php else: ?>
                        <span style="color: gray;">Tài khoản hiện tại</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <div class="switch-link">
            <a href="index.php">← Quay lại trang chủ</a>
        </div>
    </div>
<?php endif; ?>

</body>
</html>