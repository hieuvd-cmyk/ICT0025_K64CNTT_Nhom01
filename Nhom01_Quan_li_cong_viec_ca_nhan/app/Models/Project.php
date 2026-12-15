<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Project extends Model
{
    public function allForUser(int $userId, bool $isAdmin = false, string $keyword = ''): array
    {
        $where = [];
        $params = [];

        if (!$isAdmin) {
            $where[] = 'p.user_id = ?';
            $params[] = $userId;
        }
        if ($keyword !== '') {
            $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
        }

        $sql = "SELECT p.id, p.user_id, p.name, p.description, p.created_at,
                       u.full_name AS owner,
                       COUNT(t.id) AS total_tasks,
                       COALESCE(SUM(t.status = 'Hoàn thành'), 0) AS completed_tasks
                FROM projects p
                JOIN users u ON u.id = p.user_id
                LEFT JOIN tasks t ON t.project_id = p.id"
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' GROUP BY p.id ORDER BY p.id DESC';

        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find(int $id, int $userId, bool $isAdmin = false): ?array
    {
        $sql = 'SELECT * FROM projects WHERE id = ?' . ($isAdmin ? '' : ' AND user_id = ?');
        $st = $this->db->prepare($sql);
        $st->execute($isAdmin ? [$id] : [$id, $userId]);
        return $st->fetch() ?: null;
    }

    public function create(int $userId, string $name, ?string $description): int
    {
        $st = $this->db->prepare('INSERT INTO projects (user_id, name, description) VALUES (?, ?, ?)');
        $st->execute([$userId, $name, $description]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, int $userId, string $name, ?string $description, bool $isAdmin = false): bool
    {
        $sql = 'UPDATE projects SET name = ?, description = ? WHERE id = ?' . ($isAdmin ? '' : ' AND user_id = ?');
        $params = [$name, $description, $id];
        if (!$isAdmin) {
            $params[] = $userId;
        }
        $st = $this->db->prepare($sql);
        return $st->execute($params);
    }

    public function delete(int $id, int $userId, bool $isAdmin = false): bool
    {
        $sql = 'DELETE FROM projects WHERE id = ?' . ($isAdmin ? '' : ' AND user_id = ?');
        $st = $this->db->prepare($sql);
        $st->execute($isAdmin ? [$id] : [$id, $userId]);
        return $st->rowCount() > 0;
    }
}
