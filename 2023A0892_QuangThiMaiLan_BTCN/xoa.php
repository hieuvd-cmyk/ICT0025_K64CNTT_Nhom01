<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Yêu cầu không hợp lệ.'];
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'congviec_id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'ID công việc không hợp lệ.'];
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM congviec WHERE congviec_id = ?");
$stmt->execute([$id]);

$_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã xóa công việc!'];
header('Location: index.php');
exit;