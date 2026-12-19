<?php
declare(strict_types=1);

/**
 * Cấu hình triển khai TaskFlow trên hosting.
 * Có thể khai báo biến môi trường để ghi đè các giá trị bên dưới.
 * BẮT BUỘC thay DB_PASSWORD bằng mật khẩu MySQL trong Control Panel.
 */

$env = static fn(string $key, ?string $default = null): ?string =>
    (($v = getenv($key)) !== false) ? $v : $default;

$isProduction = true;
$dbPassword = $env('DB_PASSWORD', 'NHAP_MAT_KHAU_MYSQL_TAI_DAY');
$appKey = $env('APP_KEY', '834618627ea82065c3738d74a949189bc2d2c45f43a2b96e5d46adafaf52053e');

if (
    !$dbPassword ||
    $dbPassword === 'NHAP_MAT_KHAU_MYSQL_TAI_DAY' ||
    strlen((string)$appKey) < 32
) {
    http_response_code(500);
    exit('TaskFlow chưa được cấu hình: hãy mở config/config.php và nhập DB_PASSWORD của hosting.');
}

// Cấu hình Gmail/SMTP: điền trong config/mail.local.php (xem mail.local.example.php).
$mailLocal = is_file(__DIR__ . '/mail.local.php') ? (require __DIR__ . '/mail.local.php') : [];
$mailLocal = is_array($mailLocal) ? $mailLocal : [];
$mailCfg = static fn(string $key, string $default = '') => $env($key, null) ?? (string)($mailLocal[$key] ?? $default);

define('MAIL_HOST', $mailCfg('MAIL_HOST', 'smtp.gmail.com'));
define('MAIL_PORT', (int)$mailCfg('MAIL_PORT', '587'));
define('MAIL_USER', $mailCfg('MAIL_USER', ''));
define('MAIL_PASS', $mailCfg('MAIL_PASS', ''));
define('MAIL_FROM_NAME', $mailCfg('MAIL_FROM_NAME', 'TaskFlow - Nhắc nhở công việc'));
define('APP_KEY', (string)$appKey);

return [
    'db' => [
        'host' => $env('DB_HOST', 'mysql8003.site4now.net'),
        'dbname' => $env('DB_NAME', 'db_ad2587_quanlycongviec'),
        'username' => $env('DB_USER', 'ad2587_quanlycongviec'),
        'password' => $dbPassword,
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => $env('APP_NAME', 'TaskFlow'),
        'timezone' => $env('APP_TIMEZONE', 'Asia/Ho_Chi_Minh'),
        'environment' => 'production',
    ],
];
