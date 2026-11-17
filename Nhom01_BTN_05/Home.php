<<<<<<< HEAD
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý công việc</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <header class="header">
        <h1>QUẢN LÝ CÔNG VIỆC</h1>
        <p>Hệ thống quản lý và theo dõi công việc cá nhân</p>
    </header>

    <div class="menu">

        <a href="add.php" class="btn">
            + Thêm công việc
        </a>

        <a href="List.php" class="btn">
            Danh sách công việc
        </a>

    </div>

    <div class="intro">
        <h2>Chào mừng bạn!</h2>
        <p>
            Hệ thống hỗ trợ thêm và theo dõi
            các công việc trong cơ sở dữ liệu.
        </p>
    </div>

</div>

</body>
</html>
=======
<?php
require_once __DIR__ . '/DB.php';

$totalMembers = 0;
try {
    $result = $conn->query('SELECT COUNT(*) AS total FROM thanh_vien');
    $row = $result->fetch_assoc();
    $totalMembers = (int)($row['total'] ?? 0);
    $result->free();
} catch (mysqli_sql_exception $e) {
    error_log('Cannot count members: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ | Quản lý thành viên</title>
    <link rel="stylesheet" href="Style.php">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="Home.php"><span class="brand-icon">👥</span> Quản lý thành viên</a>
        <nav class="nav-links" aria-label="Điều hướng chính">
            <a class="active" href="Home.php">Trang chủ</a>
            <a href="add.php">Thêm thành viên</a>
            <a href="List.php">Danh sách</a>
        </nav>
    </div>
</header>

<main class="page">
    <section class="hero">
        <span class="eyebrow">BÀI TẬP NHÓM 05</span>
        <h1>Hệ thống quản lý thành viên</h1>
        <p>Quản lý thông tin thành viên đơn giản bằng PHP và MySQL.</p>
        <div class="hero-actions">
            <a class="btn btn-light" href="add.php">＋ Thêm thành viên mới</a>
            <a class="btn btn-outline" href="List.php">Xem danh sách thành viên</a>
        </div>
    </section>

    <section class="content-section">
        <div class="section-heading">
            <div>
                <h2>Chức năng chính</h2>
                <p>Chọn chức năng bạn muốn thực hiện.</p>
            </div>
            <div class="count-card"><strong><?= number_format($totalMembers) ?></strong><span>Thành viên hiện có</span></div>
        </div>

        <div class="feature-grid">
            <a class="feature-card" href="add.php">
                <span class="feature-icon">＋</span>
                <h3>Thêm thành viên</h3>
                <p>Nhập họ tên, email và số điện thoại để thêm thành viên mới.</p>
                <span class="feature-link">Mở biểu mẫu →</span>
            </a>
            <a class="feature-card" href="List.php">
                <span class="feature-icon">☷</span>
                <h3>Danh sách thành viên</h3>
                <p>Xem danh sách thành viên đã được lưu trong cơ sở dữ liệu.</p>
                <span class="feature-link">Xem danh sách →</span>
            </a>
        </div>
    </section>
</main>

<footer class="footer">Bài tập nhóm 05 · Lập trình ứng dụng Web</footer>
</body>
</html>
>>>>>>> 12a2cc2bff33d6a54dfa2f72f19c8257d7fb14ff
