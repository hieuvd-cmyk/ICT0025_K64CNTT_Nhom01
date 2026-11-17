<?php
<<<<<<< HEAD

require_once __DIR__ . "/DB.php";

// SELECT lấy dữ liệu
$sql = "SELECT
            congviec_id,
            nguoidung_id,
            duan_id,
            tieude,
            mota,
            mucuutien,
            trangthai,
            ngaybatdau,
            hanhoanthanh
        FROM congviec
        ORDER BY congviec_id DESC";

// Thực thi truy vấn
$result = $conn->query($sql);

// Tạo danh sách
$danhsach = [];

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $danhsach[] = $row;

    }

}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Danh sách công việc</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>DANH SÁCH CÔNG VIỆC</h1>

    <div class="menu">
        <a href="add.php" class="btn">
            + Thêm công việc
        </a>

        <a href="Home.php" class="btn btn-secondary">
            Trang chủ
        </a>
    </div>

    <?php if (empty($danhsach)) { ?>

        <div class="empty">
            <h3>Chưa có công việc nào!</h3>
            <p>Hãy thêm công việc mới để hiển thị danh sách.</p>
        </div>

    <?php } else { ?>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Người dùng</th>
                        <th>Dự án</th>
                        <th>Tiêu đề</th>
                        <th>Mô tả</th>
                        <th>Ưu tiên</th>
                        <th>Trạng thái</th>
                        <th>Ngày bắt đầu</th>
                        <th>Hạn hoàn thành</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($danhsach as $cv) { ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars((string)$cv["congviec_id"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars((string)$cv["nguoidung_id"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars((string)($cv["duan_id"] ?? "")); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($cv["tieude"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($cv["mota"] ?? ""); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($cv["mucuutien"] ?? "Trung bình"); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($cv["trangthai"] ?? "Chưa làm"); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($cv["ngaybatdau"] ?? "Chưa có"); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($cv["hanhoanthanh"] ?? "Chưa có"); ?>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    <?php } ?>

</div>

=======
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
>>>>>>> 12a2cc2bff33d6a54dfa2f72f19c8257d7fb14ff
</body>
</html>