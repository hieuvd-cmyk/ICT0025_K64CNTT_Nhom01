<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoten = trim($_POST['hoten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $matkhau = trim($_POST['matkhau'] ?? '');

    if (empty($hoten) || empty($email) || empty($matkhau)) {
        $error = 'Vui lòng điền đầy đủ Họ tên, Email và Mật khẩu!';
    } else {
        $hashedPassword = password_hash($matkhau, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO nguoidung (hoten, email, matkhau, ngaytao) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$hoten, $email, $hashedPassword]);
        header('Location: index.php');
        exit;
    }
}
?>
<?php
$pageTitle = 'Thêm người dùng';
include __DIR__ . '/partials/header.php';
?>

<div class="container my-5" style="max-width: 600px;">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h3 class="fw-bold mb-4">Thêm Người Dùng Mới</h3>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Họ và tên</label>
                    <input type="text" name="hoten" class="form-control" placeholder="Nhập họ tên...."  required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Địa chỉ Email</label>
                    <input type="email" name="email" class="form-control" placeholder="nhapemail...." autocomplete="new-password" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Mật khẩu</label>
                    <input type="password" name="matkhau" class="form-control" placeholder="Nhập mật khẩu...." autocomplete="new-password" required>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light">Hủy bỏ</a>
                    <button type="submit" class="btn btn-primary-custom">Lưu thông tin</button>
                </div>
            </form>
        </div>
    </div>

<?php include __DIR__ . '/partials/footer.php'; ?>
