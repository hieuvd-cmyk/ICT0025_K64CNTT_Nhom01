<?php
// Bang khai bao duong dan (routes) cho ung dung

return [
    // Auth
    'login' => ['controller' => 'AuthController', 'action' => 'login', 'method' => ['GET', 'POST']],
    'register' => ['controller' => 'AuthController', 'action' => 'register', 'method' => ['GET', 'POST']],
    'logout' => ['controller' => 'AuthController', 'action' => 'logout', 'method' => ['GET', 'POST']],
    'profile' => ['controller' => 'AuthController', 'action' => 'profile', 'method' => ['GET', 'POST']],

    // Dashboard & Reminders
    'dashboard' => ['controller' => 'DashboardController', 'action' => 'index', 'method' => ['GET']],
    'reminders' => ['controller' => 'ReminderController', 'action' => 'index', 'method' => ['GET']],

    // Tasks (Phan he cua Mai Lan)
    'tasks' => ['controller' => 'TaskController', 'action' => 'index', 'method' => ['GET']],
    'tasks/create' => ['controller' => 'TaskController', 'action' => 'create', 'method' => ['GET']],
    'tasks/store' => ['controller' => 'TaskController', 'action' => 'store', 'method' => ['POST']],
    'tasks/detail' => ['controller' => 'TaskController', 'action' => 'detail', 'method' => ['GET']],
    'tasks/edit' => ['controller' => 'TaskController', 'action' => 'edit', 'method' => ['GET']],
    'tasks/update' => ['controller' => 'TaskController', 'action' => 'update', 'method' => ['POST']],
    'tasks/status' => ['controller' => 'TaskController', 'action' => 'updateStatus', 'method' => ['POST']],
    'tasks/delete' => ['controller' => 'TaskController', 'action' => 'delete', 'method' => ['POST']],

    // Projects & Tags
    'projects' => ['controller' => 'ProjectController', 'action' => 'index', 'method' => ['GET']],
    'projects/create' => ['controller' => 'ProjectController', 'action' => 'create', 'method' => ['GET', 'POST']],
    'projects/edit' => ['controller' => 'ProjectController', 'action' => 'edit', 'method' => ['GET', 'POST']],
    'tags' => ['controller' => 'TagController', 'action' => 'index', 'method' => ['GET', 'POST']],
];