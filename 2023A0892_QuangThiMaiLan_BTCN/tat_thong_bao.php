<?php
require_once 'config.php';
date_default_timezone_set('Asia/Ho_Chi_Minh');

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Phương thức không hợp lệ']);
    exit;
}

$id = filter_input(INPUT_POST, 'congviec_id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'ID công việc không hợp lệ']);
    exit;
}

// Kiểm tra kiểu lặp của công việc
$stmt =$pdo->prepare("SELECT kieu_lap FROM congviec WHERE congviec_id = ?");
$stmt->execute([$id]);
$cv =$stmt->fetch();

if (!$cv) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => 'Không tìm thấy công việc']);
    exit;
}

if ($cv['kieu_lap'] === 'hang_ngay') {$homNay = date('Y-m-d');
    $upd =$pdo->prepare("UPDATE congviec SET ngay_tat_cuoi = ? WHERE congviec_id = ?");
    $upd->execute([$homNay,$id]);
} else {
    $upd =$pdo->prepare("UPDATE congviec SET da_tat_nhac = 1 WHERE congviec_id = ?");
    $upd->execute([$id]);
}

echo json_encode(['ok' => true]);