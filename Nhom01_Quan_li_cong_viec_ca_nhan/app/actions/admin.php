<?php
declare(strict_types=1);

if (user() && $page === 'users' && !is_admin()) {
    http_response_code(403);
    exit('Chỉ Admin được truy cập.');
}