<?php
// List.php
require 'DB.php';

// 1. Dùng SELECT lấy danh sách
$danh_sach = [];
$sql = "SELECT * FROM san_pham ORDER BY id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $danh_sach[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Danh Sách Sản phẩm</title>
    <link rel="stylesheet" href="Style.php">
</head>
<body>
    <div class="container">
        <h2>Danh Sách Sản Phẩm</h2>
        <div class="menu">
            <a href="Home.php"> Trang Chủ</a>
            <a href="add.php"> Thêm Mới</a>
        </div>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Mã SP</th>
                <th>Tên SP</th>
                <th>Giá (VNĐ)</th>
            </tr>
            
            <?php if (empty($danh_sach)): ?>
                <tr><td colspan="4" style="text-align:center;">Danh sách rỗng! Chưa có sản phẩm nào.</td></tr>
            <?php else: ?>
                <!-- 2. Dùng foreach hiển thị và htmlspecialchars để escape -->
                <?php foreach ($danh_sach as $sp): ?>
                <tr>
                    <td><?= htmlspecialchars($sp['id'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($sp['ma_sp'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($sp['ten_sp'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars(number_format($sp['gia']), ENT_QUOTES, 'UTF-8') ?> VNĐ</td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>