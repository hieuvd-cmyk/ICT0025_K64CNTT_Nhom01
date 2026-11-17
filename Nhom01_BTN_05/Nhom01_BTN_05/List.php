<?php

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

</body>
</html>