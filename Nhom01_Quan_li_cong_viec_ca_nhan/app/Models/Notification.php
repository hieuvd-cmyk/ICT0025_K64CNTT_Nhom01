<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use Throwable;

final class Notification extends Model
{
    public function getSettings(int $userId): array
    {
        $st = $this->db->prepare(
            'SELECT in_app_enabled, desktop_enabled, email_enabled
             FROM notification_settings
             WHERE user_id = ?
             LIMIT 1'
        );
        $st->execute([$userId]);
        $row = $st->fetch();

        if (!$row) {
            return [
                'in_app_enabled' => 1,
                'desktop_enabled' => 0,
                'email_enabled' => 0,
            ];
        }

        return [
            'in_app_enabled' => (int)$row['in_app_enabled'],
            'desktop_enabled' => (int)$row['desktop_enabled'],
            'email_enabled' => (int)$row['email_enabled'],
        ];
    }

    public function saveSettings(int $userId, int $inApp, int $desktop, int $email): bool
    {
        $st = $this->db->prepare(
            'INSERT INTO notification_settings (user_id, in_app_enabled, desktop_enabled, email_enabled)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                in_app_enabled = VALUES(in_app_enabled),
                desktop_enabled = VALUES(desktop_enabled),
                email_enabled = VALUES(email_enabled)'
        );
        return $st->execute([
            $userId,
            $inApp ? 1 : 0,
            $desktop ? 1 : 0,
            $email ? 1 : 0,
        ]);
    }

    public function getReminderOptionsForTask(int $taskId, int $userId): array
    {
        $st = $this->db->prepare(
            'SELECT notify_in_app, notify_desktop, notify_email, lead_minutes
             FROM reminders
             WHERE task_id = ? AND user_id = ?
             ORDER BY id DESC
             LIMIT 1'
        );
        $st->execute([$taskId, $userId]);
        $row = $st->fetch();

        if (!$row) {
            return [
                'notify_in_app' => 1,
                'notify_desktop' => 1,
                'notify_email' => 0,
                'lead_minutes' => null,
            ];
        }

        return [
            'notify_in_app' => (int)$row['notify_in_app'],
            'notify_desktop' => (int)$row['notify_desktop'],
            'notify_email' => (int)$row['notify_email'],
            'lead_minutes' => $row['lead_minutes'] !== null ? (int)$row['lead_minutes'] : null,
        ];
    }

    public function saveReminderOptions(
        int $taskId,
        int $userId,
        int $notifyInApp,
        int $notifyDesktop,
        int $notifyEmail,
        ?int $leadMinutes
    ): void {
        $st = $this->db->prepare(
            'UPDATE reminders
             SET notify_in_app = ?, notify_desktop = ?, notify_email = ?, lead_minutes = ?
             WHERE task_id = ? AND user_id = ?
             ORDER BY id DESC
             LIMIT 1'
        );
        $st->execute([
            $notifyInApp ? 1 : 0,
            $notifyDesktop ? 1 : 0,
            $notifyEmail ? 1 : 0,
            $leadMinutes,
            $taskId,
            $userId,
        ]);
    }

    public function cancelPendingForTask(int $taskId, int $userId): void
    {
        $st = $this->db->prepare(
            "UPDATE reminders
             SET status = 'Đã hủy'
             WHERE task_id = ? AND user_id = ? AND status = 'Chưa nhắc'"
        );
        $st->execute([$taskId, $userId]);
    }

    public function syncDueForUser(int $userId): array
    {
        $settings = $this->getSettings($userId);

        $st = $this->db->prepare(
            "SELECT
                r.id,
                r.task_id,
                r.user_id,
                r.remind_at,
                r.note,
                r.notify_in_app,
                r.notify_desktop,
                r.notify_email,
                t.title AS task_title,
                t.status AS task_status
             FROM reminders r
             JOIN tasks t ON t.id = r.task_id AND t.user_id = r.user_id
             WHERE r.user_id = ?
               AND r.status = 'Chưa nhắc'
               AND r.remind_at <= NOW()
             ORDER BY r.remind_at ASC, r.id ASC
             LIMIT 50"
        );
        $st->execute([$userId]);
        $dueReminders = $st->fetchAll();

        if (!$dueReminders) {
            return [];
        }

        $cancelSt = $this->db->prepare(
            "UPDATE reminders SET status = 'Đã hủy' WHERE id = ? AND user_id = ?"
        );
        $markDoneSt = $this->db->prepare(
            "UPDATE reminders SET status = 'Đã nhắc' WHERE id = ? AND user_id = ?"
        );
        $insertNotifSt = $this->db->prepare(
            "INSERT IGNORE INTO notifications (user_id, task_id, reminder_id, channel, title, body, dedupe_key)
             VALUES (?, ?, ?, 'in_app', ?, ?, ?)"
        );

        $created = [];
        foreach ($dueReminders as $r) {
            $reminderId = (int)$r['id'];
            $taskId = (int)$r['task_id'];

            // Quy tắc: Không nhắc lại công việc đã hoàn thành.
            if ((string)$r['task_status'] === 'Hoàn thành') {
                $cancelSt->execute([$reminderId, $userId]);
                continue;
            }

            try {
                $this->db->beginTransaction();

                $wantInApp = $settings['in_app_enabled'] === 1 && (int)$r['notify_in_app'] === 1;
                $wantDesktop = $settings['desktop_enabled'] === 1 && (int)$r['notify_desktop'] === 1;

                if ($wantInApp || $wantDesktop) {
                    $title = 'Nhắc việc: ' . (string)$r['task_title'];
                    $note = trim((string)($r['note'] ?? ''));
                    $timeLabel = date('d/m/Y H:i', strtotime((string)$r['remind_at']));
                    $body = $note !== '' ? "{$note} ({$timeLabel})" : "Đã đến giờ nhắc lúc {$timeLabel}.";
                    // Quy tắc: Chống gửi trùng lặp bằng dedupe_key duy nhất theo user.
                    $dedupeKey = 'reminder:' . $reminderId . ':' . (string)$r['remind_at'];

                    $insertNotifSt->execute([$userId, $taskId, $reminderId, $title, $body, $dedupeKey]);
                    if ($insertNotifSt->rowCount() > 0) {
                        $created[] = [
                            'id' => (int)$this->db->lastInsertId(),
                            'task_id' => $taskId,
                            'title' => $title,
                            'body' => $body,
                            'desktop' => $wantDesktop,
                        ];
                    }
                }

                $markDoneSt->execute([$reminderId, $userId]);
                $this->db->commit();
            } catch (Throwable $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
            }
        }

        return $created;
    }

