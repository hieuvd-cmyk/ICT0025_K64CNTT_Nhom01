<?php
declare(strict_types=1);

use App\Controllers\ApiTaskController;
use App\Core\Router;

return static function (Router $router): void {
    $router->api('GET', 'tasks', [ApiTaskController::class, 'index']);
    $router->api('GET', 'tasks/(\d+)', [ApiTaskController::class, 'show']);
    $router->api('POST', 'tasks', [ApiTaskController::class, 'store']);
    $router->api('PUT', 'tasks/(\d+)', [ApiTaskController::class, 'update']);
    $router->api('PATCH', 'tasks/(\d+)', [ApiTaskController::class, 'update']);
    $router->api('DELETE', 'tasks/(\d+)', [ApiTaskController::class, 'destroy']);
};
