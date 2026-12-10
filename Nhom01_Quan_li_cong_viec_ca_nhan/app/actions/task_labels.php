<?php
declare(strict_types=1);

if (!user()) return;

if ($action === 'save_task_labels') {
    check_csrf();
    if (!a6_schema_ready($pdo)) { flash('Chưa import cấu trúc dữ liệu A6. Hãy import database.sql của nhóm trước.'); go('?page=task_labels'); }
    $ownerId = a6_current_user_id($pdo);
    if (!$ownerId) { flash('Không xác định được tài khoản A6 hiện tại.'); go('?page=task_labels'); }

    $taskId = max(0, (int)($_POST['congviec_id'] ?? 0));
    $taskCheck = $pdo->prepare('SELECT congviec_id FROM congviec WHERE congviec_id = ? AND nguoidung_id = ? LIMIT 1');
    $taskCheck->execute([$taskId, $ownerId]);
    if (!$taskCheck->fetchColumn()) { http_response_code(404); exit('Công việc không tồn tại hoặc không thuộc tài khoản của bạn.'); }

    $rawIds = $_POST['nhan_ids'] ?? [];
    if (!is_array($rawIds)) $rawIds = [];
    $labelIds = array_values(array_unique(array_filter(array_map('intval', $rawIds), static fn($v) => $v > 0)));
    if ($labelIds) {
        $marks = implode(',', array_fill(0, count($labelIds), '?'));
        $check = $pdo->prepare("SELECT COUNT(*) FROM nhan WHERE nguoidung_id = ? AND nhan_id IN ($marks)");
        $check->execute(array_merge([$ownerId], $labelIds));
        if ((int)$check->fetchColumn() !== count($labelIds)) {
            http_response_code(403);
            exit('Một hoặc nhiều nhãn không thuộc tài khoản của bạn.');
        }
    }

    try {
        $pdo->beginTransaction();
        $delete = $pdo->prepare('DELETE FROM congviec_nhan WHERE congviec_id = ?');
        $delete->execute([$taskId]);
        if ($labelIds) {
            $insert = $pdo->prepare('INSERT INTO congviec_nhan (congviec_id, nhan_id) VALUES (?, ?)');
            foreach ($labelIds as $labelId) $insert->execute([$taskId, $labelId]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
    write_log('A6_SET_TASK_LABELS', 'Task ID=' . $taskId . ' | Labels=' . implode(',', $labelIds));
    flash('Đã cập nhật nhãn cho công việc.');
    go('?page=task_labels');
}
