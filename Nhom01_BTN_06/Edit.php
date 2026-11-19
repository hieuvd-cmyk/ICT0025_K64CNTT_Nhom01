
<?php
require_once "DB.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID không hợp lệ!");
}

$id = (int)$_GET['id'];

$sql = "SELECT nguoidung_id, hoten, email
        FROM nguoidung
        WHERE nguoidung_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

if (!$user) {
    die("Không tìm thấy người dùng!");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa người dùng</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>

<div class="container">
    <h2>SỬA THÔNG TIN NGƯỜI DÙNG</h2>

    <form action="update.php" method="POST">

        <input type="hidden"
               name="id"
               value="<?= (int)$user['nguoidung_id'] ?>">

        <label>Họ tên:</label>
        <input type="text"
               name="hoten"
               value="<?= htmlspecialchars($user['hoten']) ?>"
               required
               maxlength="100">

        <label>Email:</label>
        <input type="email"
               name="email"
               value="<?= htmlspecialchars($user['email']) ?>"
               required
               maxlength="150">

        <button type="submit" class="btn-edit">
            Cập nhật
        </button>

        <a href="List.php" class="btn-back">Quay lại</a>

    </form>
</div>

</body>
</html>
