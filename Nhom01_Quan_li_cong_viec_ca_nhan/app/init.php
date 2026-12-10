<?php
declare(strict_types=1);
session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');
require_once __DIR__ . '/../config/config.php';

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit("Không kết nối được CSDL. Hãy import database/quanly_congviec.sql và kiểm tra config/config.php.");
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('CSRF token không hợp lệ.'); } }
function user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!user()) { header('Location: ?page=login'); exit; } }
function is_admin(): bool { return (user()['role'] ?? '') === 'admin'; }
function flash(string $m): void { $_SESSION['flash'] = $m; }
function go(string $url = '?page=tasks'): never { header('Location: ' . $url); exit; }

function owned_task(PDO $pdo, int $id): ?array {
    $sql = "SELECT * FROM tasks WHERE id=?" . (is_admin() ? '' : ' AND user_id=?');
    $st = $pdo->prepare($sql);
    $st->execute(is_admin() ? [$id] : [$id, user()['id']]);
    return $st->fetch() ?: null;
}

function write_log(string $event, string $detail = ''): void {
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    $u = user();
    $actor = $u ? ($u['email'] . ' (#' . $u['id'] . ')') : 'Guest';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $line = sprintf("[%s] [%s] [%s] %s %s\n", date('Y-m-d H:i:s'), $ip, $actor, $event, $detail);
    file_put_contents($logDir . '/activity.log', $line, FILE_APPEND | LOCK_EX);
}

// Hàm dùng chung cho các mô-đun A6.
require_once __DIR__ . '/a6_helper.php';
