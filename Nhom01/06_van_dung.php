<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 06: Vận dụng tính toán hóa đơn</title>
</head>
<body>
    <?php
    // 1. Khai báo hằng số tỷ lệ phí (Phí dịch vụ 5%)
    define('TY_LE_PHI', 0.05);

    // 2. Khai báo biến cho bộ dữ liệu 1
    $ten_mat_hang = "Lẩu thái hải sản";
    $so_luong = 3;
    $don_gia = 25000;

    // 3. Tính toán bằng biểu thức có ngoặc rõ ràng
    $tien_hang = ($so_luong * $don_gia);
    $tien_phi = ($tien_hang * TY_LE_PHI);
    $tong_tien = ($tien_hang + $tien_phi);
    ?>

    <h2>Hóa đơn thanh toán</h2>
    <p><strong>Tên mặt hàng:</strong> <?php echo $ten_mat_hang; ?></p>
    <p><strong>Số lượng:</strong> <?php echo $so_luong; ?></p>
    <p><strong>Đơn giá:</strong> <?php echo number_format($don_gia, 0, ',', '.'); ?> VNĐ</p>
    <p><strong>Tiền hàng:</strong> <?php echo number_format($tien_hang, 0, ',', '.'); ?> VNĐ</p>
    <p><strong>Tiền phí (5%):</strong> <?php echo number_format($tien_phi, 0, ',', '.'); ?> VNĐ</p>
    <hr>
    <p><strong>Tổng tiền:</strong> <span style="color: red; font-size: 1.2em;"><?php echo number_format($tong_tien, 0, ',', '.'); ?> VNĐ</span></p>
</body>
</html>