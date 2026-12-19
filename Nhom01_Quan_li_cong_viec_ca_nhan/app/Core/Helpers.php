<?php
declare(strict_types=1);

namespace App\Core;

final class Helpers
{
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrf(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function verifyCsrf(?string $token = null): bool
    {
        $provided = $token ?? ($_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        return $provided !== '' && hash_equals($_SESSION['csrf'] ?? '', (string)$provided);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    public static function flash(string $message): void
    {
        $_SESSION['flash'] = $message;
    }

    public static function pullFlash(): string
    {
        $msg = (string)($_SESSION['flash'] ?? '');
        unset($_SESSION['flash']);
        return $msg;
    }

    public static function log(string $event, string $detail = ''): void
    {
        $logDir = dirname(__DIR__, 2) . '/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        $u = self::user();
        $actor = $u ? ('user#' . (int)$u['id']) : 'Guest';
        $ipHash = defined('APP_KEY')
            ? hash_hmac('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'), APP_KEY)
            : 'unavailable';
        // Strip control characters to prevent forged log entries; avoid storing raw email/IP.
        $event = preg_replace('/[^A-Z0-9_\-]/i', '', $event) ?? 'EVENT';
        $detail = substr(str_replace(["\r", "\n", "\0"], ' ', $detail), 0, 500);
        $line = sprintf("[%s] [ip:%s] [%s] %s %s\n", date('Y-m-d H:i:s'), $ipHash, $actor, $event, $detail);
        $logFile = $logDir . '/activity.log';
        // Xoay vòng: file > 2 MB được đổi tên theo thời gian, chỉ giữ 5 bản gần nhất.
        if (is_file($logFile) && (int)@filesize($logFile) > 2 * 1024 * 1024) {
            @rename($logFile, $logDir . '/activity-' . date('Ymd-His') . '.log');
            $old = glob($logDir . '/activity-*.log') ?: [];
            rsort($old);
            foreach (array_slice($old, 5) as $f) {
                @unlink($f);
            }
        }
        file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    }
}
