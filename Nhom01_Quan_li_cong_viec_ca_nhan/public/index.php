<?php
declare(strict_types=1);
session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');
require __DIR__ . '/../config/config.php';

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

$page = $_GET['page'] ?? (user() ? 'tasks' : 'login');
$action = $_POST['action'] ?? '';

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

if (user() && $action === 'upload_avatar') {
    check_csrf();
    if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        flash('Vui lòng chọn tệp ảnh hợp lệ.');
        go('?page=profile');
    }
    $file = $_FILES['avatar'];
    if ($file['size'] > 2 * 1024 * 1024) {
        flash('Ảnh quá lớn (tối đa 2MB).');
        go('?page=profile');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) {
        flash('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
        go('?page=profile');
    }

    $uploadDir = __DIR__ . '/uploads/avatars';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $newName = 'u' . user()['id'] . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $newName)) {
        if (!empty(user()['avatar']) && file_exists($uploadDir . '/' . user()['avatar'])) {
            @unlink($uploadDir . '/' . user()['avatar']);
        }
        $st = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
        $st->execute([$newName, user()['id']]);
        $_SESSION['user']['avatar'] = $newName;
        write_log('UPLOAD_AVATAR', $newName);
        flash('Cập nhật ảnh đại diện thành công!');
    } else {
        flash('Không thể lưu tệp ảnh.');
    }
    go('?page=profile');
}

if (user() && $action === 'save_task') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'Trung bình';
    $status = $_POST['status'] ?? 'Chưa thực hiện';
    $start = $_POST['start_date'] ?: null;
    $due = $_POST['due_date'] ?: null;
    $priorities = ['Thấp', 'Trung bình', 'Cao'];
    $statuses = ['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'];
    if ($title === '' || !in_array($priority, $priorities, true) || !in_array($status, $statuses, true) || ($start && $due && $start > $due)) {
        flash('Dữ liệu không hợp lệ: cần tên công việc, mức ưu tiên/trạng thái đúng và ngày kết thúc không trước ngày bắt đầu.');
        go($id ? '?page=edit&id=' . $id : '?page=create');
    }
    if ($id) {
        $task = owned_task($pdo, $id);
        if (!$task) { http_response_code(403); exit('Bạn không có quyền sửa công việc này.'); }
        $sql = "UPDATE tasks SET title=?,description=?,priority=?,status=?,start_date=?,due_date=? WHERE id=?" . (is_admin() ? '' : ' AND user_id=?');
        $params = [$title, $desc, $priority, $status, $start, $due, $id];
        if (!is_admin()) $params[] = user()['id'];
        $st = $pdo->prepare($sql);
        $st->execute($params);
        write_log('UPDATE_TASK', "ID=$id | $title");
        flash('Đã cập nhật công việc.');
    } else {
        $st = $pdo->prepare("INSERT INTO tasks(user_id,title,description,priority,status,start_date,due_date) VALUES(?,?,?,?,?,?,?)");
        $st->execute([user()['id'], $title, $desc, $priority, $status, $start, $due]);
        write_log('CREATE_TASK', $title);
        flash('Đã thêm công việc.');
    }
    go('?page=tasks');
}

if (user() && $action === 'delete_task') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if (!owned_task($pdo, $id)) { http_response_code(403); exit('Bạn không có quyền xóa công việc này.'); }
    $sql = "DELETE FROM tasks WHERE id=?" . (is_admin() ? '' : ' AND user_id=?');
    $st = $pdo->prepare($sql);
    $st->execute(is_admin() ? [$id] : [$id, user()['id']]);
    write_log('DELETE_TASK', "ID=$id");
    flash('Đã xóa công việc.');
    go('?page=tasks');
}

