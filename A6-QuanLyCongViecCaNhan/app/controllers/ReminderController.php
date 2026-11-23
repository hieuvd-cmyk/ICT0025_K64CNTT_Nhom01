<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Reminder.php';

/**
 * ReminderController - Xử lý CRUD và AJAX cho phân hệ Nhắc việc (`nhac_nho`)
 * Phân hệ theo dõi công việc (Thành viên 4: Sỏn Sạ Vẳn)
 */
class ReminderController
{
    private Reminder $reminderModel;

    public function __construct(?mysqli $conn = null)
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $this->reminderModel = new Reminder($conn);
    }

    /**
     * Kiểm tra và lấy ID người dùng hiện tại từ session.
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
     * Đảm bảo có CSRF token trong session.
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
     * Xác thực CSRF token từ form POST hoặc header X-CSRF-Token (AJAX).
     */
    private function isValidCsrfToken(?array $jsonPayload = null): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $sessionToken = (string)($_SESSION['csrf_token'] ?? '');
        $requestToken = (string)(
            $_POST['csrf_token']
            ?? $_SERVER['HTTP_X_CSRF_TOKEN']
            ?? ($jsonPayload['csrf_token'] ?? '')
        );

        return $sessionToken !== '' && hash_equals($sessionToken, $requestToken);
    }

    /**
     * Nhận diện yêu cầu AJAX / JSON.
     */
    private function isAjaxRequest(): bool
    {
        $xrw    = strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));
        $accept = strtolower((string)($_SERVER['HTTP_ACCEPT'] ?? ''));
        return $xrw === 'xmlhttprequest' || str_contains($accept, 'application/json');
    }

    /**
     * Đọc dữ liệu đầu vào từ $_POST hoặc JSON body.
     *
     * @return array<string, mixed>
     */
    private function getRequestData(): array
    {
        $contentType = strtolower((string)($_SERVER['CONTENT_TYPE'] ?? ''));
        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input');
            $decoded = json_decode((string)$raw, true);
            return is_array($decoded) ? $decoded : [];
        }
        return $_POST;
    }

    /**
     * Trả về phản hồi JSON chuẩn kèm mã HTTP.
     *
     * @param array<string, mixed> $payload
     */
    private function jsonResponse(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    }

    /**
     * Chuyển hướng PRG kèm thông báo flash trong session.
     */
    private function redirectWithFlash(string $type, string $message, string $url = 'index.php?route=reminders'): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash_' . $type] = $message;
        header('Location: ' . $url);
        exit;
    }

    /**
     * Chuẩn hóa và kiểm tra định dạng thời gian từ input datetime-local (YYYY-MM-DDTHH:MM) sang MySQL DATETIME.
     */
    private function normalizeDateTime(string $input): ?string
    {
        $input = trim($input);
        if ($input === '') {
            return null;
        }

        $input = str_replace('T', ' ', $input);
        $formats = ['Y-m-d H:i:s', 'Y-m-d H:i'];

        foreach ($formats as $fmt) {
            $dt = DateTime::createFromFormat($fmt, $input);
            if ($dt instanceof DateTime) {
                return $dt->format('Y-m-d H:i:s');
            }
        }
        return null;
    }

    /**
     * Hiển thị trang danh sách nhắc việc (GET /reminders hoặc ?route=reminders).
     */
    public function index(): void
    {
        $userId = $this->getAuthenticatedUserId();
        if ($userId === null) {
            header('Location: index.php?route=login');
            exit;
        }

        $csrfToken      = $this->ensureCsrfToken();
        $filterStatus   = isset($_GET['trangthai']) ? trim((string)$_GET['trangthai']) : '';
        $keyword        = isset($_GET['q']) ? trim((string)$_GET['q']) : '';

        $reminders      = $this->reminderModel->getAllByUser($userId, $filterStatus !== '' ? $filterStatus : null, $keyword);
        $reminderCounts = $this->reminderModel->countByStatus($userId);
        $tasks          = $this->reminderModel->getUserTasksForSelect($userId);

        $flashSuccess = $_SESSION['flash_success'] ?? null;
        $flashError   = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $pageTitle = 'Quản lý nhắc việc';
        require __DIR__ . '/../views/reminders/index.php';
    }

    /**
     * Tạo mới một nhắc việc (POST ?route=reminders/create).
     */
    public function create(): void
    {
        $userId = $this->getAuthenticatedUserId();
        if ($userId === null) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
                return;
            }
            header('Location: index.php?route=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'Phương thức không hợp lệ.'], 405);
                return;
            }
            header('Location: index.php?route=reminders');
            exit;
        }

        $data = $this->getRequestData();
        if (!$this->isValidCsrfToken($data)) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'CSRF token không hợp lệ.'], 403);
                return;
            }
            $this->redirectWithFlash('error', 'Phiên làm việc không hợp lệ (CSRF). Vui lòng thử lại.');
        }

        $taskId   = (int)($data['congviec_id'] ?? 0);
        $remindAt = $this->normalizeDateTime((string)($data['thoigian_nhac'] ?? ''));

        if ($taskId <= 0 || $remindAt === null) {
            $msg = 'Vui lòng chọn công việc và nhập thời gian nhắc hợp lệ.';
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => $msg], 422);
                return;
            }
            $this->redirectWithFlash('error', $msg);
        }

        $newId = $this->reminderModel->create($userId, $taskId, $remindAt, Reminder::STATUS_PENDING);
        if ($newId === false) {
            $msg = 'Không thể tạo nhắc việc. Công việc không tồn tại hoặc không thuộc quyền sở hữu của bạn.';
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => $msg], 403);
                return;
            }
            $this->redirectWithFlash('error', $msg);
        }

        $created = $this->reminderModel->getById($newId, $userId);
        if ($this->isAjaxRequest()) {
            $this->jsonResponse([
                'success'  => true,
                'message'  => 'Đã thêm nhắc việc thành công.',
                'reminder' => $created,
                'counts'   => $this->reminderModel->countByStatus($userId),
            ], 201);
            return;
        }

        $this->redirectWithFlash('success', 'Đã thêm nhắc việc thành công.');
    }

    /**
     * Cập nhật thông tin nhắc việc (POST ?route=reminders/update).
     */
    public function update(): void
    {
        $userId = $this->getAuthenticatedUserId();
        if ($userId === null) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
                return;
            }
            header('Location: index.php?route=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Phương thức không hợp lệ.'], 405);
            return;
        }

        $data = $this->getRequestData();
        if (!$this->isValidCsrfToken($data)) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'CSRF token không hợp lệ.'], 403);
                return;
            }
            $this->redirectWithFlash('error', 'CSRF token không hợp lệ.');
        }

        $reminderId = (int)($data['nhacnho_id'] ?? 0);
        $taskId     = (int)($data['congviec_id'] ?? 0);
        $remindAt   = $this->normalizeDateTime((string)($data['thoigian_nhac'] ?? ''));
        $status     = trim((string)($data['trangthai'] ?? Reminder::STATUS_PENDING));

        if ($reminderId <= 0 || $taskId <= 0 || $remindAt === null || !in_array($status, Reminder::VALID_STATUSES, true)) {
            $msg = 'Dữ liệu cập nhật nhắc việc không hợp lệ.';
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => $msg], 422);
                return;
            }
            $this->redirectWithFlash('error', $msg);
        }

        $ok = $this->reminderModel->update($reminderId, $userId, $taskId, $remindAt, $status);
        if (!$ok) {
            $msg = 'Không thể cập nhật nhắc việc.';
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => $msg], 400);
                return;
            }
            $this->redirectWithFlash('error', $msg);
        }

        if ($this->isAjaxRequest()) {
            $this->jsonResponse([
                'success'  => true,
                'message'  => 'Đã cập nhật nhắc việc.',
                'reminder' => $this->reminderModel->getById($reminderId, $userId),
                'counts'   => $this->reminderModel->countByStatus($userId),
            ]);
            return;
        }

        $this->redirectWithFlash('success', 'Đã cập nhật nhắc việc thành công.');
    }

    /**
     * Cập nhật nhanh trạng thái nhắc việc qua AJAX hoặc form POST (POST ?route=reminders/status).
     */
    public function updateStatus(): void
    {
        $userId = $this->getAuthenticatedUserId();
        if ($userId === null) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
                return;
            }
            header('Location: index.php?route=login');
            exit;
        }

        $data = $this->getRequestData();
        if (!$this->isValidCsrfToken($data)) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'CSRF token không hợp lệ.'], 403);
                return;
            }
            $this->redirectWithFlash('error', 'CSRF token không hợp lệ.');
        }

        $reminderId = (int)($data['nhacnho_id'] ?? 0);
        $status     = trim((string)($data['trangthai'] ?? ''));

        if ($reminderId <= 0 || !in_array($status, Reminder::VALID_STATUSES, true)) {
            $msg = 'Tham số trạng thái không hợp lệ.';
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => $msg], 422);
                return;
            }
            $this->redirectWithFlash('error', $msg);
        }

        $ok = $this->reminderModel->updateStatus($reminderId, $userId, $status);
        if (!$ok) {
            $msg = 'Không thể cập nhật trạng thái nhắc việc.';
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => $msg], 404);
                return;
            }
            $this->redirectWithFlash('error', $msg);
        }

        if ($this->isAjaxRequest()) {
            $this->jsonResponse([
                'success' => true,
                'message' => 'Đã chuyển trạng thái sang "' . $status . '".',
                'status'  => $status,
                'counts'  => $this->reminderModel->countByStatus($userId),
            ]);
            return;
        }

        $this->redirectWithFlash('success', 'Đã cập nhật trạng thái nhắc việc.');
    }

    /**
     * Xóa một nhắc việc (POST ?route=reminders/delete).
     */
    public function delete(): void
    {
        $userId = $this->getAuthenticatedUserId();
        if ($userId === null) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
                return;
            }
            header('Location: index.php?route=login');
            exit;
        }

        $data = $this->getRequestData();
        if (!$this->isValidCsrfToken($data)) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'CSRF token không hợp lệ.'], 403);
                return;
            }
            $this->redirectWithFlash('error', 'CSRF token không hợp lệ.');
        }

        $reminderId = (int)($data['nhacnho_id'] ?? 0);
        if ($reminderId <= 0) {
            $msg = 'Thiếu mã nhắc việc cần xóa.';
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => $msg], 422);
                return;
            }
            $this->redirectWithFlash('error', $msg);
        }

        $deleted = $this->reminderModel->delete($reminderId, $userId);
        if (!$deleted) {
            $msg = 'Không tìm thấy nhắc việc hoặc bạn không có quyền xóa.';
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => $msg], 404);
                return;
            }
            $this->redirectWithFlash('error', $msg);
        }

        if ($this->isAjaxRequest()) {
            $this->jsonResponse([
                'success' => true,
                'message' => 'Đã xóa nhắc việc thành công.',
                'counts'  => $this->reminderModel->countByStatus($userId),
            ]);
            return;
        }

        $this->redirectWithFlash('success', 'Đã xóa nhắc việc thành công.');
    }

    /**
     * API AJAX kiểm tra các nhắc việc đã đến giờ hoặc sắp đến trong 15 phút tới (GET ?route=reminders/due).
     */
    public function pollDue(): void
    {
        $userId = $this->getAuthenticatedUserId();
        if ($userId === null) {
            $this->jsonResponse(['success' => false, 'message' => 'Chưa đăng nhập.'], 401);
            return;
        }

        $withinMinutes = isset($_GET['minutes']) ? max(1, min(1440, (int)$_GET['minutes'])) : 15;
        $dueReminders  = $this->reminderModel->getDueByUser($userId, $withinMinutes);

        $this->jsonResponse([
            'success' => true,
            'count'   => count($dueReminders),
            'items'   => $dueReminders,
        ]);
    }
}
