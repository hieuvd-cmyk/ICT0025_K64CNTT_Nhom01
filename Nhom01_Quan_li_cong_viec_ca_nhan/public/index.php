<?php
declare(strict_types=1);

$db = require dirname(__DIR__) . '/app/bootstrap.php';

$router = new \App\Core\Router();
$registerWebRoutes = require dirname(__DIR__) . '/routes/web.php';
$registerWebRoutes($router);

$router->dispatchWeb($db);
