<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Core\Mailer;
use App\Models\Notification;
use PDO;
use Throwable;

final class NotificationController extends Controller
{
    private Notification $notifications;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->notifications = new Notification($db);
    }

    /**
     * Gửi Email nhắc việc (V4 opt-in) trước khi syncDueForUser đổi status sang 'Đã nhắc'.
     */
    private function dispatchDueEmails(int $userId): void
    {
        $emailJobs = $this->notifications->getDueEmailReminders($userId);
        foreach ($emailJobs as $job) {
            $toEmail = trim((string)($job['user_email'] ?? ''));
            $toName  = trim((string)($job['user_name'] ?? '')) ?: 'Bạn';
            if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            $taskTitle = htmlspecialchars((string)$job['task_title'], ENT_QUOTES, 'UTF-8');
            $remindAt  = date('d/m/Y H:i', strtotime((string)$job['remind_at']));
            $noteRaw   = trim((string)($job['note'] ?? ''));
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

            try {
                Mailer::send($toEmail, $toName, $subject, $htmlBody);
            } catch (Throwable $e) {
                // Không làm gián đoạn phản hồi JSON/trang web nếu SMTP lỗi tạm thời
            }
        }
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];

        $this->dispatchDueEmails($userId);
        $this->notifications->syncDueForUser($userId);

        $filter = (string)($_GET['filter'] ?? 'all');
        if (!in_array($filter, ['all', 'unread', 'read'], true)) {
            $filter = 'all';
        }

        $this->render('notifications/index', [
            'title' => 'Thông báo',
            'filter' => $filter,
            'items' => $this->notifications->listForUser($userId, $filter, 100),
            'unreadCount' => $this->notifications->unreadCount($userId),
            'settings' => $this->notifications->getSettings($userId),
        ]);
    }

    public function ajaxPoll(): void
    {
        $user = Helpers::user();
        if (!$user) {
            $this->json(['ok' => false, 'message' => 'Bạn cần đăng nhập.'], 401);
        }
        if (!Helpers::verifyCsrf()) {
            $this->json(['ok' => false, 'message' => 'CSRF không hợp lệ.'], 403);
        }

        $userId = (int)$user['id'];
        $settings = $this->notifications->getSettings($userId);
        $this->dispatchDueEmails($userId);
        $newItems = $this->notifications->syncDueForUser($userId);
        $items = $this->notifications->listForUser($userId, 'all', 10);

        $this->json([
            'ok' => true,
            'desktop_enabled' => (int)$settings['desktop_enabled'] === 1,
            'unread' => $this->notifications->unreadCount($userId),
            'new_items' => $newItems,
            'email_ready' => Mailer::isConfigured(),
            'items' => array_map(static fn(array $row): array => [
                'id' => (int)$row['id'],
                'task_id' => $row['task_id'] !== null ? (int)$row['task_id'] : null,
                'title' => (string)$row['title'],
                'body' => (string)$row['body'],
                'is_read' => (int)$row['is_read'],
                'created_at' => date('d/m/Y H:i', strtotime((string)$row['created_at'])),
            ], $items),
        ]);
    }

    public function ajaxRead(): void
    {
        $user = Helpers::user();
        if (!$user) {
            $this->json(['ok' => false, 'message' => 'Bạn cần đăng nhập.'], 401);
        }
        if (!Helpers::verifyCsrf()) {
            $this->json(['ok' => false, 'message' => 'CSRF không hợp lệ.'], 403);
        }

        $userId = (int)$user['id'];
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->notifications->markRead($id, $userId);
        }

        $this->json([
            'ok' => true,
            'unread' => $this->notifications->unreadCount($userId),
        ]);
    }

    public function markAllRead(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $count = $this->notifications->markAllRead((int)$user['id']);
        Helpers::flash($count > 0 ? "Đã đánh dấu đọc {$count} thông báo." : 'Không có thông báo chưa đọc.');
        $this->redirect('?page=notifications');
    }

    public function delete(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $this->notifications->delete($id, (int)$user['id']);
        Helpers::flash('Đã xóa thông báo.');
        $this->redirect('?page=notifications');
    }

    public function deleteRead(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $count = $this->notifications->deleteRead((int)$user['id']);
        Helpers::flash("Đã xóa {$count} thông báo đã đọc.");
        $this->redirect('?page=notifications');
    }

    public function saveSettings(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();

        $inApp = !empty($_POST['in_app_enabled']) ? 1 : 0;
        $desktop = !empty($_POST['desktop_enabled']) ? 1 : 0;
        $email = !empty($_POST['email_enabled']) ? 1 : 0;

        $this->notifications->saveSettings((int)$user['id'], $inApp, $desktop, $email);
        Helpers::log('UPDATE_NOTIF_SETTINGS', "in_app={$inApp},desktop={$desktop},email={$email}");
        Helpers::flash('Đã lưu tùy chọn thông báo.');
        $this->redirect('?page=notifications');
    }
}
