<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $sample = $pdo->query("SELECT * FROM nguoidung LIMIT 1")->fetch();
    $pk = array_key_first($sample);
    
    $stmt = $pdo->prepare("DELETE FROM nguoidung WHERE `{$pk}` = ?");
    $stmt->execute([$id]);
}

header('Location: index.php');
exit;