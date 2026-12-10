<?php
declare(strict_types=1);

if ($action === 'register') {
    check_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
        flash('Vui lòng nhập tên, email hợp lệ và mật khẩu ít nhất 8 ký tự.');
        go('?page=register');
    }
    try {
        $st = $pdo->prepare("INSERT INTO users(role_id,full_name,email,password_hash) VALUES(2,?,?,?)");
        $st->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        write_log('REGISTER', $email);
        flash('Đăng ký thành công. Hãy đăng nhập.');
        go('?page=login');
    } catch (PDOException $e) {
        flash('Email đã được sử dụng hoặc dữ liệu không hợp lệ.');
        go('?page=register');
    }
}

if ($action === 'login') {
    check_csrf();
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $st = $pdo->prepare("SELECT u.*,r.name role FROM users u JOIN roles r ON r.id=u.role_id WHERE email=?");
    $st->execute([$email]);
    $u = $st->fetch();
    if ($u && password_verify($pass, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $u['id'],
            'name' => $u['full_name'],
            'email' => $u['email'],
            'role' => $u['role'],
            'avatar' => $u['avatar'] ?? null
        ];
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        write_log('LOGIN', 'Đăng nhập thành công');
        go('?page=tasks');
    }
    write_log('LOGIN_FAIL', $email);
    flash('Email hoặc mật khẩu chưa đúng.');
    go('?page=login');
}

if ($action === 'logout') {
    check_csrf();
    write_log('LOGOUT', 'Đăng xuất');
    $_SESSION = [];
    session_regenerate_id(true);
    go('?page=login');
}
