<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

abstract class Controller
{
    public function __construct(protected PDO $db)
    {
    }

    protected function render(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        $data['flash'] = $data['flash'] ?? Helpers::pullFlash();
        $data['currentUser'] = Helpers::user();
        $data['isAdmin'] = Helpers::isAdmin();
        $data['csrf'] = Helpers::csrf();

        extract($data, EXTR_SKIP);

        $viewPath = dirname(__DIR__) . '/Views/' . ltrim($view, '/') . '.php';
        if (!is_file($viewPath)) {
            http_response_code(500);
            exit('Không tìm thấy view: ' . Helpers::e($view));
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        if ($layout !== null) {
            $layoutPath = dirname(__DIR__) . '/Views/' . ltrim($layout, '/') . '.php';
            if (is_file($layoutPath)) {
                require $layoutPath;
                return;
            }
        }
        echo $content;
    }

    protected function json(array $payload, int $status = 200): never
    {
        Response::json($payload, $status);
    }

    protected function redirect(string $url): never
    {
        Response::redirect($url);
    }

    protected function requireAuth(): array
    {
        $user = Helpers::user();
        if (!$user) {
            $this->redirect('?page=login');
        }
        return $user;
    }

    protected function requireAdmin(): array
    {
        $user = $this->requireAuth();
        if (!Helpers::isAdmin()) {
            http_response_code(403);
            exit('Chỉ Admin mới có quyền truy cập chức năng này.');
        }
        return $user;
    }

    protected function requireCsrf(): void
    {
        if (!Helpers::verifyCsrf()) {
            http_response_code(403);
            exit('CSRF token không hợp lệ.');
        }
    }
}
