<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

$trangThai = 1; 

switch ($trangThai) {
    case 1:
        echo "Mới tạo";
        break; 
    case 2:
        echo "Đang xử lý";
        break;
    default:
        echo "Không xác định";
        break;
}
    ?>
    <?php
    $soluong = 5;
    for ($i = 1; $i <= $soluong; $i++){
        echo "Công việc " . $i . "<br>";
    }
    ?>

</body>
</html>