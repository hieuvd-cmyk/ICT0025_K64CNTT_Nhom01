<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "quanly_congviec";

// Kết nối MySQL
$conn = new mysqli(
    $servername,
    $username,
    $password,
    $database
);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập tiếng Việt
$conn->set_charset("utf8mb4");

?>