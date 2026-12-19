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
                // Đồng bộ múi giờ MySQL với PHP để NOW() khớp giờ Việt Nam (hosting thường chạy giờ Mỹ).
                try {
                    $offset = (new \DateTimeImmutable('now', new \DateTimeZone(date_default_timezone_get())))->format('P');
                    self::$instance->exec("SET time_zone = '" . $offset . "'");
                } catch (\Throwable $e) {
                    // bỏ qua nếu hosting không cho đổi múi giờ phiên làm việc
                }
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Không kết nối được CSDL. Hãy import database/quanly_congviec.sql và kiểm tra config/config.php.');
            }
        }
        return self::$instance;
    }
}