if (user() && $action === 'ajax_status') {
    header('Content-Type: application/json; charset=utf-8');
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'message' => 'CSRF không hợp lệ']);
        exit;
    }
    $id = (int)($_POST['id'] ?? 0);
    $task = owned_task($pdo, $id);
    if (!$task) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'message' => 'Không có quyền']);
        exit;
    }
    $next = $task['status'] === 'Hoàn thành' ? 'Chưa thực hiện' : 'Hoàn thành';
    $sql = "UPDATE tasks SET status=? WHERE id=?" . (is_admin() ? '' : ' AND user_id=?');
    $st = $pdo->prepare($sql);
    $st->execute(is_admin() ? [$next, $id] : [$next, $id, user()['id']]);
    write_log('AJAX_STATUS', "ID=$id -> $next");
    echo json_encode(['ok' => true, 'status' => $next], JSON_UNESCAPED_UNICODE);
    exit;
}

if (user() && $action === 'import_csv') {
    check_csrf();
    if (empty($_FILES['csv']['tmp_name'])) {
        flash('Hãy chọn tệp CSV.');
        go('?page=import');
    }
    $f = fopen($_FILES['csv']['tmp_name'], 'r');
    $header = fgetcsv($f);
    $expected = ['title', 'description', 'priority', 'status', 'start_date', 'due_date'];

    // Lọc ký tự UTF-8 BOM ở đầu tệp CSV (nếu có)
    if ($header && isset($header[0])) {
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map(fn($col) => strtolower(trim((string)$col)), $header);
    }

    if (!$header || $header !== $expected) {
        fclose($f);
        flash('CSV sai tiêu đề. Hãy tải tệp mẫu.');
        go('?page=import');
    }

    $count = 0;
    $errors = 0;
    $duplicates = 0;

    $checkDup = $pdo->prepare("SELECT id FROM tasks WHERE user_id = ? AND title = ? AND ((due_date IS NULL AND ? IS NULL) OR due_date = ?) LIMIT 1");
    $ins = $pdo->prepare("INSERT INTO tasks(user_id,title,description,priority,status,start_date,due_date) VALUES(?,?,?,?,?,?,?)");

    while (($row = fgetcsv($f)) !== false) {
        if (count($row) !== 6) { $errors++; continue; }
        [$title, $desc, $priority, $status, $start, $due] = array_map('trim', $row);
        $startVal = $start !== '' ? $start : null;
        $dueVal = $due !== '' ? $due : null;

        if ($title === '' || !in_array($priority, ['Thấp', 'Trung bình', 'Cao'], true) || !in_array($status, ['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'], true) || ($startVal && $dueVal && $startVal > $dueVal)) {
            $errors++;
            continue;
        }

        // Kiểm tra trùng lặp (cùng người dùng, cùng tiêu đề và hạn hoàn thành)
        $checkDup->execute([user()['id'], $title, $dueVal, $dueVal]);
        if ($checkDup->fetch()) {
            $duplicates++;
            continue;
        }

        try {
            $ins->execute([user()['id'], $title, $desc, $priority, $status, $startVal, $dueVal]);
            $count++;
        } catch (Throwable $ex) {
            $errors++;
        }
    }
    fclose($f);
    write_log('IMPORT_CSV', "Thành công: $count, Trùng: $duplicates, Lỗi: $errors");
    flash("Nhập CSV xong: $count dòng thành công, $duplicates dòng trùng bị bỏ qua, $errors dòng lỗi.");
    go('?page=tasks');
}

if (user() && ($_GET['page'] ?? '') === 'export') {
    $sql = "SELECT title,description,priority,status,start_date,due_date FROM tasks" . (is_admin() ? '' : ' WHERE user_id=?') . " ORDER BY id DESC";
    $st = $pdo->prepare($sql);
    $st->execute(is_admin() ? [] : [user()['id']]);
    $rows = $st->fetchAll();
    write_log('EXPORT_CSV', count($rows) . ' dòng');
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="cong_viec.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['title', 'description', 'priority', 'status', 'start_date', 'due_date']);
    foreach ($rows as $r) fputcsv($out, array_values($r));
    fclose($out);
    exit;
}

if (user() && $page === 'users' && !is_admin()) {
    http_response_code(403);
    exit('Chỉ Admin được truy cập.');
}

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

