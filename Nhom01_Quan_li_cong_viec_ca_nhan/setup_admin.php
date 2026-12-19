<?php
declare(strict_types=1);

/**
 * Tạo tài khoản Admin đầu tiên (hoặc nâng một tài khoản có sẵn lên Admin).
 * Chỉ chạy bằng dòng lệnh:  php setup_admin.php
 * File này bị chặn truy cập qua web bởi .htaccess; vẫn nên xóa khỏi hosting sau khi dùng.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Chỉ chạy bằng dòng lệnh: php setup_admin.php');
}

require __DIR__ . '/app/Core/Database.php';
$config = require __DIR__ . '/config/config.php';
$db = \App\Core\Database::connect($config['db']);

function ask(string $label, bool $hidden = false): string
{
    echo $label;
    $mute = $hidden && DIRECTORY_SEPARATOR === '/';
    if ($mute) { system('stty -echo'); }
    $value = trim((string)fgets(STDIN));
    if ($mute) { system('stty echo'); echo PHP_EOL; }
    return $value;
}

$adminRole = $db->query("SELECT id FROM roles WHERE name = 'admin' LIMIT 1")->fetchColumn();
if (!$adminRole) {
    exit("Không tìm thấy vai trò 'admin' trong bảng roles.\n");
}

$email = mb_strtolower(ask('Email admin: '), 'UTF-8');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    exit("Email không hợp lệ.\n");
}

$st = $db->prepare('SELECT id, full_name FROM users WHERE email = ? LIMIT 1');
$st->execute([$email]);
$existing = $st->fetch();

if ($existing) {
    $answer = mb_strtolower(ask("Đã có tài khoản \"{$existing['full_name']}\" với email này. Nâng lên Admin? (y/N): "), 'UTF-8');
    if ($answer !== 'y') {
        exit("Đã hủy.\n");
    }
    $up = $db->prepare('UPDATE users SET role_id = ?, is_active = 1, auth_version = auth_version + 1 WHERE id = ?');
    $up->execute([(int)$adminRole, (int)$existing['id']]);
    exit("Đã nâng tài khoản lên Admin.\n");
}

$name = ask('Họ và tên: ');
if ($name === '' || mb_strlen($name, 'UTF-8') > 120) {
    exit("Họ tên không hợp lệ.\n");
}
$password = ask('Mật khẩu (từ 8 ký tự): ', true);
$confirm = ask('Nhập lại mật khẩu: ', true);
if (strlen($password) < 8 || strlen($password) > 200 || $password !== $confirm) {
    exit("Mật khẩu không hợp lệ hoặc không khớp.\n");
}

$ins = $db->prepare('INSERT INTO users (role_id, full_name, email, password_hash) VALUES (?, ?, ?, ?)');
$ins->execute([(int)$adminRole, $name, $email, password_hash($password, PASSWORD_DEFAULT)]);
echo "Đã tạo tài khoản Admin: {$email}\n";
