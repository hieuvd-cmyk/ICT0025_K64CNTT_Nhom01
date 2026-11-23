<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Reminder.php';

/**
 * DashboardController - Xử lý thống kê tiến độ và trang tổng quan
 * Phân hệ theo dõi công việc (Thành viên 4: Sỏn Sạ Vẳn)
 */
class DashboardController
{
    private mysqli $conn;
    private Reminder $reminderModel;

    public function __construct(?mysqli $conn = null)
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');

        if ($conn instanceof mysqli) {
            $this->conn = $conn;
        } elseif (class_exists('Database') && method_exists('Database', 'getConnection')) {
            $this->conn = Database::getConnection();
        } else {
            $this->conn = $this->createConnectionFromConfig();
        }

        $this->reminderModel = new Reminder($this->conn);
    }

    /**
     * Kết nối CSDL dự phòng từ config/database.php.
     */
    private function createConnectionFromConfig(): mysqli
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
            error_log('Lỗi kết nối CSDL (DashboardController): ' . $mysqli->connect_error);
            throw new RuntimeException('Không thể kết nối cơ sở dữ liệu.');
        }
        $mysqli->set_charset('utf8mb4');
        return $mysqli;
    }

    /**
     * Đảm bảo session đã khởi tạo và lấy ID người dùng đang đăng nhập.
     */
    private function getAuthenticatedUserId(): ?int
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userId = $_SESSION['nguoidung_id'] ?? $_SESSION['user_id'] ?? null;
        return $userId !== null ? (int)$userId : null;
    }

    /**
     * Đảm bảo CSRF token tồn tại trong session.
     */
    private function ensureCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string)$_SESSION['csrf_token'];
    }

    /**
     * Hiển thị trang tổng quan Dashboard (GET /dashboard hoặc ?route=dashboard).
     */
    public function index(): void
    {
        $userId = $this->getAuthenticatedUserId();
        if ($userId === null) {
            header('Location: index.php?route=login');
            exit;
        }

        $csrfToken         = $this->ensureCsrfToken();
        $userName          = (string)($_SESSION['hoten'] ?? $_SESSION['user_name'] ?? 'Người dùng');
        $stats             = $this->getSummaryStats($userId);
        $priorityStats     = $this->getPriorityStats($userId);
        $projectProgress   = $this->getProjectProgress($userId);
        $tagStats          = $this->getTagStats($userId);
        $upcomingTasks     = $this->getUpcomingTasks($userId, 6);
        $overdueTasks      = $this->getOverdueTasks($userId, 5);
        $upcomingReminders = $this->reminderModel->getUpcomingByUser($userId, 5);
        $reminderCounts    = $this->reminderModel->countByStatus($userId);

        $pageTitle = 'Tổng quan tiến độ';
        require __DIR__ . '/../views/dashboard/index.php';
    }

    /**
     * API trả về dữ liệu thống kê JSON cho yêu cầu AJAX làm mới không tải lại trang.
     */
    public function statsApi(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $userId = $this->getAuthenticatedUserId();
        if ($userId === null) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Bạn cần đăng nhập để xem thống kê.',
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $data = [
            'summary'            => $this->getSummaryStats($userId),
            'priorities'         => $this->getPriorityStats($userId),
            'projects'           => $this->getProjectProgress($userId),
            'reminder_counts'    => $this->reminderModel->countByStatus($userId),
            'upcoming_reminders' => $this->reminderModel->getUpcomingByUser($userId, 5),
            'updated_at'         => date('d/m/Y H:i:s'),
        ];

        echo json_encode([
            'success' => true,
            'data'    => $data,
        ], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Thống kê tổng hợp công việc: tổng số, theo trạng thái, tỷ lệ hoàn thành, quá hạn, sắp đến hạn.
     *
     * @return array<string, int|float>
     */
    public function getSummaryStats(int $userId): array
    {
        $sql = "
            SELECT
                COUNT(*) AS tong_congviec,
                SUM(CASE WHEN trangthai = 'Chưa làm' THEN 1 ELSE 0 END) AS chua_lam,
                SUM(CASE WHEN trangthai = 'Đang làm' THEN 1 ELSE 0 END) AS dang_lam,
                SUM(CASE WHEN trangthai = 'Hoàn thành' THEN 1 ELSE 0 END) AS hoan_thanh,
                SUM(CASE WHEN trangthai <> 'Hoàn thành'
                          AND hanhoanthanh IS NOT NULL
                          AND hanhoanthanh < NOW() THEN 1 ELSE 0 END) AS qua_han,
                SUM(CASE WHEN trangthai <> 'Hoàn thành'
                          AND hanhoanthanh IS NOT NULL
                          AND hanhoanthanh >= NOW()
                          AND hanhoanthanh <= DATE_ADD(NOW(), INTERVAL 7 DAY) THEN 1 ELSE 0 END) AS sap_den_han
            FROM congviec
            WHERE nguoidung_id = ?
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc() ?: [];
        $stmt->close();

        $total     = (int)($row['tong_congviec'] ?? 0);
        $completed = (int)($row['hoan_thanh'] ?? 0);
        $rate      = $total > 0 ? round(($completed / $total) * 100, 1) : 0.0;

        return [
            'tong_congviec'    => $total,
            'chua_lam'         => (int)($row['chua_lam'] ?? 0),
            'dang_lam'         => (int)($row['dang_lam'] ?? 0),
            'hoan_thanh'       => $completed,
            'qua_han'          => (int)($row['qua_han'] ?? 0),
            'sap_den_han'      => (int)($row['sap_den_han'] ?? 0),
            'ty_le_hoan_thanh' => $rate,
        ];
    }

    /**
     * Thống kê số lượng công việc theo mức độ ưu tiên ('Cao', 'Trung bình', 'Thấp').
     *
     * @return array<string, int>
     */
    public function getPriorityStats(int $userId): array
    {
        $stats = [
            'Cao'        => 0,
            'Trung bình' => 0,
            'Thấp'       => 0,
        ];

        $sql = "
            SELECT mucuutien, COUNT(*) AS so_luong
            FROM congviec
            WHERE nguoidung_id = ?
            GROUP BY mucuutien
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $key = (string)$row['mucuutien'];
            if (array_key_exists($key, $stats)) {
                $stats[$key] = (int)$row['so_luong'];
            }
        }
        $stmt->close();

        return $stats;
    }

    /**
     * Thống kê tiến độ hoàn thành theo từng dự án của người dùng.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getProjectProgress(int $userId): array
    {
        $sql = "
            SELECT
                da.duan_id,
                da.tenduan,
                COUNT(cv.congviec_id) AS tong_cv,
                SUM(CASE WHEN cv.trangthai = 'Hoàn thành' THEN 1 ELSE 0 END) AS hoan_thanh,
                SUM(CASE WHEN cv.trangthai = 'Đang làm' THEN 1 ELSE 0 END) AS dang_lam,
                SUM(CASE WHEN cv.trangthai = 'Chưa làm' THEN 1 ELSE 0 END) AS chua_lam
            FROM duan da
            LEFT JOIN congviec cv
                ON da.duan_id = cv.duan_id AND cv.nguoidung_id = da.nguoidung_id
            WHERE da.nguoidung_id = ?
            GROUP BY da.duan_id, da.tenduan
            ORDER BY tong_cv DESC, da.ngaytao DESC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        $projects = [];
        while ($row = $result->fetch_assoc()) {
            $total     = (int)$row['tong_cv'];
            $completed = (int)$row['hoan_thanh'];
            $row['tong_cv']    = $total;
            $row['hoan_thanh'] = $completed;
            $row['dang_lam']   = (int)$row['dang_lam'];
            $row['chua_lam']   = (int)$row['chua_lam'];
            $row['phan_tram']  = $total > 0 ? round(($completed / $total) * 100, 1) : 0.0;
            $projects[] = $row;
        }
        $stmt->close();

        return $projects;
    }

    /**
     * Thống kê số lượng công việc theo nhãn phân loại.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTagStats(int $userId): array
    {
        $sql = "
            SELECT
                n.nhan_id,
                n.tennhan,
                n.mau,
                COUNT(cn.congviec_id) AS so_congviec
            FROM nhan n
            LEFT JOIN congviec_nhan cn ON n.nhan_id = cn.nhan_id
            WHERE n.nguoidung_id = ?
            GROUP BY n.nhan_id, n.tennhan, n.mau
            ORDER BY so_congviec DESC, n.tennhan ASC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        $tags = [];
        while ($row = $result->fetch_assoc()) {
            $row['so_congviec'] = (int)$row['so_congviec'];
            $tags[] = $row;
        }
        $stmt->close();

        return $tags;
    }

    /**
     * Lấy các công việc chưa hoàn thành sắp đến hạn.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getUpcomingTasks(int $userId, int $limit = 6): array
    {
        $sql = "
            SELECT
                cv.congviec_id,
                cv.tieude,
                cv.mucuutien,
                cv.trangthai,
                cv.hanhoanthanh,
                da.tenduan
            FROM congviec cv
            LEFT JOIN duan da ON cv.duan_id = da.duan_id
            WHERE cv.nguoidung_id = ?
              AND cv.trangthai <> 'Hoàn thành'
              AND cv.hanhoanthanh IS NOT NULL
              AND cv.hanhoanthanh >= NOW()
            ORDER BY cv.hanhoanthanh ASC
            LIMIT ?
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $userId, $limit);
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
     * Lấy danh sách công việc đã quá hạn nhưng chưa hoàn thành.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getOverdueTasks(int $userId, int $limit = 5): array
    {
        $sql = "
            SELECT
                cv.congviec_id,
                cv.tieude,
                cv.mucuutien,
                cv.trangthai,
                cv.hanhoanthanh,
                da.tenduan
            FROM congviec cv
            LEFT JOIN duan da ON cv.duan_id = da.duan_id
            WHERE cv.nguoidung_id = ?
              AND cv.trangthai <> 'Hoàn thành'
              AND cv.hanhoanthanh IS NOT NULL
              AND cv.hanhoanthanh < NOW()
            ORDER BY cv.hanhoanthanh ASC
            LIMIT ?
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $userId, $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $tasks = [];
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }
        $stmt->close();

        return $tasks;
    }
}
