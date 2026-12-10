<?php
declare(strict_types=1);

if (!user()) return;

if ($action === 'save_label') {
    check_csrf();
    if (!a6_schema_ready($pdo)) { flash('Chưa có cấu trúc dữ liệu A6. Hãy import database.sql của nhóm trước.'); go('?page=labels'); }
    $ownerId = a6_current_user_id($pdo);
    if (!$ownerId) { flash('Không xác định được tài khoản A6 hiện tại.'); go('?page=labels'); }

    $id = max(0, (int)($_POST['nhan_id'] ?? 0));
    $name = trim((string)($_POST['tennhan'] ?? ''));
    $color = strtoupper(trim((string)($_POST['mau'] ?? '#6366F1')));
    if ($name === '' || a6_text_length($name) > 100 || !preg_match('/^#[0-9A-F]{6}$/', $color)) {
        flash('Tên nhãn không được để trống (tối đa 100 ký tự) và phải chọn mã màu HEX hợp lệ.');
        go($id ? '?page=label_form&id=' . $id : '?page=label_form');
    }

    try {
        if ($id > 0) {
            if (!a6_label_owned($pdo, $id, $ownerId)) { http_response_code(404); exit('Nhãn không tồn tại hoặc bạn không có quyền chỉnh sửa.'); }
            $st = $pdo->prepare('UPDATE nhan SET tennhan = ?, mau = ? WHERE nhan_id = ? AND nguoidung_id = ?');
            $st->execute([$name, $color, $id, $ownerId]);
            write_log('A6_UPDATE_LABEL', 'ID=' . $id . ' | ' . $name);
            flash('Đã cập nhật nhãn.');
        } else {
            $st = $pdo->prepare('INSERT INTO nhan (nguoidung_id, tennhan, mau) VALUES (?, ?, ?)');
            $st->execute([$ownerId, $name, $color]);
            write_log('A6_CREATE_LABEL', 'ID=' . $pdo->lastInsertId() . ' | ' . $name);
            flash('Đã tạo nhãn mới.');
        }
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            flash('Tên nhãn này đã tồn tại trong tài khoản của bạn.');
            go($id ? '?page=label_form&id=' . $id : '?page=label_form');
        }
        throw $e;
    }
    go('?page=labels');
}

if ($action === 'delete_label') {
    check_csrf();
    if (!a6_schema_ready($pdo)) { flash('Chưa import cấu trúc dữ liệu A6.'); go('?page=labels'); }
    $ownerId = a6_current_user_id($pdo);
    $id = max(0, (int)($_POST['nhan_id'] ?? 0));
    if (!$ownerId || !a6_label_owned($pdo, $id, $ownerId)) { http_response_code(404); exit('Nhãn không tồn tại hoặc bạn không có quyền xóa.'); }
    $st = $pdo->prepare('DELETE FROM nhan WHERE nhan_id = ? AND nguoidung_id = ?');
    $st->execute([$id, $ownerId]);
    // Schema A6 đặt ON DELETE CASCADE cho congviec_nhan.
    write_log('A6_DELETE_LABEL', 'ID=' . $id);
    flash('Đã xóa nhãn. Các liên kết nhãn của công việc cũng được xóa theo ràng buộc cơ sở dữ liệu.');
    go('?page=labels');
}
