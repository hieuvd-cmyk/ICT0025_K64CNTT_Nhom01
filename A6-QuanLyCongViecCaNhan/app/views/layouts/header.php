<?php
/**
 * Layout: phần đầu trang (mở <html>, <head>, khung ứng dụng, thanh bên)
 * Biến view có thể đặt trước khi include:
 *   $title     - tiêu đề trang
 *   $extraCss  - mảng tên file CSS riêng của trang, ví dụ ['projects.css']
 */
$base = defined('BASE_URL') ? BASE_URL : '';
if (!function_exists('esc')) {
    function esc($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
$pageTitle = !empty($title) ? $title . ' - Sổ việc' : 'Sổ việc - Quản lý công việc cá nhân';
$extraCss = $extraCss ?? [];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
    <?php foreach ($extraCss as $css): ?>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/<?= esc($css) ?>">
    <?php endforeach; ?>
</head>
<body data-base="<?= esc($base) ?>">
<a class="skip-link" href="#main">Bỏ qua điều hướng</a>
<div class="app">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <main class="main" id="main">
        <?php if (!empty($_SESSION['flash'])): ?>
            <div class="flash flash-<?= esc($_SESSION['flash']['type'] ?? 'success') ?>" role="status">
                <?= esc($_SESSION['flash']['message'] ?? '') ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>
