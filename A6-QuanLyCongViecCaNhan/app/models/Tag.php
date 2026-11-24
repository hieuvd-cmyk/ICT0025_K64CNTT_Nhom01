<?php
/**
 * Model Tag - truy vấn dữ liệu nhãn
 * Bảng: tags(id, user_id, name, color, created_at)
 *       task_tags(task_id, tag_id)  -- bảng nối công việc và nhãn
 * Giả định: lớp cha Model có thuộc tính $this->db là đối tượng PDO.
 */
class Tag extends Model
{
    public function getAllByUser($userId)
    {
        $sql = "SELECT g.*, COUNT(tt.task_id) AS task_count
                FROM tags g
                LEFT JOIN task_tags tt ON tt.tag_id = g.id
                WHERE g.user_id = :uid
                GROUP BY g.id
                ORDER BY g.name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByUser($id, $userId)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM tags WHERE id = :id AND user_id = :uid LIMIT 1"
        );
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createTag($userId, $name, $color)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO tags (user_id, name, color, created_at)
             VALUES (:uid, :name, :color, NOW())"
        );
        $stmt->execute([':uid' => $userId, ':name' => $name, ':color' => $color]);
        return $this->db->lastInsertId();
    }

    public function updateTag($id, $userId, $name, $color)
    {
        $stmt = $this->db->prepare(
            "UPDATE tags SET name = :name, color = :color
             WHERE id = :id AND user_id = :uid"
        );
        return $stmt->execute([
            ':name' => $name, ':color' => $color, ':id' => $id, ':uid' => $userId,
        ]);
    }

    /** Xóa nhãn và gỡ nhãn khỏi các công việc đang gắn. */
    public function deleteTag($id, $userId)
    {
        if (!$this->findByUser($id, $userId)) {
            return false;
        }
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("DELETE FROM task_tags WHERE tag_id = :id");
            $stmt->execute([':id' => $id]);

            $stmt = $this->db->prepare("DELETE FROM tags WHERE id = :id AND user_id = :uid");
            $stmt->execute([':id' => $id, ':uid' => $userId]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function nameExists($userId, $name, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM tags WHERE user_id = :uid AND name = :name";
        $params = [':uid' => $userId, ':name' => $name];
        if ($excludeId) {
            $sql .= " AND id <> :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
}
