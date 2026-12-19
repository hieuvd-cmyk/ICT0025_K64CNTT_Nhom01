<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

final class Router
{
    private array $webRoutes = [];
    private array $apiRoutes = [];

    public function get(string $page, array $handler): void
    {
        $this->webRoutes['GET'][$page] = $handler;
    }

    public function post(string $actionOrPage, array $handler): void
    {
        $this->webRoutes['POST'][$actionOrPage] = $handler;
    }

    public function api(string $method, string $pattern, array $handler): void
    {
        $this->apiRoutes[strtoupper($method)][] = [
            'pattern' => '#^' . trim($pattern, '/') . '$#',
            'handler' => $handler,
        ];
    }

    public function dispatchWeb(PDO $db): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($method === 'POST') {
            $key = (string)($_POST['action'] ?? $_GET['page'] ?? '');
            $handler = $this->webRoutes['POST'][$key] ?? null;
        } else {
            $defaultPage = Helpers::user() ? 'dashboard' : 'login';
            $key = (string)($_GET['page'] ?? $defaultPage);
            $handler = $this->webRoutes['GET'][$key] ?? null;
        }

        if (!$handler) {
            if ($method === 'GET' && isset($this->webRoutes['GET']['dashboard']) && Helpers::user()) {
                Response::redirect('?page=dashboard');
            }
            http_response_code(404);
            echo '404 - Trang hoặc hành động không tồn tại.';
            return;
        }

        [$controllerClass, $action] = $handler;

        // Admin chỉ làm việc ở khu quản trị; các trang công việc cá nhân dành cho người dùng thường.
        $adminAreas = [
            \App\Controllers\AdminController::class,
            \App\Controllers\AuthController::class,
            \App\Controllers\DashboardController::class,
            \App\Controllers\ProfileController::class,
        ];
        if (Helpers::isAdmin() && !in_array($controllerClass, $adminAreas, true)) {
            if ($method === 'POST') {
                Response::json(['success' => false, 'message' => 'Tài khoản quản trị không dùng chức năng này.'], 403);
            }
            Helpers::flash('Tài khoản quản trị chỉ dùng khu vực quản trị. Hãy dùng tài khoản người dùng để quản lý công việc cá nhân.');
            Response::redirect('?page=dashboard');
        }

        $controller = new $controllerClass($db);
        $controller->$action();
    }

    public function dispatchApi(PDO $db, string $method, string $path): void
    {
        $method = strtoupper($method);
        $cleanPath = trim($path, '/');

        foreach ($this->apiRoutes[$method] ?? [] as $route) {
            if (preg_match($route['pattern'], $cleanPath, $matches)) {
                array_shift($matches);
                [$controllerClass, $action] = $route['handler'];
                $controller = new $controllerClass($db);
                $controller->$action(...$matches);
                return;
            }
        }

        Response::json(['success' => false, 'message' => 'Endpoint hoặc phương thức không được hỗ trợ.'], 404);
    }
}
