<?php
declare(strict_types=1);

/**
 * Model Reminder - Quản lý truy vấn dữ liệu bảng `nhac_nho`
 * Phân hệ theo dõi công việc (Thành viên 4: Sỏn Sạ Vẳn)
 *
 * Cơ sở dữ liệu: quanly_congviec
 * Bảng chính: nhac_nho (nhacnho_id, congviec_id, thoigian_nhac, trangthai)
 * Liên kết: congviec (congviec_id, nguoidung_id, duan_id, tieude, mucuutien, trangthai, hanhoanthanh)
 */
class Reminder
{
    public const STATUS_PENDING   = 'Chưa nhắc';
    public const STATUS_SENT      = 'Đã nhắc';
    public const STATUS_CANCELLED = 'Đã hủy';

    public const VALID_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_SENT,
        self::STATUS_CANCELLED,
    ];

    private mysqli $conn;

    /**
     * Khởi tạo Model với kết nối MySQLi.
     * Hỗ trợ truyền trực tiếp $conn, dùng lớp core Database, hoặc nạp config/database.php.
     */
    public function __construct(?mysqli $conn = null)
    {
        if ($conn instanceof mysqli) {
            $this->conn = $conn;
            return;
        }

        if (class_exists('Database') && method_exists('Database', 'getConnection')) {
            $this->conn = Database::getConnection();
            return;
        }

        $this->conn = self::createConnectionFromConfig();
    }

    /**
     * Tạo kết nối MySQLi dự phòng từ config/database.php (tương thích nhiều kiểu cấu hình).
     */
    private static function createConnectionFromConfig(): mysqli
    {
        $configPath = dirname(__DIR__, 2) . '/config/database.php';
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $db   = 'quanly_congviec';
        $port = 3306;

        if (file_exists($configPath)) {
            $cfg = require $configPath;
            if (is_array($cfg)) {
                $host = (string)($cfg['host'] ?? $cfg['DB_HOST'] ?? $host);
                $user = (string)($cfg['user'] ?? $cfg['username'] ?? $cfg['DB_USER'] ?? $user);
                $pass = (string)($cfg['pass'] ?? $cfg['password'] ?? $cfg['DB_PASS'] ?? $pass);
                $db   = (string)($cfg['db'] ?? $cfg['dbname'] ?? $cfg['database'] ?? $cfg['DB_NAME'] ?? $db);
                $port = (int)($cfg['port'] ?? $cfg['DB_PORT'] ?? $port);
            } elseif (isset($conn) && $conn instanceof mysqli) {
                $conn->set_charset('utf8mb4');
                return $conn;
            }
        }

        $mysqli = new mysqli($host, $user, $pass, $db, $port);
        if ($mysqli->connect_error) {
            error_log('Lỗi kết nối CSDL (Reminder): ' . $mysqli->connect_error);
            throw new RuntimeException('Không thể kết nối cơ sở dữ liệu.');
        }
        $mysqli->set_charset('utf8mb4');
        return $mysqli;
    }

    /**
     * Lấy danh sách nhắc việc của một người dùng (hỗ trợ lọc theo trạng thái và từ khóa).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllByUser(int $userId, ?string $status = null, string $keyword = ''): array
    {
        $sql = "
            SELECT
                nn.nhacnho_id,
                nn.congviec_id,
                nn.thoigian_nhac,
                nn.trangthai,
                cv.tieude AS congviec_tieude,
                cv.mucuutien,
                cv.trangthai AS congviec_trangthai,
                cv.hanhoanthanh,
                da.tenduan
            FROM nhac_nho nn
            INNER JOIN congviec cv ON nn.congviec_id = cv.congviec_id
            LEFT JOIN duan da ON cv.duan_id = da.duan_id
            WHERE cv.nguoidung_id = ?
        ";

        $types  = 'i';
        $params = [$userId];

        if ($status !== null && $status !== '' && in_array($status, self::VALID_STATUSES, true)) {
            $sql     .= " AND nn.trangthai = ?";
            $types   .= 's';
            $params[] = $status;
        }

        $keyword = trim($keyword);
        if ($keyword !== '') {
            $sql     .= " AND (cv.tieude LIKE ? OR da.tenduan LIKE ?)";
            $types   .= 'ss';
            $like     = '%' . $keyword . '%';
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= " ORDER BY
            CASE nn.trangthai
                WHEN 'Chưa nhắc' THEN 1
                WHEN 'Đã nhắc' THEN 2
                ELSE 3
            END,
            nn.thoigian_nhac ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();

        return $rows;
    }

    /**
     * Lấy chi tiết một nhắc việc theo ID (có kiểm tra quyền sở hữu của người dùng).
     *
     * @return array<string, mixed>|null
     */
    public function getById(int $reminderId, int $userId): ?array
    {
        $sql = "
            SELECT
                nn.nhacnho_id,
                nn.congviec_id,
                nn.thoigian_nhac,
                nn.trangthai,
                cv.tieude AS congviec_tieude,
                cv.nguoidung_id
            FROM nhac_nho nn
            INNER JOIN congviec cv ON nn.congviec_id = cv.congviec_id
            WHERE nn.nhacnho_id = ? AND cv.nguoidung_id = ?
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $reminderId, $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }

    /**
     * Lấy danh sách nhắc việc sắp tới (trạng thái 'Chưa nhắc') để hiển thị trên Dashboard.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getUpcomingByUser(int $userId, int $limit = 5): array
    {
        $sql = "
            SELECT
                nn.nhacnho_id,
                nn.congviec_id,
                nn.thoigian_nhac,
                nn.trangthai,
                cv.tieude AS congviec_tieude,
                cv.mucuutien,
                cv.trangthai AS congviec_trangthai,
                da.tenduan
            FROM nhac_nho nn
            INNER JOIN congviec cv ON nn.congviec_id = cv.congviec_id
            LEFT JOIN duan da ON cv.duan_id = da.duan_id
            WHERE cv.nguoidung_id = ?
              AND nn.trangthai = 'Chưa nhắc'
            ORDER BY nn.thoigian_nhac ASC
            LIMIT ?
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $userId, $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();

        return $rows;
    }

    /**
     * Lấy các nhắc việc đã đến hạn hoặc sắp đến trong $withinMinutes phút tới (phục vụ AJAX poll).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getDueByUser(int $userId, int $withinMinutes = 15): array
    {
        $sql = "
            SELECT
                nn.nhacnho_id,
                nn.congviec_id,
                nn.thoigian_nhac,
                nn.trangthai,
                cv.tieude AS congviec_tieude,
                cv.mucuutien
            FROM nhac_nho nn
            INNER JOIN congviec cv ON nn.congviec_id = cv.congviec_id
            WHERE cv.nguoidung_id = ?
              AND nn.trangthai = 'Chưa nhắc'
              AND nn.thoigian_nhac <= DATE_ADD(NOW(), INTERVAL ? MINUTE)
            ORDER BY nn.thoigian_nhac ASC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $userId, $withinMinutes);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();

        return $rows;
    }

    /**
     * Thống kê số lượng nhắc việc theo từng trạng thái của người dùng.
     *
     * @return array<string, int>
     */
    public function countByStatus(int $userId): array
    {
        $counts = [
            'total'          => 0,
            'chua_nhac'      => 0,
            'da_nhac'        => 0,
            'da_huy'         => 0,
            'qua_han_nhac'   => 0,
        ];

        $sql = "
            SELECT
                nn.trangthai,
                COUNT(*) AS total,
                SUM(CASE WHEN nn.trangthai = 'Chưa nhắc' AND nn.thoigian_nhac < NOW() THEN 1 ELSE 0 END) AS overdue_cnt
            FROM nhac_nho nn
            INNER JOIN congviec cv ON nn.congviec_id = cv.congviec_id
            WHERE cv.nguoidung_id = ?
            GROUP BY nn.trangthai
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $cnt = (int)$row['total'];
            $counts['total'] += $cnt;
            $counts['qua_han_nhac'] += (int)$row['overdue_cnt'];

            if ($row['trangthai'] === self::STATUS_PENDING) {
                $counts['chua_nhac'] = $cnt;
            } elseif ($row['trangthai'] === self::STATUS_SENT) {
                $counts['da_nhac'] = $cnt;
            } elseif ($row['trangthai'] === self::STATUS_CANCELLED) {
                $counts['da_huy'] = $cnt;
            }
        }
        $stmt->close();

        return $counts;
    }

    /**
     * Lấy danh sách công việc của người dùng để hiển thị trong thẻ <select> khi tạo nhắc việc.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getUserTasksForSelect(int $userId): array
    {
        $sql = "
            SELECT
                cv.congviec_id,
                cv.tieude,
                cv.trangthai,
                cv.hanhoanthanh,
                da.tenduan
            FROM congviec cv
            LEFT JOIN duan da ON cv.duan_id = da.duan_id
            WHERE cv.nguoidung_id = ?
            ORDER BY
                CASE WHEN cv.trangthai = 'Hoàn thành' THEN 1 ELSE 0 END,
                cv.hanhoanthanh ASC,
                cv.congviec_id DESC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        $tasks = [];
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }
        $stmt->close();

        return $tasks;
    }

    /**
     * Kiểm tra công việc có thuộc quyền sở hữu của người dùng không.
     */
    public function isTaskOwnedByUser(int $taskId, int $userId): bool
    {
        $stmt = $this->conn->prepare(
            "SELECT 1 FROM congviec WHERE congviec_id = ? AND nguoidung_id = ? LIMIT 1"
        );
        $stmt->bind_param('ii', $taskId, $userId);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    /**
     * Thêm nhắc việc mới (kiểm tra quyền sở hữu công việc trước khi chèn).
     *
     * @return int|false ID bản ghi mới hoặc false nếu thất bại
     */
    public function create(int $userId, int $taskId, string $remindAt, string $status = self::STATUS_PENDING): int|false
    {
        if (!$this->isTaskOwnedByUser($taskId, $userId)) {
            return false;
        }

        if (!in_array($status, self::VALID_STATUSES, true)) {
            $status = self::STATUS_PENDING;
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO nhac_nho (congviec_id, thoigian_nhac, trangthai) VALUES (?, ?, ?)"
        );
        $stmt->bind_param('iss', $taskId, $remindAt, $status);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $newId = (int)$this->conn->insert_id;
        $stmt->close();
        return $newId;
    }

    /**
     * Cập nhật thời gian và trạng thái của nhắc việc (chỉ chủ sở hữu mới được sửa).
     */
    public function update(int $reminderId, int $userId, int $taskId, string $remindAt, string $status): bool
    {
        if (!$this->isTaskOwnedByUser($taskId, $userId)) {
            return false;
        }

        if (!in_array($status, self::VALID_STATUSES, true)) {
            return false;
        }

        $sql = "
            UPDATE nhac_nho nn
            INNER JOIN congviec cv ON nn.congviec_id = cv.congviec_id
            SET nn.congviec_id = ?, nn.thoigian_nhac = ?, nn.trangthai = ?
            WHERE nn.nhacnho_id = ? AND cv.nguoidung_id = ?
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('issii', $taskId, $remindAt, $status, $reminderId, $userId);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    /**
     * Cập nhật nhanh trạng thái nhắc việc ('Chưa nhắc' | 'Đã nhắc' | 'Đã hủy').
     */
    public function updateStatus(int $reminderId, int $userId, string $status): bool
    {
        if (!in_array($status, self::VALID_STATUSES, true)) {
            return false;
        }

        $sql = "
            UPDATE nhac_nho nn
            INNER JOIN congviec cv ON nn.congviec_id = cv.congviec_id
            SET nn.trangthai = ?
            WHERE nn.nhacnho_id = ? AND cv.nguoidung_id = ?
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('sii', $status, $reminderId, $userId);
        $ok = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        return $ok && $affected >= 0;
    }

    /**
     * Xóa nhắc việc theo ID (kiểm tra quyền sở hữu qua JOIN congviec).
     */
    public function delete(int $reminderId, int $userId): bool
    {
        $sql = "
            DELETE nn FROM nhac_nho nn
            INNER JOIN congviec cv ON nn.congviec_id = cv.congviec_id
            WHERE nn.nhacnho_id = ? AND cv.nguoidung_id = ?
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $reminderId, $userId);
        $ok = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        return $ok && $affected > 0;
    }
}
