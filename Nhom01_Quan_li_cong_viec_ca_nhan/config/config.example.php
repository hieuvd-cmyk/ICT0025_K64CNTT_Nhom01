<?php
declare(strict_types=1);

define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USER', '');
define('MAIL_PASS', '');
define('MAIL_FROM_NAME', 'TaskFlow - Nhắc nhở công việc');

return [
    'db' => [
        'host' => '127.0.0.1',
        'dbname' => 'quanly_congviec',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => 'TaskFlow',
        'timezone' => 'Asia/Ho_Chi_Minh',
    ],
];
