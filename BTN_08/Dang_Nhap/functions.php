<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(400);
        exit('Yêu cầu không hợp lệ. Hãy tải lại trang.');
    }
}
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
function email_exists(PDO $pdo, string $email, ?int $excludeId = null): bool {
    if ($excludeId === null) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM nguoidung WHERE email = :email');
        $stmt->execute(['email' => $email]);
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM nguoidung WHERE email = :email AND nguoidung_id <> :id');
        $stmt->execute(['email' => $email, 'id' => $excludeId]);
    }
    return (int)$stmt->fetchColumn() > 0;
}
