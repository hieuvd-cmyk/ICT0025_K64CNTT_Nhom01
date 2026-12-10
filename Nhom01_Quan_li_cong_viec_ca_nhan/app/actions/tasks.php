<?php
declare(strict_types=1);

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

