<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 04: Kiểu dữ liệu</title>
</head>
<body>
    <pre>
<?php
        $chuoi = "Trường Đại học Tây Bắc";
        $so_nguyen = 2026;
        $so_thuc = 8.5;
        $dung_sai = true;
        $gia_tri_null = null;
        
        echo "Kiểm tra chuỗi: ";
        var_dump($chuoi);

        echo "Kiểm tra số nguyên: ";
        var_dump($so_nguyen);

        echo "Kiểm tra số thực: ";
        var_dump($so_thuc);

        echo "Kiểmm tra boolean: ";
        var_dump($dung_sai);

        echo "Kiểm tra null; ";
        var_dump($gia_tri_null);

         // Ép kiểu chuỗi số "12" sang số nguyên
        $chuoi_so = "12";
        $so_sau_ep_kieu = (int)$chuoi_so;

        echo "\nTrước khi ép kiểu: ";
        var_dump($chuoi_so);
        echo "Sau khi ép kiểu (int): ";
        var_dump($so_sau_ep_kieu);
?>
    </pre>"
</body>
</html>