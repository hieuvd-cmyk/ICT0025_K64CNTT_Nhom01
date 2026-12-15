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
        $this->render('auth/login', ['title' => 'Đăng nhập']);
    }

    public function login(): void
    {
        $this->requireCsrf();
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $u = $this->users->findByEmail($email);
        if ($u && password_verify($password, $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int)$u['id'],
                'name' => $u['full_name'],
                'email' => $u['email'],
                'role' => $u['role'],
                'avatar' => $u['avatar'] ?? null,
            ];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            Helpers::log('LOGIN', 'Đăng nhập thành công');
            $this->redirect('?page=dashboard');
        }

        Helpers::log('LOGIN_FAIL', $email);
        Helpers::flash('Email hoặc mật khẩu chưa đúng.');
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

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            Helpers::flash('Vui lòng nhập họ tên, email hợp lệ và mật khẩu ít nhất 8 ký tự.');
            $this->redirect('?page=register');
        }

        try {
            $this->users->create($name, $email, $password, 2);
            Helpers::log('REGISTER', $email);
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
        session_regenerate_id(true);
        $this->redirect('?page=login');
    }
}
