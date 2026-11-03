<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 05_Toán tử</title>
</head>
<body>
    <?php
        $x = 10;
        $y = 3;

        echo "<h3>1. Toán tử số học:</h3>";
        echo "$x + $y = " . ($x + $y) . "<br>";
        echo "$x - $y = " . ($x - $y) . "<br>";
        echo "$x * $y = " . ($x * $y) . "<br>";
        echo "$x / $y = " . ($x / $y) . "<br>";
        echo "$x % $y = " . ($x % $y) . "<br>";

        echo "<h3>2. Phép gán kết hợp:</h3>";
        $so = 10;
        $so += 5; // $so = $so + 5
        echo "Giá trị sau khi dùng += 5 là: $so<br>";

        echo "<h3>3. So sánh 5 với '5':</h3><pre>";
        echo "So sánh 5 == '5': ";
        var_dump(5 == "5");
        echo "So sánh 5 === '5': ";
        var_dump(5 === "5");
        echo "</pre>";

        echo "<h3>4. Toán tử logic &&:</h3><pre>";
        $kiem_tra = (10 > 5 && 3 < 5);
        echo "Biểu thức (10 > 5 && 3 < 5): ";
        var_dump($kiem_tra);
        echo "</pre>";
    ?>
</body>
</html>