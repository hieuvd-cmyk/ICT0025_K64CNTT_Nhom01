<?php
// Model quan ly du lieu cong viec (Task)

require_once __DIR__ . '/../../config/database.php';

class Task
{
    private PDO $db;
    private string $table = 'tasks';

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? createDbConnection();
    }

    /**
     * Lay danh sach cong viec theo user va bo loc
     */
    public function getAllByUser(int $userId, array $filters = []): array
    {
        $sql = "SELECT t.*,
                       p.name AS project_name,
                       p.color AS project_color
                FROM {$this->table} t
                LEFT JOIN projects p ON t.project_id = p.id
                WHERE t.user_id = :user_id";

        $params = [':user_id' => $userId];

        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'in_progress', 'completed', 'cancelled'], true)) {
            $sql .= " AND t.status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['priority']) && in_array($filters['priority'], ['low', 'medium', 'high', 'urgent'], true)) {
            $sql .= " AND t.priority = :priority";
            $params[':priority'] = $filters['priority'];
        }

        if (!empty($filters['project_id'])) {
            $sql .= " AND t.project_id = :project_id";
            $params[':project_id'] = (int)$filters['project_id'];
        }

        if (!empty($filters['tag_id'])) {
            $sql .= " AND EXISTS (
                        SELECT 1 FROM task_tags tt
                        WHERE tt.task_id = t.id AND tt.tag_id = :tag_id
                      )";
            $params[':tag_id'] = (int)$filters['tag_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (t.title LIKE :search OR t.description LIKE :search)";
            $params[':search'] = '%' . trim((string)$filters['search']) . '%';
        }

        $sortMap = [
            'created_desc' => 't.created_at DESC, t.id DESC',
            'due_asc' => 'CASE WHEN t.due_date IS NULL THEN 1 ELSE 0 END, t.due_date ASC, t.id DESC',
            'due_desc' => 'CASE WHEN t.due_date IS NULL THEN 1 ELSE 0 END, t.due_date DESC, t.id DESC',
            'priority_desc' => "FIELD(t.priority, 'urgent', 'high', 'medium', 'low'), t.id DESC",
        ];
        $sortKey = $filters['sort'] ?? 'created_desc';
        $orderBy = $sortMap[$sortKey] ?? $sortMap['created_desc'];

        $sql .= " ORDER BY {$orderBy}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $tasks = $stmt->fetchAll();

        if (empty($tasks)) {
            return [];
        }

        // Gan danh sach nhan (tags) cho tung cong viec
        $taskIds = array_column($tasks, 'id');
        $tagsByTask = $this->getTagsForTasks($taskIds);

        foreach ($tasks as &$task) {
            $tid = (int)$task['id'];
            $task['tags'] = $tagsByTask[$tid] ?? [];
        }
        unset($task);

        return $tasks;
    }

    /**
     * Tim mot cong viec theo ID va thuoc ve user
     */
    public function findByIdAndUser(int $id, int $userId): ?array
    {
        $sql = "SELECT t.*,
                       p.name AS project_name,
                       p.color AS project_color
                FROM {$this->table} t
                LEFT JOIN projects p ON t.project_id = p.id
                WHERE t.id = :id AND t.user_id = :user_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId,
        ]);

        $task = $stmt->fetch();
        if (!$task) {
            return null;
        }

        $tagsMap = $this->getTagsForTasks([(int)$task['id']]);
        $task['tags'] = $tagsMap[(int)$task['id']] ?? [];

        return $task;
    }

    /**
     * Tao moi cong viec
     */
    public function create(array $data): int
    {
        $this->db->beginTransaction();

        try {
            $sql = "INSERT INTO {$this->table}
                        (user_id, project_id, title, description, status, priority, due_date, created_at, updated_at)
                    VALUES
                        (:user_id, :project_id, :title, :description, :status, :priority, :due_date, NOW(), NOW())";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':user_id' => (int)$data['user_id'],
                ':project_id' => !empty($data['project_id']) ? (int)$data['project_id'] : null,
                ':title' => trim((string)$data['title']),
                ':description' => $data['description'] ?? null,
                ':status' => $data['status'] ?? 'pending',
                ':priority' => $data['priority'] ?? 'medium',
                ':due_date' => !empty($data['due_date']) ? $data['due_date'] : null,
            ]);

            $taskId = (int)$this->db->lastInsertId();

            if (isset($data['tag_ids']) && is_array($data['tag_ids'])) {
                $this->syncTags($taskId, $data['tag_ids']);
            }

            $this->db->commit();
            return $taskId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Cap nhat cong viec theo ID va user
     */
    public function updateByIdAndUser(int $id, int $userId, array $data): bool
    {
        $this->db->beginTransaction();

        try {
            $sql = "UPDATE {$this->table}
                    SET project_id = :project_id,
                        title = :title,
                        description = :description,
                        status = :status,
                        priority = :priority,
                        due_date = :due_date,
                        updated_at = NOW()
                    WHERE id = :id AND user_id = :user_id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':project_id' => !empty($data['project_id']) ? (int)$data['project_id'] : null,
                ':title' => trim((string)$data['title']),
                ':description' => $data['description'] ?? null,
                ':status' => $data['status'] ?? 'pending',
                ':priority' => $data['priority'] ?? 'medium',
                ':due_date' => !empty($data['due_date']) ? $data['due_date'] : null,
                ':id' => $id,
                ':user_id' => $userId,
            ]);

            $updated = $stmt->rowCount() > 0 || $this->findByIdAndUser($id, $userId) !== null;

            if (!$updated) {
                $this->db->rollBack();
                return false;
            }

            if (array_key_exists('tag_ids', $data)) {
                $tagIds = is_array($data['tag_ids']) ? $data['tag_ids'] : [];
                $this->syncTags($id, $tagIds);
            }

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Cap nhat nhanh trang thai cong viec
     */
    public function updateStatus(int $id, int $userId, string $status): bool
    {
        $allowed = ['pending', 'in_progress', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $sql = "UPDATE {$this->table}
                SET status = :status, updated_at = NOW()
                WHERE id = :id AND user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':status' => $status,
            ':id' => $id,
            ':user_id' => $userId,
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Xoa cong viec theo ID va user
     */
    public function deleteByIdAndUser(int $id, int $userId): bool
    {
        $this->db->beginTransaction();

        try {
            $check = $this->findByIdAndUser($id, $userId);
            if (!$check) {
                $this->db->rollBack();
                return false;
            }

            $delTags = $this->db->prepare("DELETE FROM task_tags WHERE task_id = :task_id");
            $delTags->execute([':task_id' => $id]);

            $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id AND user_id = :user_id");
            $stmt->execute([
                ':id' => $id,
                ':user_id' => $userId,
            ]);

            $this->db->commit();
            return $stmt->rowCount() > 0;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Thong ke so luong cong viec theo trang thai cua user
     */
    public function countByStatus(int $userId): array
    {
        $sql = "SELECT status, COUNT(*) AS total
                FROM {$this->table}
                WHERE user_id = :user_id
                GROUP BY status";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        $counts = [
            'all' => 0,
            'pending' => 0,
            'in_progress' => 0,
            'completed' => 0,
            'cancelled' => 0,
        ];

        foreach ($stmt->fetchAll() as $row) {
            $st = (string)$row['status'];
            $total = (int)$row['total'];
            if (array_key_exists($st, $counts)) {
                $counts[$st] = $total;
            }
            $counts['all'] += $total;
        }

        return $counts;
    }

    /**
     * Lay danh sach du an cua user de phuc vu form loc/tao/sua task
     */
    public function getProjectsByUser(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT id, name, color FROM projects WHERE user_id = :user_id ORDER BY name ASC");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Lay danh sach nhan cua user de phuc vu form loc/tao/sua task
     */
    public function getTagsByUser(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT id, name, color FROM tags WHERE user_id = :user_id ORDER BY name ASC");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Dong bo nhan cho mot cong viec
     */
    private function syncTags(int $taskId, array $tagIds): void
    {
        $del = $this->db->prepare("DELETE FROM task_tags WHERE task_id = :task_id");
        $del->execute([':task_id' => $taskId]);

        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $tagIds), fn($id) => $id > 0)));
        if (empty($cleanIds)) {
            return;
        }

        $ins = $this->db->prepare("INSERT IGNORE INTO task_tags (task_id, tag_id) VALUES (:task_id, :tag_id)");
        foreach ($cleanIds as $tagId) {
            $ins->execute([
                ':task_id' => $taskId,
                ':tag_id' => $tagId,
            ]);
        }
    }

    /**
     * Lay nhan theo danh sach task_id
     */
    private function getTagsForTasks(array $taskIds): array
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $taskIds), fn($id) => $id > 0)));
        if (empty($cleanIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));
        $sql = "SELECT tt.task_id, tg.id, tg.name, tg.color
                FROM task_tags tt
                INNER JOIN tags tg ON tt.tag_id = tg.id
                WHERE tt.task_id IN ({$placeholders})
                ORDER BY tg.name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($cleanIds);

        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $tid = (int)$row['task_id'];
            $map[$tid][] = [
                'id' => (int)$row['id'],
                'name' => $row['name'],
                'color' => $row['color'],
            ];
        }

        return $map;
    }
}