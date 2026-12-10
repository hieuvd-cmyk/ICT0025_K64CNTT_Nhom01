<?php
declare(strict_types=1);

if (!user()) return;

if ($action === 'save_project') {
    check_csrf();
    if (!a6_schema_ready($pdo)) {
        flash('Chưa có cấu trúc dữ liệu A6. Hãy import database.sql của nhóm vào database quanly_congviec trước.');
        go('?page=projects');
    }
    $ownerId = a6_current_user_id($pdo);
    if (!$ownerId) { flash('Không xác định được tài khoản A6 hiện tại.'); go('?page=projects'); }

    $id = max(0, (int)($_POST['duan_id'] ?? 0));
    $name = trim((string)($_POST['tenduan'] ?? ''));
    $description = trim((string)($_POST['mota'] ?? ''));
    if ($name === '' || a6_text_length($name) > 150 || a6_text_length($description) > 10000) {
        flash('Tên dự án không được để trống (tối đa 150 ký tự); mô tả tối đa 10.000 ký tự.');
        go($id ? '?page=project_form&id=' . $id : '?page=project_form');
    }

    if ($id > 0) {
        if (!a6_project_owned($pdo, $id, $ownerId)) { http_response_code(404); exit('Dự án không tồn tại hoặc bạn không có quyền chỉnh sửa.'); }
        $st = $pdo->prepare('UPDATE duan SET tenduan = ?, mota = ? WHERE duan_id = ? AND nguoidung_id = ?');
        $st->execute([$name, $description !== '' ? $description : null, $id, $ownerId]);
        write_log('A6_UPDATE_PROJECT', 'ID=' . $id . ' | ' . $name);
        flash('Đã cập nhật dự án.');
    } else {
        $st = $pdo->prepare('INSERT INTO duan (nguoidung_id, tenduan, mota) VALUES (?, ?, ?)');
        $st->execute([$ownerId, $name, $description !== '' ? $description : null]);
        write_log('A6_CREATE_PROJECT', 'ID=' . $pdo->lastInsertId() . ' | ' . $name);
        flash('Đã tạo dự án mới.');
    }
    go('?page=projects');
}

if ($action === 'delete_project') {
    check_csrf();
    if (!a6_schema_ready($pdo)) { flash('Chưa import cấu trúc dữ liệu A6.'); go('?page=projects'); }
    $ownerId = a6_current_user_id($pdo);
    $id = max(0, (int)($_POST['duan_id'] ?? 0));
    if (!$ownerId || !a6_project_owned($pdo, $id, $ownerId)) { http_response_code(404); exit('Dự án không tồn tại hoặc bạn không có quyền xóa.'); }
    $st = $pdo->prepare('DELETE FROM duan WHERE duan_id = ? AND nguoidung_id = ?');
    $st->execute([$id, $ownerId]);
    // Schema A6 đặt ON DELETE SET NULL: công việcยังคงอยู่ แต่จะไม่อยู่ใน dự ánนี้.
    write_log('A6_DELETE_PROJECT', 'ID=' . $id);
    flash('Đã xóa dự án. Các công việc liên quan vẫn được giữ lại.');
    go('?page=projects');
}