    public function listForUser(int $userId, string $filter = 'all', int $limit = 50): array
    {
        $limit = max(1, min(100, $limit));
        $where = 'n.user_id = ?';
        if ($filter === 'unread') {
            $where .= ' AND n.is_read = 0';
        } elseif ($filter === 'read') {
            $where .= ' AND n.is_read = 1';
        }

        $sql = "SELECT
                    n.id,
                    n.task_id,
                    n.reminder_id,
                    n.channel,
                    n.title,
                    n.body,
                    n.is_read,
                    n.read_at,
                    n.created_at,
                    t.title AS task_title,
                    t.status AS task_status
                FROM notifications n
                LEFT JOIN tasks t ON t.id = n.task_id AND t.user_id = n.user_id
                WHERE {$where}
                ORDER BY n.created_at DESC, n.id DESC
                LIMIT {$limit}";

        $st = $this->db->prepare($sql);
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public function unreadCount(int $userId): int
    {
        $st = $this->db->prepare(
            'SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0'
        );
        $st->execute([$userId]);
        return (int)$st->fetchColumn();
    }

    public function markRead(int $id, int $userId): bool
    {
        $st = $this->db->prepare(
            'UPDATE notifications
             SET is_read = 1, read_at = COALESCE(read_at, NOW())
             WHERE id = ? AND user_id = ?'
        );
        $st->execute([$id, $userId]);
        return $st->rowCount() > 0;
    }

    public function markAllRead(int $userId): int
    {
        $st = $this->db->prepare(
            'UPDATE notifications
             SET is_read = 1, read_at = COALESCE(read_at, NOW())
             WHERE user_id = ? AND is_read = 0'
        );
        $st->execute([$userId]);
        return $st->rowCount();
    }

    public function delete(int $id, int $userId): bool
    {
        $st = $this->db->prepare(
            'DELETE FROM notifications WHERE id = ? AND user_id = ?'
        );
        $st->execute([$id, $userId]);
        return $st->rowCount() > 0;
    }

    public function deleteRead(int $userId): int
    {
        $st = $this->db->prepare(
            'DELETE FROM notifications WHERE user_id = ? AND is_read = 1'
        );
        $st->execute([$userId]);
        return $st->rowCount();
    }

        /**
     * Lấy danh sách nhắc nhở đến hạn đủ điều kiện gửi Email (V4 opt-in).
     * Chỉ trả về khi cả tài khoản (email_enabled = 1) và nhắc nhở (notify_email = 1) đều bật.
     */
    public function getDueEmailReminders(int $userId): array
    {
        $sql = "
            SELECT
                r.id AS reminder_id,
                r.task_id,
                r.remind_at,
                r.note,
                t.title AS task_title,
                t.status AS task_status,
                u.full_name AS user_name,
                u.email AS user_email
            FROM reminders r
            INNER JOIN tasks t ON t.id = r.task_id
            INNER JOIN users u ON u.id = r.user_id
            INNER JOIN notification_settings ns ON ns.user_id = r.user_id
            WHERE r.user_id = :uid
              AND r.status = 'Chưa nhắc'
              AND r.remind_at <= NOW()
              AND r.notify_email = 1
              AND ns.email_enabled = 1
              AND t.status <> 'Hoàn thành'
              AND u.is_active = 1
              AND u.email IS NOT NULL
              AND u.email <> ''
            ORDER BY r.remind_at ASC
        ";
        $st = $this->db->prepare($sql);
        $st->execute([':uid' => $userId]);
        return $st->fetchAll(\PDO::FETCH_ASSOC) ?: [];
    }

}
