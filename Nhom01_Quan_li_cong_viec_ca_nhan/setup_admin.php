<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$email = strtolower(trim((string)($argv[1] ?? '')));
$name = trim((string)($argv[2] ?? 'Quản trị viên'));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $name === '' || mb_strlen($name, 'UTF-8') > 120) {
    fwrite(STDERR, "Cách dùng: php setup_admin.php admin@domain.com \"Tên quản trị\"\n");
    exit(1);
}
$pdo = require __DIR__ . '/app/bootstrap.php';
$password = bin2hex(random_bytes(16));
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users(role_id,full_name,email,password_hash) VALUES(1,?,?,?) ON DUPLICATE KEY UPDATE role_id=1,password_hash=VALUES(password_hash),is_active=1,auth_version=auth_version+1");
$stmt->execute([$name, $email, $hash]);
echo "Tài khoản quản trị đã được tạo: {$email}\nMật khẩu tạm thời: {$password}\nĐăng nhập và đổi mật khẩu ngay trong Hồ sơ cá nhân.\n";
