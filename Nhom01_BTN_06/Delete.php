
<?php
require_once "DB.php";

// 1. Chỉ cho phép POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Yêu cầu không hợp lệ!");
}

// 2. Kiểm tra ID
if (!isset($_POST['id']) || !ctype_digit($_POST['id'])) {
    die("ID không hợp lệ!");
}

$id = (int)$_POST['id'];

// 3. Kiểm tra người dùng tồn tại
$check = $conn->prepare(
    "SELECT nguoidung_id FROM nguoidung WHERE nguoidung_id = ?"
);

$check->bind_param("i", $id);
$check->execute();

$exists = $check->get_result()->num_rows > 0;
$check->close();

if (!$exists) {
    die("Người dùng không tồn tại hoặc đã bị xóa!");
}

// 4. Thực hiện DELETE
$sql = "DELETE FROM nguoidung
        WHERE nguoidung_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>
        alert('Xóa người dùng thành công!');
        window.location.href = 'List.php';
    </script>";
} else {
    echo "Không thể xóa người dùng. Có thể dữ liệu đang được liên kết với bảng khác.";
}

$stmt->close();
$conn->close();
?>
