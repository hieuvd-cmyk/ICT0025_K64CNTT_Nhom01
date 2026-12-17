<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Reminder extends Model
{
    public function allForUser(int $userId, bool $isAdmin = false, string $status = ''): array
    {
        $where = [];
        $params = [];
        if (!$isAdmin) {
            $where[] = 'r.user_id = ?';
            $params[] = $userId;
        }
        if (in_array($status, ['Chưa nhắc', 'Đã nhắc', 'Đã hủy'], true)) {
            $where[] = 'r.status = ?';
            $params[] = $status;
        }

        $sql = 'SELECT r.*, t.title AS task_title, t.due_date AS task_due_date, u.full_name AS owner
                FROM reminders r
                JOIN tasks t ON t.id = r.task_id
                JOIN users u ON u.id = r.user_id'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY r.remind_at ASC, r.id DESC';

        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function upcomingPending(int $userId, bool $isAdmin = false, int $limit = 5): array
    {
        $where = $isAdmin ? "r.status = 'Chưa nhắc'" : "r.user_id = ? AND r.status = 'Chưa nhắc'";
        $sql = "SELECT r.*, t.title AS task_title
                FROM reminders r JOIN tasks t ON t.id = r.task_id
                WHERE {$where}
                ORDER BY r.remind_at ASC
                LIMIT {$limit}";
        $st = $this->db->prepare($sql);
        $st->execute($isAdmin ? [] : [$userId]);
        return $st->fetchAll();
    }

    public function countPending(int $userId, bool $isAdmin = false): int
    {
        $sql = "SELECT COUNT(*) FROM reminders WHERE status = 'Chưa nhắc'" . ($isAdmin ? '' : ' AND user_id = ?');
        $st = $this->db->prepare($sql);
        $st->execute($isAdmin ? [] : [$userId]);
        return (int)$st->fetchColumn();
    }

    public function find(int $id, int $userId, bool $isAdmin = false): ?array
    {
        $sql = 'SELECT * FROM reminders WHERE id = ?' . ($isAdmin ? '' : ' AND user_id = ?');
        $st = $this->db->prepare($sql);
        $st->execute($isAdmin ? [$id] : [$id, $userId]);
        return $st->fetch() ?: null;
    }

    /**
     * Lấy nhắc nhở mới nhất của công việc, kể cả đã nhắc hoặc đã hủy,
     * để người dùng có thể quản lý lại nhắc nhở trong biểu mẫu sửa công việc.
     */
    public function forTask(int $taskId, int $userId, bool $isAdmin = false): ?array
    {
        $sql = 'SELECT * FROM reminders WHERE task_id = ?'
            . ($isAdmin ? '' : ' AND user_id = ?')
            . ' ORDER BY id DESC LIMIT 1';
        $st = $this->db->prepare($sql);
        $st->execute($isAdmin ? [$taskId] : [$taskId, $userId]);
        return $st->fetch() ?: null;
    }

    public function create(int $taskId, int $userId, string $remindAt, string $note, string $status): int
    {
        $st = $this->db->prepare(
            'INSERT INTO reminders (task_id, user_id, remind_at, note, status) VALUES (?, ?, ?, ?, ?)'
        );
        $st->execute([$taskId, $userId, $remindAt, $note, $status]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, int $userId, int $taskId, string $remindAt, string $note, string $status, bool $isAdmin = false): bool
    {
        $sql = 'UPDATE reminders SET task_id = ?, remind_at = ?, note = ?, status = ? WHERE id = ?'
            . ($isAdmin ? '' : ' AND user_id = ?');
        $params = [$taskId, $remindAt, $note, $status, $id];
        if (!$isAdmin) {
            $params[] = $userId;
        }
        $st = $this->db->prepare($sql);
        return $st->execute($params);
    }

    public function updateStatus(int $id, int $userId, string $status, bool $isAdmin = false): bool
    {
        $sql = 'UPDATE reminders SET status = ? WHERE id = ?' . ($isAdmin ? '' : ' AND user_id = ?');
        $params = [$status, $id];
        if (!$isAdmin) {
            $params[] = $userId;
        }
        $st = $this->db->prepare($sql);
        return $st->execute($params);
    }

    public function delete(int $id, int $userId, bool $isAdmin = false): bool
    {
        $sql = 'DELETE FROM reminders WHERE id = ?' . ($isAdmin ? '' : ' AND user_id = ?');
        $st = $this->db->prepare($sql);
        $st->execute($isAdmin ? [$id] : [$id, $userId]);
        return $st->rowCount() > 0;
    }
}
