<?php
// Tiêu đề được truyền từ trang gọi file, ví dụ: $pageTitle = 'Danh sách người dùng';
$pageTitle = $pageTitle ?? 'Quản lý người dùng';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Vũ Đình Hiệu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top border-bottom bg-white">
    <div class="container">
        <a class="navbar-brand text-primary fw-bold" href="index.php">
            <i class="fa-solid fa-users"></i> Quản lý người dùng
        </a>
        <div class="ms-auto">
            <a href="index.php" class="btn btn-light btn-sm me-2">Danh sách</a>
            <a href="create.php" class="btn btn-primary-custom btn-sm"><i class="fa-solid fa-plus me-1"></i>Thêm người dùng</a>
        </div>
    </div>
</nav>
