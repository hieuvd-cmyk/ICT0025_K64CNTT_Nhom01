<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only.');
}

$rootDir = dirname(__DIR__);
$config = require $rootDir . '/config/config.php';
date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Ho_Chi_Minh');

$dbCfg = $config['db'];
$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    $dbCfg['host'],
    $dbCfg['dbname'],
    $dbCfg['charset'] ?? 'utf8mb4'
);

$pdo = new PDO($dsn, $dbCfg['username'], $dbCfg['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
try { $pdo->exec("SET time_zone = '" . (new DateTimeImmutable('now'))->format('P') . "'"); } catch (Throwable $e) {}

require_once $rootDir . '/app/Core/Model.php';
require_once $rootDir . '/app/Core/Mailer.php';
require_once $rootDir . '/app/Models/Notification.php';

use App\Core\Mailer;
use App\Models\Notification;

$userIds = $pdo->query(
    "SELECT DISTINCT r.user_id
     FROM reminders r
     JOIN users u ON u.id = r.user_id
     WHERE r.status = 'Chưa nhắc'
       AND r.remind_at <= NOW()
       AND u.is_active = 1"
)->fetchAll(PDO::FETCH_COLUMN);

$model = new Notification($pdo);
$totalCreated = 0;
$totalEmailsSent = 0;

foreach ($userIds as $uidRaw) {
    $uid = (int)$uidRaw;

    // 1. Lấy các nhắc nhở đủ điều kiện gửi Email (V4 opt-in) TRƯỚC khi syncDueForUser đổi status sang 'Đã nhắc'
    $emailJobs = $model->getDueEmailReminders($uid);

    foreach ($emailJobs as $job) {
        $toEmail = trim((string)$job['user_email']);
        $toName  = trim((string)($job['user_name'] ?? '')) ?: 'Bạn';
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            continue;
        }

        $taskTitle = htmlspecialchars((string)$job['task_title'], ENT_QUOTES, 'UTF-8');
        $remindAt  = date('d/m/Y H:i', strtotime((string)$job['remind_at']));
        $noteRaw   = trim((string)$job['note']);
        $noteHtml  = $noteRaw !== '' ? htmlspecialchars($noteRaw, ENT_QUOTES, 'UTF-8') : 'Không có';
        $safeName  = htmlspecialchars($toName, ENT_QUOTES, 'UTF-8');

        $subject = '[TaskFlow] Nhắc việc: ' . (string)$job['task_title'];
        $htmlBody = <<<HTML
<div style="font-family:Arial,sans-serif;line-height:1.6;color:#20243a;max-width:560px;margin:0 auto;padding:20px;border:1px solid #eaecf3;border-radius:12px;">
  <h2 style="color:#635bdb;margin-top:0;">🔔 Nhắc nhở công việc</h2>
  <p>Xin chào <strong>{$safeName}</strong>,</p>
  <p>Bạn có một công việc đến giờ nhắc trên <strong>TaskFlow</strong>:</p>
  <ul style="padding-left:18px;">
    <li><strong>Công việc:</strong> {$taskTitle}</li>
    <li><strong>Thời gian nhắc:</strong> {$remindAt}</li>
    <li><strong>Ghi chú:</strong> {$noteHtml}</li>
  </ul>
  <p style="margin-top:20px;color:#7b8196;font-size:12px;">Email này được gửi vì bạn đã chủ động bật thông báo Email trong cài đặt TaskFlow.</p>
</div>
HTML;

        $sent = false;
        try {
            $sent = Mailer::send($toEmail, $toName, $subject, $htmlBody);
        } catch (Throwable $e) {
            $sent = false;
        }

        if ($sent) {
            $totalEmailsSent++;
        }
    }

    // 2. Đồng bộ thông báo V1/V3 và đánh dấu nhắc nhở là 'Đã nhắc'
    $created = $model->syncDueForUser($uid);
    $totalCreated += count($created);
}

$summary = sprintf(
    '[%s] CRON_REMINDERS users=%d created=%d emails_sent=%d',
    date('Y-m-d H:i:s'),
    count($userIds),
    $totalCreated,
    $totalEmailsSent
);

echo $summary . PHP_EOL;

$logFile = $rootDir . '/logs/activity.log';
if (is_dir(dirname($logFile))) {
    @file_put_contents($logFile, $summary . PHP_EOL, FILE_APPEND | LOCK_EX);
}
