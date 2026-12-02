<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Tự tìm tên cột khóa chính
$sample = $pdo->query("SELECT * FROM nguoidung LIMIT 1")->fetch();
$pk = array_key_first($sample);

$stmt = $pdo->prepare("SELECT * FROM nguoidung WHERE `{$pk}` = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoten = trim($_POST['hoten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $matkhau = trim($_POST['matkhau'] ?? '');

    if (empty($hoten) || empty($email)) {
        $error = 'Vui lòng nhập Họ tên và Email!';
    } else {
        if (!empty($matkhau)) {
            $hashedPassword = password_hash($matkhau, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE nguoidung SET hoten = ?, email = ?, matkhau = ? WHERE `{$pk}` = ?");
            $stmt->execute([$hoten, $email, $hashedPassword, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE nguoidung SET hoten = ?, email = ? WHERE `{$pk}` = ?");
            $stmt->execute([$hoten, $email, $id]);
        }
        header('Location: index.php');
        exit;
    }
}
?>
<?php
$pageTitle = 'Chỉnh sửa người dùng';
include __DIR__ . '/partials/header.php';
?>

<div class="container my-5" style="max-width: 600px;">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h3 class="fw-bold mb-4">Chỉnh Sửa Người Dùng</h3>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Họ và tên</label>
                    <input type="text" name="hoten" class="form-control" value="<?= htmlspecialchars($user['hoten'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Địa chỉ Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Mật khẩu mới (Để trống nếu không đổi)</label>
                    <input type="password" name="matkhau" class="form-control" placeholder="••••••••">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light">Hủy bỏ</a>
                    <button type="submit" class="btn btn-primary-custom">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
