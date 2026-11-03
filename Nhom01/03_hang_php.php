
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hằng số PHP</title>
</head>
<body>

    <?php
    const DON_VI_TIEN = "VND";
    const TY_LE_PHI = 0.05;

    $tenMatHang = "Bữa sáng";
    $soLuong = 3;
    $donGia = 25000;

    $thanhTien = $soLuong * $donGia;
    $tienPhi = $thanhTien * TY_LE_PHI;
    $tongTien = $thanhTien + $tienPhi;

    echo "<h1>Bài thực hành hằng số PHP</h1>";
    echo "<p>Tên mặt hàng: " . $tenMatHang . "</p>";
    echo "<p>Số lượng: " . $soLuong . "</p>";
    echo "<p>Đơn giá: " . number_format($donGia, 0, ',', '.') . " " . DON_VI_TIEN . "</p>";
    echo "<p>Tỷ lệ phí: " . (TY_LE_PHI * 100) . "%</p>";
    echo "<p>Thành tiền: " . number_format($thanhTien, 0, ',', '.') . " " . DON_VI_TIEN . "</p>";
    echo "<p>Tiền phí: " . number_format($tienPhi, 0, ',', '.') . " " . DON_VI_TIEN . "</p>";
    echo "<h2>Tổng thanh toán: " . number_format($tongTien, 0, ',', '.') . " " . DON_VI_TIEN . "</h2>";
    ?>

</body>
</html>
