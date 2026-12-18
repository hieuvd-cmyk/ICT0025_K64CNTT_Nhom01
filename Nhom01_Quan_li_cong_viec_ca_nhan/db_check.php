<?php
declare(strict_types=1);

// CHI DUNG TAM THOI DE KIEM TRA KET NOI. XOA FILE NAY SAU KHI KIEM TRA.
header('Content-Type: text/plain; charset=utf-8');

try {
    $config = require __DIR__ . '/config/config.php';
    $db = $config['db'];
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $db['host'], $db['dbname'], $db['charset'] ?? 'utf8mb4');
    $pdo = new PDO($dsn, $db['username'], $db['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 8,
    ]);
    $pdo->query('SELECT 1');
    echo "KET NOI MYSQL THANH CONG\n";
    echo "Host: " . $db['host'] . "\n";
    echo "Database: " . $db['dbname'] . "\n";
    echo "Username: " . $db['username'] . "\n";
    echo "Hay xoa file db_check.php ngay sau khi kiem tra.\n";
} catch (Throwable $e) {
    http_response_code(500);
    echo "KET NOI MYSQL THAT BAI\n";
    echo "Thong diep: " . $e->getMessage() . "\n";
    echo "Kiem tra DB_HOST, DB_NAME, DB_USER va DB_PASSWORD trong config/config.php; dong thoi xac nhan hosting da cap quyen user cho database.\n";
    echo "Hay xoa file db_check.php sau khi kiem tra.\n";
}
