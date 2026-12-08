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

    $uploadDir = __DIR__ . '/../public/uploads/avatars';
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

if (user() && $page === 'export') {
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