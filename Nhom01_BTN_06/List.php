<?php
require_once "DB.php";

$sql = "SELECT nguoidung_id, hoten, email, ngaytao
        FROM nguoidung
        ORDER BY nguoidung_id ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách người dùng</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>

<div class="container">
    <h2>QUẢN LÝ NGƯỜI DÙNG</h2>
    <div style="text-align: right; margin-bottom: 20px;">
        <a href="add.php" class="btn-add">
            + Thêm người dùng
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Ngày tạo</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php $stt = 1; ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?= $stt++ ?>
                    </td>

                    <td>
                        <?= (int)$row['nguoidung_id'] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['hoten']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['email']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['ngaytao']) ?>
                    </td>

                    <td>
                        <a class="btn-edit"
                           href="Edit.php?id=<?= (int)$row['nguoidung_id'] ?>">
                            Sửa
                        </a>

                        <form action="Delete.php"
                              method="POST"
                              class="delete-form"
                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa người dùng này không?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?= (int)$row['nguoidung_id'] ?>">

                            <button type="submit" class="btn-delete">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">Chưa có người dùng nào.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>