function layout_start(string $title, string $flash): void { ?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> · TaskFlow</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="top">
    <a class="brand" href="?page=tasks">TaskFlow</a>
    <?php if (user()): ?>
        <nav>
            <a href="?page=tasks">Công việc</a>
            <a href="?page=create">Thêm mới</a>
            <a href="?page=import">Nhập CSV</a>
            <a href="?page=export">Xuất CSV</a>
            <a href="?page=profile">Hồ sơ</a>
            <?php if (is_admin()): ?>
                <a href="?page=users">Tài khoản</a>
                <a href="?page=logs">Nhật ký</a>
            <?php endif; ?>
        </nav>
        <span class="welcome" style="display:inline-flex;align-items:center;gap:8px;">
            <?php if (!empty(user()['avatar'])): ?>
                <img src="uploads/avatars/<?= e(user()['avatar']) ?>" alt="Avatar" style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
            <?php endif; ?>
            <?= e(user()['name']) ?> · <?= e(user()['role']) ?>
        </span>
        <form method="post" class="logout"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button name="action" value="logout" class="btn light">Đăng xuất</button></form>
    <?php endif; ?>
</header>
<main class="container">
<?php if ($flash): ?><div class="notice"><?= e($flash) ?></div><?php endif; ?>
<?php }

function layout_end(): void { ?></main><footer>TaskFlow · Quản lý công việc cá nhân</footer></body></html><?php }

if ($page === 'login') {
    layout_start('Đăng nhập', $flash); ?>
    <section class="auth card">
        <h1>Đăng nhập</h1>
        <p class="muted">Tiếp tục quản lý công việc của bạn.</p>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <label>Email</label><input type="email" name="email" required>
            <label>Mật khẩu</label><input type="password" name="password" required>
            <button class="btn primary" name="action" value="login">Đăng nhập</button>
        </form>
        <p>Chưa có tài khoản? <a href="?page=register">Đăng ký</a></p>
    </section>
    <?php layout_end(); exit;
}

if ($page === 'register') {
    layout_start('Đăng ký', $flash); ?>
    <section class="auth card">
        <h1>Tạo tài khoản</h1>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <label>Họ và tên</label><input name="full_name" required maxlength="120">
            <label>Email</label><input type="email" name="email" required>
            <label>Mật khẩu (ít nhất 8 ký tự)</label><input type="password" name="password" minlength="8" required>
            <button class="btn primary" name="action" value="register">Đăng ký</button>
        </form>
        <p><a href="?page=login">Quay lại đăng nhập</a></p>
    </section>
    <?php layout_end(); exit;
}

require_login();

