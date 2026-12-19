<?php
declare(strict_types=1);

// Only trust the web server's HTTPS flag. Do not trust client-supplied X-Forwarded-Proto.
$isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header('Cross-Origin-Opener-Policy: same-origin');
header('Cross-Origin-Resource-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'");
header('Cache-Control: no-store, private');
if ($isHttps) { header('Strict-Transport-Security: max-age=31536000; includeSubDomains'); }

$configFile = dirname(__DIR__) . '/config/config.php';
$config = require $configFile;
if (!is_array($config)) {
    // Opcache của hosting đôi khi giữ bản cũ/rỗng của config.php ngay sau khi upload: xóa cache rồi nạp lại.
    if (function_exists('opcache_invalidate')) { @opcache_invalidate($configFile, true); }
    $config = @require $configFile;
}
if (!is_array($config)) {
    http_response_code(500);
    exit('Không đọc được config/config.php. Hãy kiểm tra file có kết thúc bằng "return [ ... ];" rồi tải lại trang.');
}
date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Ho_Chi_Minh');

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $path = __DIR__ . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

$db = \App\Core\Database::connect($config['db']);

// Sliding idle timeout (30 minutes) and absolute lifetime (12 hours).
// auth_version allows password/role changes and account disablement to revoke old sessions.
if (!empty($_SESSION['user']['id'])) {
    $now = time();
    $created = (int)($_SESSION['created_at'] ?? $now);
    $last = (int)($_SESSION['last_activity'] ?? $now);
    $expired = ($now - $last) > 1800 || ($now - $created) > 43200;
    $check = $db->prepare('SELECT is_active, auth_version FROM users WHERE id = ? LIMIT 1');
    $check->execute([(int)$_SESSION['user']['id']]);
    $account = $check->fetch();
    $versionChanged = !$account || (int)$account['is_active'] !== 1
        || (int)($account['auth_version'] ?? 0) !== (int)($_SESSION['auth_version'] ?? 0);
    if ($expired || $versionChanged) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $params['path'], 'domain' => $params['domain'], 'secure' => $params['secure'], 'httponly' => $params['httponly'], 'samesite' => $params['samesite'] ?? 'Lax']);
        }
        session_regenerate_id(true);
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    } else {
        $_SESSION['last_activity'] = $now;
    }
}

return $db;
