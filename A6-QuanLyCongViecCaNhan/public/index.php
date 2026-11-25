<?php
// Diem khoi chay chinh (Front Controller) cua ung dung

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$appConfigPath = __DIR__ . '/../config/app.php';
if (file_exists($appConfigPath)) {
    require_once $appConfigPath;
}

require_once __DIR__ . '/../config/database.php';

$routes = require __DIR__ . '/../routes/web.php';
$requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

$routeKey = trim((string)($_GET['route'] ?? ''), '/');

if ($routeKey === '' && !empty($_GET['controller'])) {
    $ctrlShort = strtolower(preg_replace('/Controller$/i', '', trim((string)$_GET['controller'])));
    $act = trim((string)($_GET['action'] ?? 'index'));

    $aliasMap = [
        'task:index' => 'tasks',
        'task:create' => 'tasks/create',
        'task:store' => 'tasks/store',
        'task:detail' => 'tasks/detail',
        'task:edit' => 'tasks/edit',
        'task:update' => 'tasks/update',
        'task:updatestatus' => 'tasks/status',
        'task:delete' => 'tasks/delete',
        'dashboard:index' => 'dashboard',
        'reminder:index' => 'reminders',
        'project:index' => 'projects',
        'tag:index' => 'tags',
    ];

    $lookup = $ctrlShort . ':' . strtolower($act);
    $routeKey = $aliasMap[$lookup] ?? ($ctrlShort . '/' . $act);
}

if ($routeKey === '') {
    $isLoggedIn = !empty($_SESSION['user_id']) || !empty($_SESSION['user']['id']);
    $routeKey = $isLoggedIn ? 'tasks' : 'login';
}

if (!isset($routes[$routeKey])) {
    http_response_code(404);
    echo '404 - Khong tim thay trang yeu cau.';
    exit;
}

$routeInfo = $routes[$routeKey];
$allowedMethods = $routeInfo['method'] ?? ['GET'];
if (!in_array($requestMethod, $allowedMethods, true)) {
    http_response_code(405);
    echo '405 - Phuong thuc khong duoc phep.';
    exit;
}

$controllerName = $routeInfo['controller'];
$actionName = $routeInfo['action'];
$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(500);
    echo 'Khong tim thay controller: ' . htmlspecialchars($controllerName, ENT_QUOTES, 'UTF-8');
    exit;
}

require_once $controllerFile;

if (!class_exists($controllerName)) {
    http_response_code(500);
    echo 'Class khong ton tai: ' . htmlspecialchars($controllerName, ENT_QUOTES, 'UTF-8');
    exit;
}

$controllerInstance = new $controllerName();

if (!method_exists($controllerInstance, $actionName)) {
    http_response_code(404);
    echo 'Khong tim thay action: ' . htmlspecialchars($actionName, ENT_QUOTES, 'UTF-8');
    exit;
}

$controllerInstance->$actionName();