if ($page === 'profile') {
    layout_start('Hồ sơ cá nhân', $flash);
    $av = !empty(user()['avatar']) ? 'uploads/avatars/' . e(user()['avatar']) : ''; ?>
    <section class="card formcard">
        <h1>Hồ sơ cá nhân</h1>
        <p class="muted"><?= e(user()['name']) ?> (<?= e(user()['email']) ?>)</p>
        <?php if ($av): ?>
            <img src="<?= $av ?>" alt="Avatar" style="width:96px;height:96px;border-radius:50%;object-fit:cover;margin:12px 0;border:2px solid #e2e8f0;">
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <label>Đổi ảnh đại diện (JPG, PNG, WEBP — tối đa 2MB)</label>
            <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,image/*" required>
            <button class="btn primary" name="action" value="upload_avatar">Tải ảnh lên</button>
        </form>
    </section>
    <?php layout_end(); exit;
}

if ($page === 'logs') {
    if (!is_admin()) { http_response_code(403); exit('Chỉ Admin được xem nhật ký.'); }
    $logFile = __DIR__ . '/../logs/activity.log';
    $lines = file_exists($logFile) ? array_reverse(file($logFile, FILE_IGNORE_NEW_LINES)) : [];
    layout_start('Nhật ký hoạt động', $flash); ?>
    <section class="card">
        <h1>Nhật ký hoạt động (Log)</h1>
        <?php if (!$lines): ?>
            <p class="muted">Chưa có bản ghi nhật ký nào.</p>
        <?php else: ?>
            <pre style="background:#0f172a;color:#e2e8f0;padding:16px;border-radius:10px;overflow-x:auto;font-size:13px;max-height:450px;"><?= e(implode("\n", array_slice($lines, 0, 100))) ?></pre>
        <?php endif; ?>
    </section>
    <?php layout_end(); exit;
}

if ($page === 'create' || $page === 'edit') {
    $task = null;
    if ($page === 'edit') {
        $task = owned_task($pdo, (int)($_GET['id'] ?? 0));
        if (!$task) { http_response_code(404); exit('Công việc không tồn tại hoặc không có quyền.'); }
    }
    layout_start($page === 'edit' ? 'Sửa công việc' : 'Thêm công việc', $flash); ?>
    <section class="card formcard">
        <h1><?= $page === 'edit' ? 'Sửa công việc' : 'Thêm công việc' ?></h1>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <input type="hidden" name="id" value="<?= e($task['id'] ?? 0) ?>">
            <input type="hidden" name="action" value="save_task">
            <label>Tên công việc *</label><input name="title" maxlength="255" required value="<?= e($task['title'] ?? '') ?>">
            <label>Mô tả</label><textarea name="description" rows="4"><?= e($task['description'] ?? '') ?></textarea>
            <div class="two">
                <div><label>Mức ưu tiên</label><select name="priority"><?php foreach (['Thấp', 'Trung bình', 'Cao'] as $v): ?><option <?= $v === ($task['priority'] ?? 'Trung bình') ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
                <div><label>Trạng thái</label><select name="status"><?php foreach (['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'] as $v): ?><option <?= $v === ($task['status'] ?? 'Chưa thực hiện') ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="two">
                <div><label>Ngày bắt đầu</label><input type="date" name="start_date" value="<?= e($task['start_date'] ?? '') ?>"></div>
                <div><label>Ngày kết thúc</label><input type="date" name="due_date" value="<?= e($task['due_date'] ?? '') ?>"></div>
            </div>
            <button class="btn primary">Lưu công việc</button>
            <a class="btn light" href="?page=tasks">Hủy</a>
        </form>
    </section>
    <?php layout_end(); exit;
}

if ($page === 'import') {
    layout_start('Nhập CSV', $flash); ?>
    <section class="card formcard">
        <h1>Nhập công việc từ CSV</h1>
        <p>CSV UTF-8 có tiêu đề: title, description, priority, status, start_date, due_date. Ngày theo YYYY-MM-DD.</p>
        <a class="btn light" href="../templates/tasks_template.csv" download>Tải tệp mẫu</a>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <label>Chọn tệp CSV</label>
            <input type="file" name="csv" accept=".csv,text/csv" required>
            <button class="btn primary" name="action" value="import_csv">Nhập dữ liệu</button>
        </form>
    </section>
    <?php layout_end(); exit;
}

if ($page === 'users') {
    $st = $pdo->query("SELECT u.id,u.full_name,u.email,r.name role,u.created_at FROM users u JOIN roles r ON r.id=u.role_id ORDER BY u.id");
    $users = $st->fetchAll();
    layout_start('Quản lý tài khoản', $flash); ?>
    <section class="card">
        <h1>Quản lý tài khoản</h1>
        <div class="tablewrap">
            <table>
                <thead><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Ngày tạo</th></tr></thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr><td><?= e($u['id']) ?></td><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><span class="pill"><?= e($u['role']) ?></span></td><td><?= e($u['created_at']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
    <?php layout_end(); exit;
}

if ($page === 'tasks') {
    $search = trim($_GET['q'] ?? '');
    $status = $_GET['status'] ?? '';
    $priority = $_GET['priority'] ?? '';
    $where = [];
    $params = [];
    if (!is_admin()) { $where[] = 't.user_id=?'; $params[] = user()['id']; }
    if ($search !== '') { $where[] = 't.title LIKE ?'; $params[] = '%' . $search . '%'; }
    if (in_array($status, ['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'], true)) { $where[] = 't.status=?'; $params[] = $status; }
    if (in_array($priority, ['Thấp', 'Trung bình', 'Cao'], true)) { $where[] = 't.priority=?'; $params[] = $priority; }
    $sql = "SELECT t.*,u.full_name owner FROM tasks t JOIN users u ON u.id=t.user_id" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY t.due_date IS NULL,t.due_date ASC,t.id DESC";
    $st = $pdo->prepare($sql);
    $st->execute($params);
    $tasks = $st->fetchAll();
    $statsSql = "SELECT COUNT(*) total,SUM(status='Hoàn thành') done,SUM(status='Đang thực hiện') doing FROM tasks" . (is_admin() ? '' : ' WHERE user_id=?');
    $st = $pdo->prepare($statsSql);
    $st->execute(is_admin() ? [] : [user()['id']]);
    $stats = $st->fetch();
    layout_start('Công việc', $flash); ?>
    <section class="hero">
        <div><h1>Xin chào, <?= e(user()['name']) ?> 👋</h1><p class="muted">Sắp xếp công việc, từng bước hoàn thành mục tiêu.</p></div>
        <a class="btn primary" href="?page=create">＋ Thêm công việc</a>
    </section>
    <div class="stats">
        <div class="stat"><span>Tổng công việc</span><strong><?= e($stats['total'] ?? 0) ?></strong></div>
        <div class="stat"><span>Đang thực hiện</span><strong><?= e($stats['doing'] ?? 0) ?></strong></div>
        <div class="stat"><span>Hoàn thành</span><strong><?= e($stats['done'] ?? 0) ?></strong></div>
    </div>
    <section class="card">
        <form class="filters" method="get">
            <input type="hidden" name="page" value="tasks">
            <input name="q" placeholder="Tìm theo tên công việc..." value="<?= e($search) ?>">
            <select name="status"><option value="">Tất cả trạng thái</option><?php foreach (['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'] as $v): ?><option <?= $status === $v ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select>
            <select name="priority"><option value="">Mọi ưu tiên</option><?php foreach (['Thấp', 'Trung bình', 'Cao'] as $v): ?><option <?= $priority === $v ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select>
            <button class="btn primary">Lọc</button>
            <a class="btn light" href="?page=tasks">Xóa lọc</a>
        </form>
        <?php if (!$tasks): ?>
            <div class="empty"><h3>Chưa có công việc phù hợp</h3><p>Thêm công việc hoặc thay đổi bộ lọc.</p></div>
        <?php else: ?>
            <div class="tablewrap">
                <table>
                    <thead><tr><th>Công việc</th><?php if (is_admin()): ?><th>Người tạo</th><?php endif; ?><th>Ưu tiên</th><th>Trạng thái</th><th>Hạn</th><th>Thao tác</th></tr></thead>
                    <tbody>
                    <?php foreach ($tasks as $t): ?>
                        <tr>
                            <td><strong><?= e($t['title']) ?></strong><div class="muted small"><?= e($t['description']) ?></div></td>
                            <?php if (is_admin()): ?><td><?= e($t['owner']) ?></td><?php endif; ?>
                            <td><span class="pill <?= ($t['priority'] === 'Cao' ? 'high' : ($t['priority'] === 'Thấp' ? 'low' : '')) ?>"><?= e($t['priority']) ?></span></td>
                            <td><button class="status-btn" data-id="<?= e($t['id']) ?>" data-csrf="<?= e(csrf()) ?>"><?= e($t['status']) ?></button></td>
                            <td><?= e($t['due_date'] ?: '—') ?></td>
                            <td class="actions">
                                <a href="?page=edit&id=<?= e($t['id']) ?>" class="btn tiny light">Sửa</a>
                                <form method="post" onsubmit="return confirm('Bạn có chắc muốn xóa công việc này?')">
                                    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                                    <input type="hidden" name="id" value="<?= e($t['id']) ?>">
                                    <button class="btn tiny danger" name="action" value="delete_task">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
    <script src="assets/js/task-ajax.js"></script>
    <?php layout_end(); exit;
}
go('?page=tasks');