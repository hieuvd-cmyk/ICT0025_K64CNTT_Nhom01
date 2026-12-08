<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/init.php';

$page = $_GET['page'] ?? (user() ? 'tasks' : 'login');
$action = $_POST['action'] ?? '';

require_once __DIR__ . '/../app/actions.php';
require_once __DIR__ . '/../app/layout.php';
include __DIR__ . '/../app/views.php';