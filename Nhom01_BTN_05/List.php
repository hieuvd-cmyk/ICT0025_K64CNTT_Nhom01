<?php
require 'DB.php';

// 1. Truy vấn SELECT lấy dữ liệu
$danh_sach = [];
$sql = "SELECT * FROM cong_viec ORDER BY ngay_han ASC"; // Sắp xếp theo ngày đến hạn tăng dần
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $danh_sach[] = $row;
    }
}
$conn->close();

// Hàm tạo màu sắc cho trạng thái
function getBadgeClass($status) {
    if ($status == 'Hoàn thành') return 'bg-hoanthanh';
    if ($status == 'Đang làm') return 'bg-danglam';
    return 'bg-chualam';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Danh Sách Công Việc</title>
    <link rel="stylesheet" href="Style.php">
</head>
<body>
    <div class="container">
        <h2>Danh Sách Việc Cần Làm</h2>
        <div class="menu">
            <a href="Home.php"> Trang Chủ</a>
            <a href="add.php"> Thêm Mới</a>
        </div>
        
        <table>
            <tr>
                <th>STT</th>
                <th>Tên Công Việc</th>
                <th>Hạn Chót</th>
                <th>Trạng Thái</th>
            </tr>
            
            <?php if (empty($danh_sach)): ?>
                <tr><td colspan="4" style="text-align:center;">Tuyệt vời! Bạn không có công việc nào tồn đọng.</td></tr>
            <?php else: ?>
                <!-- 2. Vòng lặp foreach và htmlspecialchars để chống XSS -->
                <?php $stt = 1; foreach ($danh_sach as $cv): ?>
                <tr>
                    <td><?= $stt++ ?></td>
                    <td><?= htmlspecialchars($cv['ten_cv'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= date('d/m/Y', strtotime($cv['ngay_han'])) ?></td>
                    <td>
                        <span class="badge <?= getBadgeClass($cv['trang_thai']) ?>">
                            <?= htmlspecialchars($cv['trang_thai'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>