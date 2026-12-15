<?php
declare(strict_types=1);

session_start();

$config = require dirname(__DIR__) . '/config/config.php';
date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Ho_Chi_Minh');

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $path = __DIR__ . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

return \App\Core\Database::connect($config['db']);
