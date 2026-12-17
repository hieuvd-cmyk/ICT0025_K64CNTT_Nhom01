<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use Throwable;

final class Task extends Model
{
    public function allForUser(int $userId, bool $isAdmin = false, array $filters = []): array
    {
        $where = [];
        $params = [];

        // Personal-workspace invariant: even administrators only access their own tasks.
        $where[] = 't.user_id = ?';
        $params[] = $userId;
        if (!empty($filters['q'])) {
            $where[] = 't.title LIKE ?';
            $params[] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['status']) && in_array($filters['status'], ['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'], true)) {
            $where[] = 't.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['priority']) && in_array($filters['priority'], ['Thấp', 'Trung bình', 'Cao'], true)) {
            $where[] = 't.priority = ?';
            $params[] = $filters['priority'];
        }
        if (!empty($filters['project_id'])) {
            $where[] = 't.project_id = ?';
            $params[] = (int)$filters['project_id'];
        }

        $sql = "SELECT t.id, t.user_id, t.project_id, t.title, t.description, t.priority, t.status,
                       t.start_date, t.due_date, t.created_at, t.updated_at,
                       u.full_name AS owner, p.name AS project_name,
                       (SELECT r.remind_at
                        FROM reminders r
                        WHERE r.task_id = t.id AND r.status <> 'Đã hủy'
                        ORDER BY r.remind_at ASC
                        LIMIT 1) AS remind_at
                FROM tasks t
                JOIN users u ON u.id = t.user_id
                LEFT JOIN projects p ON p.id = t.project_id"
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY t.due_date IS NULL, t.due_date ASC, t.id DESC';

        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find(int $id, int $userId, bool $isAdmin = false): ?array
    {
        $sql = 'SELECT t.*, u.full_name AS owner, p.name AS project_name
                FROM tasks t
                JOIN users u ON u.id = t.user_id
                LEFT JOIN projects p ON p.id = t.project_id
                WHERE t.id = ? AND t.user_id = ?';
        $st = $this->db->prepare($sql);
        $st->execute([$id, $userId]);
        return $st->fetch() ?: null;
    }

