<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Label extends Model
{
    public function allForUser(int $userId, bool $isAdmin = false): array
    {
        $where = $isAdmin ? '' : 'WHERE l.user_id = ?';
        $sql = "SELECT l.id, l.user_id, l.name, l.color, u.full_name AS owner,
                       COUNT(tl.task_id) AS usage_count
                FROM labels l
                JOIN users u ON u.id = l.user_id
                LEFT JOIN task_labels tl ON tl.label_id = l.id
                {$where}
                GROUP BY l.id
                ORDER BY l.name ASC";
        $st = $this->db->prepare($sql);
        $st->execute($isAdmin ? [] : [$userId]);
        return $st->fetchAll();
    }

    public function find(int $id, int $userId, bool $isAdmin = false): ?array
    {
        $sql = 'SELECT * FROM labels WHERE id = ?' . ($isAdmin ? '' : ' AND user_id = ?');
        $st = $this->db->prepare($sql);
        $st->execute($isAdmin ? [$id] : [$id, $userId]);
        return $st->fetch() ?: null;
    }

    public function create(int $userId, string $name, string $color): int
    {
        $st = $this->db->prepare('INSERT INTO labels (user_id, name, color) VALUES (?, ?, ?)');
        $st->execute([$userId, $name, $color]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, int $userId, string $name, string $color, bool $isAdmin = false): bool
    {
        $sql = 'UPDATE labels SET name = ?, color = ? WHERE id = ?' . ($isAdmin ? '' : ' AND user_id = ?');
        $params = [$name, $color, $id];
        if (!$isAdmin) {
            $params[] = $userId;
        }
        $st = $this->db->prepare($sql);
        return $st->execute($params);
    }

    public function delete(int $id, int $userId, bool $isAdmin = false): bool
    {
        $sql = 'DELETE FROM labels WHERE id = ?' . ($isAdmin ? '' : ' AND user_id = ?');
        $st = $this->db->prepare($sql);
        $st->execute($isAdmin ? [$id] : [$id, $userId]);
        return $st->rowCount() > 0;
    }

    public function countOwnedIds(int $userId, array $labelIds, bool $isAdmin = false): int
    {
        if (!$labelIds) {
            return 0;
        }
        $marks = implode(',', array_fill(0, count($labelIds), '?'));
        $sql = "SELECT COUNT(*) FROM labels WHERE id IN ({$marks})" . ($isAdmin ? '' : ' AND user_id = ?');
        $params = $isAdmin ? $labelIds : array_merge($labelIds, [$userId]);
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return (int)$st->fetchColumn();
    }
}
