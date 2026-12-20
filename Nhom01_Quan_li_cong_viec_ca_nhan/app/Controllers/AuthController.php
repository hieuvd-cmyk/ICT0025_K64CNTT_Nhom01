<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Core\Mailer;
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
        $this->render('auth/login', ['title' => 'Đăng nhập']);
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

    private function ensureResetTable(): void
    {
        $this->db->exec(
            "CREATE TABLE IF NOT EXISTS password_resets (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                user_id INT NOT NULL,
                email VARCHAR(190) NOT NULL,
                token_hash CHAR(64) NOT NULL,
                ip_hash CHAR(64) NOT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                expires_at DATETIME NOT NULL,
                used_at DATETIME NULL,
                attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
                PRIMARY KEY (id),
                KEY idx_password_resets_email_time (email, created_at),
                KEY idx_password_resets_ip_time (ip_hash, created_at),
                KEY idx_password_resets_user (user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }

    private function otpHash(int $userId, string $otp): string
    {
        return hash_hmac('sha256', $userId . ':' . $otp, APP_KEY);
    }

    /** Bước 1: nhập email, hệ thống gửi OTP 6 số qua email (hiệu lực 10 phút). */
    public function sendResetLink(): void
    {
        $this->requireCsrf();
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')), 'UTF-8');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            Helpers::flash('Vui lòng nhập email hợp lệ.');
            $this->redirect('?page=forgot_password');
        }
        if (!Mailer::isConfigured()) {
            Helpers::flash('Hệ thống chưa cấu hình gửi email (config/mail.local.php) nên chưa thể gửi OTP.');
            $this->redirect('?page=forgot_password');
        }

        $this->ensureResetTable();
        $ipHash = hash_hmac('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'), APP_KEY);

        // Giới hạn: 3 lần/email và 10 lần/IP trong 15 phút.
        $byEmail = $this->db->prepare("SELECT COUNT(*) FROM password_resets WHERE email = ? AND created_at >= (NOW() - INTERVAL 15 MINUTE)");
        $byEmail->execute([$email]);
        $byIp = $this->db->prepare("SELECT COUNT(*) FROM password_resets WHERE ip_hash = ? AND created_at >= (NOW() - INTERVAL 15 MINUTE)");
        $byIp->execute([$ipHash]);
        if ((int)$byEmail->fetchColumn() >= 3 || (int)$byIp->fetchColumn() >= 10) {
            Helpers::flash('Bạn yêu cầu OTP quá nhiều lần. Vui lòng thử lại sau 15 phút.');
            $this->redirect('?page=forgot_password');
        }

        $_SESSION['reset_email'] = $email;
        $u = $this->users->findByEmail($email);
        $maskedEmail = substr($email, 0, 2) . '***' . substr($email, (int)strrpos($email, '@'));
        if (!$u) {
            Helpers::log('PASSWORD_OTP_SKIP', 'Khong tim thay tai khoan voi email ' . $maskedEmail);
        } elseif ((int)($u['is_active'] ?? 1) !== 1) {
            Helpers::log('PASSWORD_OTP_SKIP', 'Tai khoan bi khoa (is_active=0): ' . $maskedEmail);
        }

        if ($u && (int)($u['is_active'] ?? 1) === 1) {
            $userId = (int)$u['id'];
            $otp = '';
            $insertedId = 0;
            for ($i = 0; $i < 5 && $insertedId === 0; $i++) {
                $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                try {
                    $ins = $this->db->prepare(
                        'INSERT INTO password_resets (user_id, email, token_hash, ip_hash, expires_at)
                         VALUES (?, ?, ?, ?, (NOW() + INTERVAL 10 MINUTE))'
                    );
                    $ins->execute([$userId, $email, $this->otpHash($userId, $otp), $ipHash]);
                    $insertedId = (int)$this->db->lastInsertId();
                } catch (PDOException $e) {
                    $insertedId = 0; // trùng token_hash (hiếm) -> thử mã khác
                }
            }

            $sent = false;
            if ($insertedId === 0) {
                Helpers::log('PASSWORD_OTP_SKIP', 'Khong luu duoc OTP vao password_resets cho ' . $maskedEmail);
            }
            if ($insertedId > 0) {
                // Vô hiệu hóa các OTP cũ chưa dùng của tài khoản này.
                $old = $this->db->prepare('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL AND id <> ?');
                $old->execute([$userId, $insertedId]);

                $name = htmlspecialchars((string)($u['full_name'] ?? 'bạn'), ENT_QUOTES, 'UTF-8');
                $html = '<div style="font-family:Arial,sans-serif;max-width:520px;margin:auto;border:1px solid #e2e8f0;border-radius:10px;padding:20px;">'
                    . '<h2 style="color:#635bdb;margin-top:0;">Mã OTP đặt lại mật khẩu TaskFlow</h2>'
                    . '<p>Xin chào <strong>' . $name . '</strong>,</p>'
                    . '<p>Mã OTP của bạn là:</p>'
                    . '<p style="font-size:32px;font-weight:bold;letter-spacing:8px;margin:12px 0;">' . $otp . '</p>'
                    . '<p>Mã có hiệu lực trong <strong>10 phút</strong> và chỉ dùng được một lần. Không chia sẻ mã này cho bất kỳ ai.</p>'
                    . '<p style="color:#64748b;font-size:13px;">Nếu bạn không yêu cầu, hãy bỏ qua email này.</p></div>';
                try {
                    $sent = Mailer::send($email, (string)($u['full_name'] ?? ''), 'Mã xác nhận đặt lại mật khẩu TaskFlow', $html);
                } catch (\Throwable $e) {
                    $sent = false;
                    Mailer::$lastError = 'Exception: ' . $e->getMessage();
                }
                if (!$sent) {
                    $del = $this->db->prepare('DELETE FROM password_resets WHERE id = ?');
                    $del->execute([$insertedId]);
                    Helpers::log('PASSWORD_OTP_MAIL_FAIL', 'Khong gui duoc OTP toi ' . $maskedEmail . ' | ' . Mailer::$lastError);
                    Helpers::flash('Không gửi được email OTP. Vui lòng kiểm tra cấu hình email (xem logs/activity.log) hoặc thử lại sau.');
                    $this->redirect('?page=forgot_password');
                }
                Helpers::log('PASSWORD_OTP_SENT', 'SMTP da nhan OTP gui toi ' . $maskedEmail);
            }
        }

        // Thông báo chung để không lộ email nào đã đăng ký.
        Helpers::flash('Nếu email tồn tại trong hệ thống, mã OTP gồm 6 chữ số đã được gửi. Mã có hiệu lực 10 phút.');
        $this->redirect('?page=verify_reset_otp');
    }

    public function showVerifyResetOtp(): void
    {
        if (Helpers::user()) {
            $this->redirect('?page=dashboard');
        }
        $this->render('auth/reset_password', [
            'title' => 'Xác minh OTP',
            'email' => (string)($_SESSION['reset_email'] ?? ''),
        ]);
    }

    /** Bước 2: nhập email + OTP + mật khẩu mới. */
    public function verifyResetOtp(): void
    {
        $this->requireCsrf();
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')), 'UTF-8');
        $otp = trim((string)($_POST['otp'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190
            || !preg_match('/^[0-9]{6}$/', $otp)
            || strlen($password) < 8 || strlen($password) > 200 || $password !== $confirm) {
            Helpers::flash('Thông tin chưa hợp lệ. Kiểm tra email, mã OTP 6 số và mật khẩu mới (ít nhất 8 ký tự, nhập lại trùng khớp).');
            $this->redirect('?page=verify_reset_otp');
        }

        $this->ensureResetTable();
        $u = $this->users->findByEmail($email);
        $fail = static function (AuthController $c): never {
            Helpers::flash('Mã OTP không đúng hoặc đã hết hạn. Hãy yêu cầu mã mới nếu cần.');
            $c->redirectTo('?page=verify_reset_otp');
        };

        if (!$u || (int)($u['is_active'] ?? 1) !== 1) {
            $fail($this);
        }
        $userId = (int)$u['id'];

        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare(
                'SELECT id, token_hash, attempts FROM password_resets
                 WHERE user_id = ? AND used_at IS NULL AND expires_at > NOW()
                 ORDER BY id DESC LIMIT 1 FOR UPDATE'
            );
            $st->execute([$userId]);
            $row = $st->fetch(PDO::FETCH_ASSOC);

            if (!$row || (int)$row['attempts'] >= 5) {
                $this->db->commit();
                Helpers::log('PASSWORD_OTP_FAIL', 'Không có OTP hợp lệ hoặc quá số lần thử');
                $fail($this);
            }

            if (!hash_equals((string)$row['token_hash'], $this->otpHash($userId, $otp))) {
                $bump = $this->db->prepare('UPDATE password_resets SET attempts = attempts + 1 WHERE id = ?');
                $bump->execute([(int)$row['id']]);
                $this->db->commit();
                Helpers::log('PASSWORD_OTP_FAIL', 'OTP không đúng');
                $fail($this);
            }

            $this->users->updatePassword($userId, $password);
            $used = $this->db->prepare('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL');
            $used->execute([$userId]);
            $this->db->commit();
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            Helpers::flash('Không thể đổi mật khẩu lúc này. Vui lòng thử lại.');
            $this->redirect('?page=verify_reset_otp');
        }

        unset($_SESSION['reset_email']);
        Helpers::log('PASSWORD_RESET_SUCCESS', 'Đặt lại mật khẩu bằng OTP');
        Helpers::flash('Đổi mật khẩu thành công. Hãy đăng nhập bằng mật khẩu mới.');
        $this->redirect('?page=login');
    }

    public function redirectTo(string $url): never
    {
        $this->redirect($url);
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
        if ($name === '' || mb_strlen($name, 'UTF-8') > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || strlen($password) > 200) {
            Helpers::flash('Vui lòng nhập họ tên, email hợp lệ và mật khẩu từ 8 đến 200 ký tự.');
            $this->redirect('?page=register');
        }

        try {
            $userId = $this->users->create($name, $email, $password, 2);
            Helpers::log('REGISTER', 'Tạo tài khoản mới');
            Helpers::flash('Đăng ký thành công. Hãy đăng nhập.');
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
