<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Models\User;
use PDO;
use PDOException;

final class AuthController extends Controller
{
    private User $users;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->users = new User($db);
    }

    public function showLogin(): void
    {
        if (Helpers::user()) {
            $this->redirect('?page=dashboard');
        }
        $recoveryCode = $_SESSION['new_recovery_code'] ?? null;
        unset($_SESSION['new_recovery_code']);
        $this->render('auth/login', ['title' => 'Đăng nhập', 'newRecoveryCode' => $recoveryCode]);
    }

    public function login(): void
    {
        $this->requireCsrf();
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')), 'UTF-8');
        $password = (string)($_POST['password'] ?? '');
        if (strlen($email) > 190 || strlen($password) > 200) {
            Helpers::flash('Email hoặc mật khẩu chưa đúng.');
            $this->redirect('?page=login');
        }
        $ipHash = hash_hmac('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'), APP_KEY);

        // Dọn dữ liệu giới hạn đăng nhập cũ; chỉ giữ tối đa 24 giờ phục vụ bảo mật.
        $this->db->exec("DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)");

        // Giới hạn trượt: 5 lần/email + IP hoặc 30 lần/IP trong 15 phút.
        // Khi bị chặn, tính thời điểm sớm nhất có thể thử lại từ bản ghi cũ nhất
        // trong cửa sổ giới hạn (không đặt lại bộ đếm khi người dùng tiếp tục thử).
        $emailLimit = $this->db->prepare(
            "SELECT COUNT(*) AS total, MIN(UNIX_TIMESTAMP(attempted_at)) AS oldest
             FROM login_attempts
             WHERE email = ? AND ip_hash = ?
               AND attempted_at >= (NOW() - INTERVAL 15 MINUTE)"
        );
        $emailLimit->execute([$email, $ipHash]);
        $emailStats = $emailLimit->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'oldest' => null];

        $ipLimit = $this->db->prepare(
            "SELECT COUNT(*) AS total, MIN(UNIX_TIMESTAMP(attempted_at)) AS oldest
             FROM login_attempts
             WHERE ip_hash = ?
               AND attempted_at >= (NOW() - INTERVAL 15 MINUTE)"
        );
        $ipLimit->execute([$ipHash]);
        $ipStats = $ipLimit->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'oldest' => null];

        $emailBlocked = (int)$emailStats['total'] >= 5;
        $ipBlocked = (int)$ipStats['total'] >= 30;
        $blocked = $emailBlocked || $ipBlocked;

        if ($blocked) {
            $unlockAt = 0;
            if ($emailBlocked && $emailStats['oldest'] !== null) {
                $unlockAt = max($unlockAt, (int)$emailStats['oldest'] + 900);
            }
            if ($ipBlocked && $ipStats['oldest'] !== null) {
                $unlockAt = max($unlockAt, (int)$ipStats['oldest'] + 900);
            }
            $minutes = max(1, (int)ceil(max(1, $unlockAt - time()) / 60));
            Helpers::log('LOGIN_THROTTLED', 'Từ chối đăng nhập do vượt giới hạn');
            Helpers::flash('Bạn đã thử đăng nhập quá nhiều lần. Vui lòng thử lại sau khoảng ' . $minutes . ' phút.');
            $this->redirect('?page=login');
        }

        $u = $this->users->findByEmail($email);
        if ($u && (int)($u['is_active'] ?? 1) === 1 && password_verify($password, $u['password_hash'])) {
            $clearAttempts = $this->db->prepare('DELETE FROM login_attempts WHERE email=? AND ip_hash=?');
            $clearAttempts->execute([$email, $ipHash]);
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int)$u['id'],
                'name' => $u['full_name'],
                'email' => $u['email'],
                'role' => $u['role'],
                'avatar' => $u['avatar'] ?? null,
            ];
            $_SESSION['auth_version'] = (int)($u['auth_version'] ?? 0);
            $_SESSION['created_at'] = time();
            $_SESSION['last_activity'] = time();
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            Helpers::log('LOGIN', 'Đăng nhập thành công');
            $this->redirect('?page=dashboard');
        }

        $record = $this->db->prepare('INSERT INTO login_attempts (email, ip_hash) VALUES (?, ?)');
        $record->execute([$email, $ipHash]);
        Helpers::log('LOGIN_FAIL', 'Tài khoản không xác thực được');
        Helpers::flash('Email hoặc mật khẩu chưa đúng.');
        $this->redirect('?page=login');
    }


    public function showForgotPassword(): void
    {
        if (Helpers::user()) {
            $this->redirect('?page=dashboard');
        }
        $this->render('auth/forgot_password', ['title' => 'Khôi phục mật khẩu']);
    }

    public function sendResetLink(): void
    {
        // Endpoint được giữ tên cũ để không phải thay đổi luồng Router.
        $this->requireCsrf();
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')), 'UTF-8');
        $recoveryCode = strtoupper(trim((string)($_POST['recovery_code'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190
            || !preg_match('/^[A-F0-9]{24}$/', $recoveryCode)
            || strlen($password) < 12 || strlen($password) > 200 || $password !== $confirm) {
            Helpers::flash('Thông tin chưa hợp lệ. Kiểm tra email, mã khôi phục và mật khẩu (ít nhất 12 ký tự).');
            $this->redirect('?page=forgot_password');
        }

        $ipHash = hash_hmac('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'), APP_KEY);
        $limit = $this->db->prepare(
            "SELECT COUNT(*) FROM password_recovery_attempts
             WHERE (email = ? OR ip_hash = ?) AND attempted_at >= (NOW() - INTERVAL 15 MINUTE)"
        );
        $limit->execute([$email, $ipHash]);
        if ((int)$limit->fetchColumn() >= 5) {
            Helpers::flash('Bạn đã thử quá nhiều lần. Vui lòng thử lại sau 15 phút.');
            $this->redirect('?page=forgot_password');
        }

        $u = $this->users->findByEmail($email);
        $valid = $u && (int)($u['is_active'] ?? 1) === 1
            && !empty($u['recovery_code_hash'])
            && password_verify($recoveryCode, (string)$u['recovery_code_hash']);

        if (!$valid) {
            $attempt = $this->db->prepare('INSERT INTO password_recovery_attempts (email, ip_hash) VALUES (?, ?)');
            $attempt->execute([$email, $ipHash]);
            Helpers::log('PASSWORD_RECOVERY_FAIL', 'Mã khôi phục không hợp lệ');
            Helpers::flash('Email hoặc mã khôi phục không chính xác.');
            $this->redirect('?page=forgot_password');
        }

        $this->db->beginTransaction();
        try {
            // Mã khôi phục chỉ dùng một lần; khóa dòng để tránh dùng đồng thời.
            $lock = $this->db->prepare('SELECT recovery_code_hash FROM users WHERE id = ? FOR UPDATE');
            $lock->execute([(int)$u['id']]);
            $currentHash = (string)$lock->fetchColumn();
            if (!$currentHash || !password_verify($recoveryCode, $currentHash)) {
                throw new \RuntimeException('Recovery code already used');
            }
            $this->users->updatePassword((int)$u['id'], $password);
            $clear = $this->db->prepare('UPDATE users SET recovery_code_hash = NULL WHERE id = ?');
            $clear->execute([(int)$u['id']]);
            $this->db->commit();
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            Helpers::flash('Không thể khôi phục mật khẩu lúc này. Vui lòng thử lại.');
            $this->redirect('?page=forgot_password');
        }

        Helpers::log('PASSWORD_RECOVERY_SUCCESS', 'Đặt lại mật khẩu bằng mã khôi phục');
        Helpers::flash('Đổi mật khẩu thành công. Hãy đăng nhập bằng mật khẩu mới.');
        $this->redirect('?page=login');
    }

    public function showRegister(): void
    {
        if (Helpers::user()) {
            $this->redirect('?page=dashboard');
        }
        $this->render('auth/register', ['title' => 'Đăng ký']);
    }

    public function register(): void
    {
        $this->requireCsrf();
        $name = trim((string)($_POST['full_name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        if (strlen($email) > 190 || strlen($password) > 200) {
            Helpers::flash('Email hoặc mật khẩu chưa đúng.');
            $this->redirect('?page=login');
        }

        $email = mb_strtolower($email, 'UTF-8');
        if ($name === '' || mb_strlen($name, 'UTF-8') > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12 || strlen($password) > 200) {
            Helpers::flash('Vui lòng nhập họ tên, email hợp lệ và mật khẩu từ 12 đến 200 ký tự.');
            $this->redirect('?page=register');
        }

        try {
            $userId = $this->users->create($name, $email, $password, 2);
            $recoveryCode = strtoupper(bin2hex(random_bytes(12)));
            $this->users->setRecoveryCode($userId, $recoveryCode);
            $_SESSION['new_recovery_code'] = $recoveryCode;
            Helpers::log('REGISTER', 'Tạo tài khoản mới');
            Helpers::flash('Đăng ký thành công. Hãy lưu mã khôi phục được hiển thị bên dưới trước khi đăng nhập.');
            $this->redirect('?page=login');
        } catch (PDOException $e) {
            Helpers::flash('Email đã được sử dụng hoặc dữ liệu không hợp lệ.');
            $this->redirect('?page=register');
        }
    }

    public function logout(): void
    {
        $this->requireCsrf();
        Helpers::log('LOGOUT', 'Đăng xuất');
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $params['path'], 'domain' => $params['domain'], 'secure' => $params['secure'], 'httponly' => $params['httponly'], 'samesite' => $params['samesite'] ?? 'Lax']);
        }
        session_destroy();
        session_start();
        session_regenerate_id(true);
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        $this->redirect('?page=login');
    }
}
