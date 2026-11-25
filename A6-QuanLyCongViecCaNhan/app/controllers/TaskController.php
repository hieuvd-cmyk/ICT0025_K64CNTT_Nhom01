<?php
// Controller xu ly cac chuc nang quan ly cong viec

require_once __DIR__ . '/../models/Task.php';

class TaskController
{
    private Task $taskModel;

    public function __construct(?Task $taskModel = null)
    {
        $this->ensureSessionStarted();
        $this->taskModel = $taskModel ?? new Task();
    }

    /**
     * Hien thi danh sach cong viec va bo loc
     */
    public function index(): void
    {
        $userId = $this->requireAuthenticatedUser();

        $filters = [
            'status' => trim((string)($_GET['status'] ?? '')),
            'priority' => trim((string)($_GET['priority'] ?? '')),
            'project_id' => trim((string)($_GET['project_id'] ?? '')),
            'tag_id' => trim((string)($_GET['tag_id'] ?? '')),
            'search' => trim((string)($_GET['search'] ?? '')),
            'sort' => trim((string)($_GET['sort'] ?? 'created_desc')),
        ];

        $tasks = $this->taskModel->getAllByUser($userId, $filters);
        $statusCounts = $this->taskModel->countByStatus($userId);
        $projects = $this->taskModel->getProjectsByUser($userId);
        $tags = $this->taskModel->getTagsByUser($userId);
        $csrfToken = $this->getCsrfToken();

        $flashSuccess = $_SESSION['flash_success'] ?? null;
        $flashError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->renderView('tasks/index', compact(
            'tasks',
            'filters',
            'statusCounts',
            'projects',
            'tags',
            'csrfToken',
            'flashSuccess',
            'flashError'
        ));
    }

    /**
     * Hien thi form tao moi cong viec
     */
    public function create(): void
    {
        $userId = $this->requireAuthenticatedUser();

        $projects = $this->taskModel->getProjectsByUser($userId);
        $tags = $this->taskModel->getTagsByUser($userId);
        $csrfToken = $this->getCsrfToken();

        $errors = $_SESSION['form_errors'] ?? [];
        $old = $_SESSION['form_old'] ?? [
            'title' => '',
            'description' => '',
            'status' => 'pending',
            'priority' => 'medium',
            'project_id' => '',
            'due_date' => '',
            'tag_ids' => [],
        ];
        unset($_SESSION['form_errors'], $_SESSION['form_old']);

        $this->renderView('tasks/create', compact('projects', 'tags', 'csrfToken', 'errors', 'old'));
    }

