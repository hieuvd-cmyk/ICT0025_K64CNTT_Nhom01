<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: dang_nhap.php');
    exit();
}

$file_json = 'users.json';
$action = $_GET['action'] ?? 'home';
$success = ''; $error = '';

$users = json_decode(file_get_contents($file_json), true) ?? [];

// Xử lý cập nhật thông tin cá nhân
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'profile') {
    $hovaten = trim($_POST['hovaten']);
    $sodienthoai = trim($_POST['sodienthoai']);
    $matkhau_moi = $_POST['matkhau_moi'];

    foreach ($users as &$u) {
        if ($u['id'] == $_SESSION['user']['id']) {
            $u['hovaten'] = $hovaten;
            $u['sodienthoai'] = $sodienthoai;
            if (!empty($matkhau_moi)) {
                $u['matkhau'] = password_hash($matkhau_moi, PASSWORD_DEFAULT);
            }
            $_SESSION['user'] = $u; // Cập nhật lại session
        }
    }
    file_put_contents($file_json, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $success = 'Cập nhật thông tin thành công!';
}

// Xử lý xóa user dành cho Admin
if ($action == 'delete' && $_SESSION['user']['vai_tro'] == 'admin') {
    $del_id = $_GET['id'] ?? 0;
    $users = array_values(array_filter($users, function($u) use ($del_id) {
        return $u['id'] != $del_id || $u['id'] == $_SESSION['user']['id'];
    }));
    file_put_contents($file_json, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header('Location: index.php?action=admin');
    exit();
}

// Đăng xuất
if ($action == 'logout') {
    session_destroy();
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
        <p style="margin-bottom: 20px; color: #666;">Bạn đã đăng nhập thành công vào hệ thống.</p>
        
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
            <?php foreach ($users as $u): ?>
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