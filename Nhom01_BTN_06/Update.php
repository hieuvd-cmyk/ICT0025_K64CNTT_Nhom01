
<?php
require_once "DB.php";

// 1. Chỉ nhận dữ liệu POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Phương thức không hợp lệ!");
}

// 2. Kiểm tra ID
if (!isset($_POST['id']) || !ctype_digit($_POST['id'])) {
    die("ID không hợp lệ!");
}

$id = (int)$_POST['id'];

// 3. Nhận dữ liệu
$hoten = trim($_POST['hoten'] ?? "");
$email = trim($_POST['email'] ?? "");

// 4. Kiểm tra dữ liệu đầu vào
if ($hoten === "" || $email === "") {
    die("Họ tên và email không được để trống!");
}

if (mb_strlen($hoten) > 100) {
    die("Họ tên không được vượt quá 100 ký tự!");
}

if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Email không hợp lệ!");
}

// 5. Kiểm tra người dùng tồn tại
$check = $conn->prepare(
    "SELECT nguoidung_id FROM nguoidung WHERE nguoidung_id = ?"
);

$check->bind_param("i", $id);
$check->execute();

$exists = $check->get_result()->num_rows > 0;
$check->close();

if (!$exists) {
    die("Người dùng không tồn tại!");
}

// 6. Thực hiện UPDATE bằng Prepared Statement
$sql = "UPDATE nguoidung
        SET hoten = ?, email = ?
        WHERE nguoidung_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $hoten, $email, $id);

if ($stmt->execute()) {
    echo "<script>
        alert('Cập nhật thông tin thành công!');
        window.location.href = 'List.php';
    </script>";
} else {
    if ($stmt->errno == 1062) {
        echo "Email này đã được sử dụng!";
    } else {
        echo "Lỗi cập nhật: " . htmlspecialchars($stmt->error);
    }
}

$stmt->close();
$conn->close();
?>
