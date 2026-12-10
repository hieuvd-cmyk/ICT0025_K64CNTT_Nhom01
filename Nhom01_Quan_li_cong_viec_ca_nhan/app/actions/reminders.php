<?php
declare(strict_types=1);

if (user() && $action === 'save_reminder') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $taskId = (int)($_POST['task_id'] ?? 0);
    $remindAtRaw = trim((string)($_POST['remind_at'] ?? ''));
    $note = trim((string)($_POST['note'] ?? ''));
    $status = (string)($_POST['status'] ?? 'Chưa nhắc');
    $validStatuses = ['Chưa nhắc', 'Đã nhắc', 'Đã hủy'];

    $remindAt = str_replace('T', ' ', $remindAtRaw);
    if (strlen($remindAt) === 16) {
        $remindAt .= ':00';
    }

    $task = owned_task($pdo, $taskId);
    if (!$task || $remindAtRaw === '' || strtotime($remindAt) === false || !in_array($status, $validStatuses, true)) {
        flash('Dữ liệu nhắc nhở không hợp lệ. Vui lòng chọn công việc thuộc quyền của bạn và thời gian hợp lệ.');
        go($id ? '?page=reminders&edit_id=' . $id : '?page=reminders');
    }

    if (mb_strlen($note) > 255) {
        $note = mb_substr($note, 0, 255);
    }

    try {
        if ($id > 0) {
            $existing = owned_reminder($pdo, $id);
            if (!$existing) {
                http_response_code(403);
                exit('Bạn không có quyền sửa nhắc nhở này.');
            }
            $sql = "UPDATE reminders SET task_id = ?, remind_at = ?, note = ?, status = ? WHERE id = ?" . (is_admin() ? '' : ' AND user_id = ?');
            $params = [$taskId, $remindAt, $note, $status, $id];
            if (!is_admin()) {
                $params[] = user()['id'];
            }
            $st = $pdo->prepare($sql);
            $st->execute($params);
            write_log('UPDATE_REMINDER', "ID=$id | Task#$taskId | $remindAt");
            flash('Đã cập nhật nhắc nhở.');
        } else {
            $ownerId = is_admin() ? (int)$task['user_id'] : (int)user()['id'];
            $st = $pdo->prepare("INSERT INTO reminders (task_id, user_id, remind_at, note, status) VALUES (?, ?, ?, ?, ?)");
            $st->execute([$taskId, $ownerId, $remindAt, $note, $status]);
            write_log('CREATE_REMINDER', "Task#$taskId | $remindAt");
            flash('Đã tạo nhắc nhở mới.');
        }
    } catch (PDOException $e) {
        flash('Không thể lưu nhắc nhở. Hãy đảm bảo đã import bảng reminders trong database/quanly_congviec.sql.');
    }
    go('?page=reminders');
}

if (user() && $action === 'delete_reminder') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    try {
        if (!owned_reminder($pdo, $id)) {
            http_response_code(403);
            exit('Bạn không có quyền xóa nhắc nhở này.');
        }
        $sql = "DELETE FROM reminders WHERE id = ?" . (is_admin() ? '' : ' AND user_id = ?');
        $st = $pdo->prepare($sql);
        $st->execute(is_admin() ? [$id] : [$id, user()['id']]);
        write_log('DELETE_REMINDER', "ID=$id");
        flash('Đã xóa nhắc nhở.');
    } catch (PDOException $e) {
        flash('Không thể xóa nhắc nhở.');
    }
    go('?page=reminders');
}

if (user() && $action === 'ajax_reminder_status') {
    header('Content-Type: application/json; charset=utf-8');
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'message' => 'CSRF không hợp lệ'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $id = (int)($_POST['id'] ?? 0);
    $nextStatus = (string)($_POST['status'] ?? 'Đã nhắc');
    if (!in_array($nextStatus, ['Chưa nhắc', 'Đã nhắc', 'Đã hủy'], true)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'message' => 'Trạng thái không hợp lệ'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    try {
        $rem = owned_reminder($pdo, $id);
        if (!$rem) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'Không có quyền thao tác'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $sql = "UPDATE reminders SET status = ? WHERE id = ?" . (is_admin() ? '' : ' AND user_id = ?');
        $st = $pdo->prepare($sql);
        $st->execute(is_admin() ? [$nextStatus, $id] : [$nextStatus, $id, user()['id']]);
        write_log('AJAX_REMINDER_STATUS', "ID=$id -> $nextStatus");
        echo json_encode([
            'ok' => true,
            'status' => $nextStatus,
            'pending_count' => count_pending_reminders($pdo),
        ], JSON_UNESCAPED_UNICODE);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'message' => 'Lỗi CSDL khi cập nhật nhắc nhở'], JSON_UNESCAPED_UNICODE);
    }
    exit;
}
