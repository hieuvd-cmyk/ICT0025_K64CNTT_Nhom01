<?php
declare(strict_types=1);

$db = require dirname(__DIR__) . '/app/bootstrap.php';

$router = new \App\Core\Router();
$registerApiRoutes = require dirname(__DIR__) . '/routes/api.php';
$registerApiRoutes($router);

$path = (string)($_GET['path'] ?? '');
$router->dispatchApi($db, $_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
