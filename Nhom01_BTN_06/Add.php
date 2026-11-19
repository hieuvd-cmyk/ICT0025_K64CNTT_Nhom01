<?php
require_once "DB.php";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm người dùng</title>
    <link rel="stylesheet" href="Style.php">
</head>
<body>

<div class="form-container">
    <h2>THÊM NGƯỜI DÙNG</h2>

    <form action="insert.php" method="POST">

        <label>Họ tên:</label>
        <input type="text" name="hoten" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Mật khẩu:</label>
        <input type="password" name="matkhau" required>

        <button type="submit" class="btn-save">
            Thêm
        </button>

        <a href="List.php" class="btn-back">Quay lại</a>

    </form>
</div>

</body>
</html>