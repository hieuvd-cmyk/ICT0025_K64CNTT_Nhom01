<?php
declare(strict_types=1);

$env = static fn(string $key, ?string $default = null): ?string => (($v = getenv($key)) !== false) ? $v : $default;
$isProduction = $env('APP_ENV', 'local') === 'production';
$dbPassword = $env('DB_PASSWORD', $isProduction ? null : '');
$appKey = $env('APP_KEY', $isProduction ? null : 'local-only-change-this-key-before-deployment');
if ($isProduction && (!$dbPassword || !$env('DB_USER') || !$env('DB_NAME') || !$appKey || strlen($appKey) < 32)) {
    http_response_code(500);
    exit('Thiếu DB_PASSWORD hoặc APP_KEY an toàn trong môi trường production.');
}

define('MAIL_HOST', $env('MAIL_HOST', 'smtp.gmail.com'));
define('MAIL_PORT', (int)$env('MAIL_PORT', '587'));
define('MAIL_USER', $env('MAIL_USER', 'taskflownhom01@gmail.com'));
define('MAIL_PASS', $env('MAIL_PASS', 'vpnpxffherspjfpe'));
define('MAIL_FROM_NAME', $env('MAIL_FROM_NAME', 'TaskFlow - Nhắc nhở công việc'));
define('APP_KEY', (string)$appKey);

return [
    'db' => [
        'host' => $env('DB_HOST', '127.0.0.1'),
        'dbname' => $env('DB_NAME', 'quanly_congviec'),
        'username' => $env('DB_USER', $isProduction ? null : 'root'),
        'password' => $dbPassword,
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => $env('APP_NAME', 'TaskFlow'),
        'timezone' => $env('APP_TIMEZONE', 'Asia/Ho_Chi_Minh'),
        'environment' => $env('APP_ENV', 'local'),
    ],
];
