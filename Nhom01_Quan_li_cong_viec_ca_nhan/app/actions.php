<?php
declare(strict_types=1);

// Bộ nạp các bộ xử lý chức năng. Giữ file này để tương thích cấu trúc cũ.
foreach (['auth.php', 'profile.php', 'tasks.php', 'data.php', 'admin.php', 'projects.php', 'labels.php', 'task_labels.php'] as $module) {
    require_once __DIR__ . '/actions/' . $module;
}
