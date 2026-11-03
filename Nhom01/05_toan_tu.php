
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Các phép toán trong PHP</title>
</head>
<body>

    <?php
    // Khai báo hai số khác 0
    $a = 10;
    $b = 3;

    echo "<h1>Bài thực hành các phép toán PHP</h1>";

    echo "<h2>1. Phép toán số học</h2>";
    echo "<p>$a + $b = " . ($a + $b) . "</p>";
    echo "<p>$a - $b = " . ($a - $b) . "</p>";
    echo "<p>$a * $b = " . ($a * $b) . "</p>";
    echo "<p>$a / $b = " . ($a / $b) . "</p>";
    echo "<p>$a % $b = " . ($a % $b) . "</p>";

    echo "<h2>2. Phép gán kết hợp</h2>";
    $tong = $a;
    $tong += $b;
    echo "<p>Giá trị sau khi sử dụng += : " . $tong . "</p>";

    echo "<h2>3. Phép toán so sánh</h2>";
    $x = 5;
    $y = "5";

    echo '<p>5 == "5": ';
    var_dump($x == $y);
    echo "</p>";

    echo '<p>5 === "5": ';
    var_dump($x === $y);
    echo "</p>";

    echo "<h2>4. Phép toán logic</h2>";
    $ketQua = ($a > 0 && $b > 0);

    echo "<p>10 > 0 && 3 > 0: ";
    var_dump($ketQua);
    echo "</p>";
    ?>

</body>
</html>