    public function create(int $userId, array $data): int
    {
        $st = $this->db->prepare(
            'INSERT INTO tasks (user_id, project_id, title, description, priority, status, start_date, due_date)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $st->execute([
            $userId,
            $data['project_id'] ?? null,
            $data['title'],
            $data['description'] ?? '',
            $data['priority'],
            $data['status'],
            $data['start_date'] ?? null,
            $data['due_date'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $data, bool $isAdmin = false): bool
    {
        $sql = 'UPDATE tasks
                SET project_id = ?, title = ?, description = ?, priority = ?, status = ?, start_date = ?, due_date = ?
                WHERE id = ? AND user_id = ?';
        $params = [
            $data['project_id'] ?? null,
            $data['title'],
            $data['description'] ?? '',
            $data['priority'],
            $data['status'],
            $data['start_date'] ?? null,
            $data['due_date'] ?? null,
            $id,
        ];
        $params[] = $userId;
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->rowCount() > 0 || $this->find($id, $userId, false) !== null;
    }

    public function updateStatus(int $id, int $userId, string $status, bool $isAdmin = false): bool
    {
        $sql = 'UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?';
        $params = [$status, $id];
        $params[] = $userId;
        $st = $this->db->prepare($sql);
        return $st->execute($params);
    }

    public function delete(int $id, int $userId, bool $isAdmin = false): bool
    {
        $sql = 'DELETE FROM tasks WHERE id = ? AND user_id = ?';
        $st = $this->db->prepare($sql);
        $st->execute([$id, $userId]);
        return $st->rowCount() > 0;
    }

    public function existsDuplicate(int $userId, string $title, ?string $dueDate): bool
    {
        $st = $this->db->prepare(
            'SELECT id FROM tasks WHERE user_id = ? AND title = ? AND ((due_date IS NULL AND ? IS NULL) OR due_date = ?) LIMIT 1'
        );
        $st->execute([$userId, $title, $dueDate, $dueDate]);
        return (bool)$st->fetch();
    }

    public function getStats(int $userId, bool $isAdmin = false): array
    {
        // COUNT(CASE WHEN ...) tương thích với MariaDB/MySQL và tránh SUM(boolean).
        $where = 'WHERE user_id = ?';
        $sql = "SELECT
                    COUNT(*) AS `total`,
                    COUNT(CASE WHEN status = 'Chưa thực hiện' THEN 1 END) AS `todo`,
                    COUNT(CASE WHEN status = 'Đang thực hiện' THEN 1 END) AS `doing`,
                    COUNT(CASE WHEN status = 'Hoàn thành' THEN 1 END) AS `done`,
                    COUNT(CASE WHEN status <> 'Hoàn thành' AND due_date IS NOT NULL AND due_date < CURDATE() THEN 1 END) AS `overdue`,
                    COUNT(CASE WHEN priority = 'Cao' THEN 1 END) AS `high_priority`,
                    COUNT(CASE WHEN priority = 'Trung bình' THEN 1 END) AS `medium_priority`,
                    COUNT(CASE WHEN priority = 'Thấp' THEN 1 END) AS `low_priority`
                FROM tasks {$where}";

        $st = $this->db->prepare($sql);
        $st->execute([$userId]);
        $row = $st->fetch() ?: [];

        return array_map('intval', [
            'total' => $row['total'] ?? 0,
            'todo' => $row['todo'] ?? 0,
            'doing' => $row['doing'] ?? 0,
            'done' => $row['done'] ?? 0,
            'overdue' => $row['overdue'] ?? 0,
            'high_priority' => $row['high_priority'] ?? 0,
            'medium_priority' => $row['medium_priority'] ?? 0,
            'low_priority' => $row['low_priority'] ?? 0,
        ]);
    }

      public function upcomingWithinDays(int $userId, bool $isAdmin = false, int $days = 7, int $limit = 6): array
    {
        $sql = "SELECT t.*, u.full_name AS owner,
                       (SELECT r.remind_at
                        FROM reminders r
                        WHERE r.task_id = t.id AND r.status <> 'Đã hủy'
                        ORDER BY r.remind_at ASC
                        LIMIT 1) AS remind_at
                FROM tasks t
                JOIN users u ON u.id = t.user_id
                WHERE t.user_id = ?
                  AND t.status <> 'Hoàn thành'
                  AND (
                      (t.due_date IS NOT NULL AND t.due_date <= DATE_ADD(CURDATE(), INTERVAL ? DAY))
                      OR (t.due_date IS NULL AND EXISTS (
                          SELECT 1 FROM reminders r
                          WHERE r.task_id = t.id
                            AND r.status <> 'Đã hủy'
                            AND DATE(r.remind_at) <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
                      ))
                  )
                ORDER BY COALESCE(t.due_date, (
                    SELECT DATE(r.remind_at)
                    FROM reminders r
                    WHERE r.task_id = t.id AND r.status <> 'Đã hủy'
                    ORDER BY r.remind_at ASC
                    LIMIT 1
                )) ASC, t.id DESC
                LIMIT {$limit}";
        $st = $this->db->prepare($sql);
        $st->execute([$userId, $days, $days]);
        return $st->fetchAll();
    }

        public function todayTasks(int $userId, bool $isAdmin = false, int $limit = 8): array
    {
        $sql = "SELECT t.*, p.name AS project_name,
                       (SELECT r.remind_at
                        FROM reminders r
                        WHERE r.task_id = t.id AND r.status <> 'Đã hủy'
                        ORDER BY r.remind_at ASC
                        LIMIT 1) AS remind_at
                FROM tasks t
                LEFT JOIN projects p ON p.id = t.project_id
                WHERE t.user_id = ?
                  AND t.status <> 'Hoàn thành'
                  AND (
                      t.due_date = CURDATE()
                      OR (t.start_date IS NOT NULL AND t.start_date <= CURDATE() AND (t.due_date IS NULL OR t.due_date >= CURDATE()))
                      OR EXISTS (
                          SELECT 1 FROM reminders r
                          WHERE r.task_id = t.id
                            AND r.status <> 'Đã hủy'
                            AND DATE(r.remind_at) = CURDATE()
                      )
                  )
                ORDER BY CASE t.priority WHEN 'Cao' THEN 1 WHEN 'Trung bình' THEN 2 ELSE 3 END,
                         t.due_date IS NULL, t.due_date ASC
                LIMIT " . max(1, min(30, $limit));
        $st = $this->db->prepare($sql);
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public function getLabelIds(int $taskId): array
    {
        $st = $this->db->prepare('SELECT label_id FROM task_labels WHERE task_id = ?');
        $st->execute([$taskId]);
        return array_map('intval', array_column($st->fetchAll(), 'label_id'));
    }

    public function getLabelsMapForUser(int $userId, bool $isAdmin = false): array
    {
        $where = 'WHERE t.user_id = ?';
        $sql = "SELECT tl.task_id, l.id, l.name, l.color
                FROM task_labels tl
                JOIN tasks t ON t.id = tl.task_id
                JOIN labels l ON l.id = tl.label_id
                {$where}
                ORDER BY l.name ASC";
        $st = $this->db->prepare($sql);
        $st->execute([$userId]);
        $map = [];
        foreach ($st->fetchAll() as $row) {
            $map[(int)$row['task_id']][] = $row;
        }
        return $map;
    }

    public function syncLabels(int $taskId, array $labelIds): void
    {
        try {
            $this->db->beginTransaction();
            $del = $this->db->prepare('DELETE FROM task_labels WHERE task_id = ?');
            $del->execute([$taskId]);
            if ($labelIds) {
                $ins = $this->db->prepare('INSERT INTO task_labels (task_id, label_id) VALUES (?, ?)');
                foreach ($labelIds as $lid) {
                    $ins->execute([$taskId, (int)$lid]);
                }
            }
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
