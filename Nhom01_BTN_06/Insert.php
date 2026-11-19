<?php
require_once "DB.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Yêu cầu không hợp lệ!");
}

$hoten = trim($_POST['hoten'] ?? '');
$email = trim($_POST['email'] ?? '');
$matkhau = $_POST['matkhau'] ?? '';

if ($hoten === '' || $email === '' || $matkhau === '') {
    die("Vui lòng nhập đầy đủ thông tin!");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Email không hợp lệ!");
}

$matkhau = password_hash($matkhau, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO nguoidung (hoten, email, matkhau)
     VALUES (?, ?, ?)"
);

$stmt->bind_param("sss", $hoten, $email, $matkhau);

try {
    $stmt->execute();

    echo "<script>
        alert('Thêm người dùng thành công!');
        window.location.href='List.php';
    </script>";

} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        die("Email đã tồn tại!");
    }

    die("Không thể thêm người dùng!");
}
?>