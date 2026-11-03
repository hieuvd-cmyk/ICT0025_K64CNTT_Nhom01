<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>02_bien.php</title>
</head>
<body>
   <?php
$ten_san_pham = "Bàn phím cơ";
$so_luong = 2;
$don_gia = 500000;

echo "Số lượng ban đầu: " . $so_luong . "<br>";
echo "Đơn giá: " . $don_gia . " VNĐ<br>";

$thong_bao = "Sản phẩm $ten_san_pham có số lượng là $so_luong";
echo $thong_bao . "<br>";

$so_luong = 5;
echo "<br>Số lượng cập nhật: " . $so_luong;
?>
?>
</body>
</html>