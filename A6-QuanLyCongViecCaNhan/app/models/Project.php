<?php
/**
 * Model Project - truy vấn dữ liệu dự án
 * Bảng: projects(id, user_id, name, description, color, created_at, updated_at)
 * Giả định: lớp cha Model có thuộc tính $this->db là đối tượng PDO.
 * Các hàm đặt tên riêng (xxxProject) để tránh trùng tên với hàm của lớp cha Model.
 */
class Project extends Model
{
    public function getAllByUser($userId)
    {
        $sql = "SELECT p.*, COUNT(t.id) AS task_count
                FROM projects p
                LEFT JOIN tasks t ON t.project_id = p.id
                WHERE p.user_id = :uid
                GROUP BY p.id
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByUser($id, $userId)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM projects WHERE id = :id AND user_id = :uid LIMIT 1"
        );
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createProject($userId, $name, $description, $color)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO projects (user_id, name, description, color, created_at, updated_at)
             VALUES (:uid, :name, :description, :color, NOW(), NOW())"
        );
        $stmt->execute([
            ':uid' => $userId,
            ':name' => $name,
            ':description' => $description,
            ':color' => $color,
        ]);
        return $this->db->lastInsertId();
    }

    public function updateProject($id, $userId, $name, $description, $color)
    {
        $stmt = $this->db->prepare(
            "UPDATE projects
             SET name = :name, description = :description, color = :color, updated_at = NOW()
             WHERE id = :id AND user_id = :uid"
        );
        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':color' => $color,
            ':id' => $id,
            ':uid' => $userId,
        ]);
    }

    /** Xóa dự án; các công việc thuộc dự án được chuyển về "không có dự án". */
    public function deleteProject($id, $userId)
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "UPDATE tasks SET project_id = NULL WHERE project_id = :id AND user_id = :uid"
            );
            $stmt->execute([':id' => $id, ':uid' => $userId]);

            $stmt = $this->db->prepare(
                "DELETE FROM projects WHERE id = :id AND user_id = :uid"
            );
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
        $sql = "SELECT COUNT(*) FROM projects WHERE user_id = :uid AND name = :name";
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
