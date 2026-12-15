<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $instance = null;

    public static function connect(array $config): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                $config['host'] ?? '127.0.0.1',
                $config['dbname'] ?? 'quanly_congviec',
                $config['charset'] ?? 'utf8mb4'
            );
            try {
                self::$instance = new PDO($dsn, $config['username'] ?? 'root', $config['password'] ?? '', [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Không kết nối được CSDL. Hãy import database/quanly_congviec_mvc.sql và kiểm tra config/config.php.');
            }
        }
        return self::$instance;
    }
}
