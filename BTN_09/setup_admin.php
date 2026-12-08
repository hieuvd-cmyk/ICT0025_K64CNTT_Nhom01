<?php
require __DIR__.'/config/config.php';
$pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$hash=password_hash('Admin123!',PASSWORD_DEFAULT);
$stmt=$pdo->prepare("INSERT INTO users(role_id,full_name,email,password_hash) VALUES(1,?,?,?) ON DUPLICATE KEY UPDATE role_id=1,password_hash=VALUES(password_hash)");
$stmt->execute(['Quản trị viên','admin@example.com',$hash]);
echo "Đã tạo/cập nhật admin demo. Email: admin@example.com | Mật khẩu: Admin123! <br>Hãy xóa setup_admin.php sau khi sử dụng.";
