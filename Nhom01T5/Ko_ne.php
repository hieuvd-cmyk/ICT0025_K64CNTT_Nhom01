
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiểm tra điểm</title>
</head>
<body>

    <?php
    $diem = 6.5;

    if ($diem >= 8) {
        echo "Giỏi";
    } elseif ($diem >= 6.5) {
        echo "Khá";
    } else {
        echo "Cần cố gắng";
    }
    ?>

</body>
</html>