    /**
     * Luu cong viec moi
     */
    public function store(): void
    {
        $userId = $this->requireAuthenticatedUser();
        $payload = $this->readRequestData();

        if (!$this->isValidCsrfToken($payload)) {
            $this->handleErrorResponse('Phien lam viec khong hop le (CSRF token). Vui long tai lai trang.', 'index.php?route=tasks/create', 403);
            return;
        }

        [$cleanData, $errors] = $this->validateTaskInput($payload);
        if (!empty($errors)) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'Du lieu chua hop le.', 'errors' => $errors], 422);
                return;
            }
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_old'] = $cleanData;
            header('Location: index.php?route=tasks/create');
            exit;
        }

        $cleanData['user_id'] = $userId;

        try {
            $newId = $this->taskModel->create($cleanData);
            $task = $this->taskModel->findByIdAndUser($newId, $userId);

            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => true, 'message' => 'Them cong viec thanh cong.', 'data' => $task], 201);
                return;
            }

            $_SESSION['flash_success'] = 'Them cong viec moi thanh cong.';
            header('Location: index.php?route=tasks');
            exit;
        } catch (Throwable $e) {
            error_log('Create task error: ' . $e->getMessage());
            $this->handleErrorResponse('Khong the tao cong viec luc nay.', 'index.php?route=tasks/create', 500);
        }
    }

    /**
     * Xem chi tiet cong viec
     */
    public function detail(): void
    {
        $userId = $this->requireAuthenticatedUser();
        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['flash_error'] = 'ID cong viec khong hop le.';
            header('Location: index.php?route=tasks');
            exit;
        }

        $task = $this->taskModel->findByIdAndUser($id, $userId);
        if (!$task) {
            $_SESSION['flash_error'] = 'Khong tim thay cong viec.';
            header('Location: index.php?route=tasks');
            exit;
        }

        $csrfToken = $this->getCsrfToken();
        $this->renderView('tasks/detail', compact('task', 'csrfToken'));
    }

    /**
     * Hien thi form chinh sua cong viec
     */
    public function edit(): void
    {
        $userId = $this->requireAuthenticatedUser();
        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['flash_error'] = 'ID cong viec khong hop le.';
            header('Location: index.php?route=tasks');
            exit;
        }

        $task = $this->taskModel->findByIdAndUser($id, $userId);
        if (!$task) {
            $_SESSION['flash_error'] = 'Khong tim thay cong viec can sua.';
            header('Location: index.php?route=tasks');
            exit;
        }

        $projects = $this->taskModel->getProjectsByUser($userId);
        $tags = $this->taskModel->getTagsByUser($userId);
        $csrfToken = $this->getCsrfToken();

        $selectedTagIds = array_map(fn($t) => (int)$t['id'], $task['tags'] ?? []);
        $errors = $_SESSION['form_errors'] ?? [];
        $old = $_SESSION['form_old'] ?? [
            'title' => $task['title'],
            'description' => $task['description'] ?? '',
            'status' => $task['status'],
            'priority' => $task['priority'],
            'project_id' => $task['project_id'] ?? '',
            'due_date' => $task['due_date'] ?? '',
            'tag_ids' => $selectedTagIds,
        ];
        unset($_SESSION['form_errors'], $_SESSION['form_old']);

        $this->renderView('tasks/edit', compact('task', 'projects', 'tags', 'csrfToken', 'errors', 'old'));
    }

    /**
     * Cap nhat cong viec
     */
    public function update(): void
    {
        $userId = $this->requireAuthenticatedUser();
        $payload = $this->readRequestData();
        $id = (int)($payload['id'] ?? $_GET['id'] ?? 0);

        if ($id <= 0) {
            $this->handleErrorResponse('ID cong viec khong hop le.', 'index.php?route=tasks', 400);
            return;
        }

        if (!$this->isValidCsrfToken($payload)) {
            $this->handleErrorResponse('Phien lam viec khong hop le (CSRF token).', "index.php?route=tasks/edit&id={$id}", 403);
            return;
        }

        [$cleanData, $errors] = $this->validateTaskInput($payload);
        if (!empty($errors)) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'Du lieu chua hop le.', 'errors' => $errors], 422);
                return;
            }
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_old'] = $cleanData;
            header("Location: index.php?route=tasks/edit&id={$id}");
            exit;
        }

        try {
            $ok = $this->taskModel->updateByIdAndUser($id, $userId, $cleanData);
            if (!$ok) {
                $this->handleErrorResponse('Khong tim thay cong viec de cap nhat.', 'index.php?route=tasks', 404);
                return;
            }

            $updatedTask = $this->taskModel->findByIdAndUser($id, $userId);
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => true, 'message' => 'Cap nhat cong viec thanh cong.', 'data' => $updatedTask]);
                return;
            }

            $_SESSION['flash_success'] = 'Cap nhat cong viec thanh cong.';
            header("Location: index.php?route=tasks/detail&id={$id}");
            exit;
        } catch (Throwable $e) {
            error_log('Update task error: ' . $e->getMessage());
            $this->handleErrorResponse('Khong the cap nhat cong viec.', "index.php?route=tasks/edit&id={$id}", 500);
        }
    }

    /**
     * Cap nhat nhanh trang thai (dung cho form hoac AJAX)
     */
    public function updateStatus(): void
    {
        $userId = $this->requireAuthenticatedUser();
        $payload = $this->readRequestData();
        $id = (int)($payload['id'] ?? $_GET['id'] ?? 0);
        $status = trim((string)($payload['status'] ?? ''));

        if (!$this->isValidCsrfToken($payload)) {
            $this->handleErrorResponse('CSRF token khong hop le.', 'index.php?route=tasks', 403);
            return;
        }

        if ($id <= 0 || !in_array($status, ['pending', 'in_progress', 'completed', 'cancelled'], true)) {
            $this->handleErrorResponse('Tham so trang thai hoac ID khong hop le.', 'index.php?route=tasks', 400);
            return;
        }

        $ok = $this->taskModel->updateStatus($id, $userId, $status);
        $counts = $this->taskModel->countByStatus($userId);

        if ($this->isAjaxRequest()) {
            $this->jsonResponse([
                'success' => $ok,
                'message' => $ok ? 'Da cap nhat trang thai.' : 'Khong cap nhat duoc trang thai.',
                'status' => $status,
                'counts' => $counts,
            ], $ok ? 200 : 404);
            return;
        }

        $_SESSION[$ok ? 'flash_success' : 'flash_error'] = $ok
            ? 'Da cap nhat trang thai cong viec.'
            : 'Khong tim thay cong viec de cap nhat trang thai.';
        header('Location: index.php?route=tasks');
        exit;
    }

    /**
     * Xoa cong viec
     */
    public function delete(): void
    {
        $userId = $this->requireAuthenticatedUser();
        $payload = $this->readRequestData();
        $id = (int)($payload['id'] ?? $_GET['id'] ?? 0);

        if (!$this->isValidCsrfToken($payload)) {
            $this->handleErrorResponse('CSRF token khong hop le.', 'index.php?route=tasks', 403);
            return;
        }

        if ($id <= 0) {
            $this->handleErrorResponse('ID cong viec khong hop le.', 'index.php?route=tasks', 400);
            return;
        }

        try {
            $deleted = $this->taskModel->deleteByIdAndUser($id, $userId);
            if ($this->isAjaxRequest()) {
                $this->jsonResponse([
                    'success' => $deleted,
                    'message' => $deleted ? 'Da xoa cong viec.' : 'Khong tim thay cong viec de xoa.',
                ], $deleted ? 200 : 404);
                return;
            }

            $_SESSION[$deleted ? 'flash_success' : 'flash_error'] = $deleted
                ? 'Da xoa cong viec thanh cong.'
                : 'Khong tim thay cong viec can xoa.';
            header('Location: index.php?route=tasks');
            exit;
        } catch (Throwable $e) {
            error_log('Delete task error: ' . $e->getMessage());
            $this->handleErrorResponse('Loi khi xoa cong viec.', 'index.php?route=tasks', 500);
        }
    }

    private function validateTaskInput(array $input): array
    {
        $title = trim((string)($input['title'] ?? ''));
        $description = trim((string)($input['description'] ?? ''));
        $status = trim((string)($input['status'] ?? 'pending'));
        $priority = trim((string)($input['priority'] ?? 'medium'));
        $projectId = isset($input['project_id']) && $input['project_id'] !== '' ? (int)$input['project_id'] : null;
        $dueDate = trim((string)($input['due_date'] ?? ''));
        $tagIds = isset($input['tag_ids']) && is_array($input['tag_ids']) ? $input['tag_ids'] : [];

        $errors = [];

        if ($title === '') {
            $errors['title'] = 'Tieu de cong viec khong duoc de trong.';
        } elseif (mb_strlen($title) > 255) {
            $errors['title'] = 'Tieu de cong viec toi da 255 ky tu.';
        }

        if (!in_array($status, ['pending', 'in_progress', 'completed', 'cancelled'], true)) {
            $errors['status'] = 'Trang thai cong viec khong hop le.';
        }

        if (!in_array($priority, ['low', 'medium', 'high', 'urgent'], true)) {
            $errors['priority'] = 'Muc do uu tien khong hop le.';
        }

        $normalizedDueDate = null;
        if ($dueDate !== '') {
            $dt = DateTime::createFromFormat('Y-m-d', $dueDate) ?: DateTime::createFromFormat('Y-m-d\TH:i', $dueDate);
            if (!$dt) {
                $errors['due_date'] = 'Ngay het han khong dung dinh dang.';
            } else {
                $normalizedDueDate = $dueDate;
            }
        }

        $clean = [
            'title' => $title,
            'description' => $description !== '' ? $description : null,
            'status' => $status,
            'priority' => $priority,
            'project_id' => $projectId,
            'due_date' => $normalizedDueDate,
            'tag_ids' => $tagIds,
        ];

        return [$clean, $errors];
    }

    private function ensureSessionStarted(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function requireAuthenticatedUser(): int
    {
        $userId = (int)($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);
        if ($userId <= 0) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'Chua dang nhap.'], 401);
            }
            $_SESSION['flash_error'] = 'Vui long dang nhap de quan ly cong viec.';
            header('Location: index.php?route=login');
            exit;
        }
        return $userId;
    }

    private function getCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string)$_SESSION['csrf_token'];
    }

    private function isValidCsrfToken(?array $jsonPayload = null): bool
    {
        $sessionToken = (string)($_SESSION['csrf_token'] ?? '');
        $requestToken = (string)(
            $_POST['csrf_token']
            ?? $_SERVER['HTTP_X_CSRF_TOKEN']
            ?? ($jsonPayload['csrf_token'] ?? '')
        );
        return $sessionToken !== '' && hash_equals($sessionToken, $requestToken);
    }

    private function isAjaxRequest(): bool
    {
        $xrw = strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));
        $accept = strtolower((string)($_SERVER['HTTP_ACCEPT'] ?? ''));
        return $xrw === 'xmlhttprequest' || str_contains($accept, 'application/json');
    }

    private function readRequestData(): array
    {
        $contentType = strtolower((string)($_SERVER['CONTENT_TYPE'] ?? ''));
        $data = $_POST;

        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input');
            $decoded = json_decode((string)$raw, true);
            if (is_array($decoded)) {
                $data = array_merge($data, $decoded);
            }
        }

        return $data;
    }

    private function handleErrorResponse(string $message, string $redirectUrl, int $statusCode = 400): void
    {
        if ($this->isAjaxRequest()) {
            $this->jsonResponse(['success' => false, 'message' => $message], $statusCode);
            return;
        }
        http_response_code($statusCode);
        $_SESSION['flash_error'] = $message;
        header('Location: ' . $redirectUrl);
        exit;
    }

    private function jsonResponse(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function renderView(string $viewName, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = __DIR__ . '/../views/' . $viewName . '.php';
        if (!file_exists($viewPath)) {
            http_response_code(404);
            echo 'Khong tim thay giao dien: ' . htmlspecialchars($viewName, ENT_QUOTES, 'UTF-8');
            return;
        }
        require $viewPath;
    }
}