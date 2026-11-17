<?php
// File dùng chung: khởi tạo session, lưu/đọc tài khoản từ JSON và các hàm hỗ trợ.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DATA_DIR', __DIR__ . '/data');
define('USER_FILE', DATA_DIR . '/users.json');

if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0755, true);
}
if (!file_exists(USER_FILE)) {
    file_put_contents(USER_FILE, "[]", LOCK_EX);
}

function doc_tai_khoan(): array {
    $json = file_get_contents(USER_FILE);
    $users = json_decode($json ?: '[]', true);
    return is_array($users) ? $users : [];
}

function luu_tai_khoan(array $users): bool {
    $json = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(USER_FILE, $json, LOCK_EX) !== false;
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function tao_csrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function kiem_tra_csrf(): bool {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

function nguoi_dung_hien_tai(): ?array {
    if (empty($_SESSION['user_email'])) {
        return null;
    }
    foreach (doc_tai_khoan() as $user) {
        if (($user['email'] ?? '') === $_SESSION['user_email']) {
            return $user;
        }
    }
    return null;
}

function bat_buoc_dang_nhap(): void {
    if (!nguoi_dung_hien_tai()) {
        header('Location: Dang_nhap.php');
        exit;
    }
}
