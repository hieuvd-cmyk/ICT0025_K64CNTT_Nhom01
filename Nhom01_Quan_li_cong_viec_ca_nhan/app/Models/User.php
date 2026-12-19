<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $st = $this->db->prepare(
            'SELECT u.*, r.name AS role FROM users u JOIN roles r ON r.id = u.role_id WHERE u.email = ? LIMIT 1'
        );
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $st = $this->db->prepare(
            'SELECT u.*, r.name AS role FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ? LIMIT 1'
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function all(): array
    {
        $st = $this->db->query(
            "SELECT u.id, u.full_name, u.email, u.avatar, r.name AS role, u.created_at,
                    COUNT(t.id) AS total_tasks,
                    SUM(CASE WHEN t.status = 'Hoàn thành' THEN 1 ELSE 0 END) AS done_tasks
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN tasks t ON t.user_id = u.id
             GROUP BY u.id, u.full_name, u.email, u.avatar, r.name, u.created_at
             ORDER BY u.id ASC"
        );
        return $st->fetchAll();
    }

    public function create(string $fullName, string $email, string $password, int $roleId = 2): int
    {
        $st = $this->db->prepare(
            'INSERT INTO users (role_id, full_name, email, password_hash) VALUES (?, ?, ?, ?)'
        );
        $st->execute([$roleId, $fullName, $email, password_hash($password, PASSWORD_DEFAULT)]);
        return (int)$this->db->lastInsertId();
    }

    public function updatePassword(int $userId, string $newPassword): bool
    {
        $st = $this->db->prepare('UPDATE users SET password_hash = ?, auth_version = auth_version + 1 WHERE id = ?');
        return $st->execute([password_hash($newPassword, PASSWORD_DEFAULT), $userId]);
    }

    public function updateAvatar(int $userId, string $filename): bool
    {
        $st = $this->db->prepare('UPDATE users SET avatar = ? WHERE id = ?');
        return $st->execute([$filename, $userId]);
    }

    public function updateRoleByName(int $userId, string $roleName): bool
    {
        $stRole = $this->db->prepare('SELECT id FROM roles WHERE name = ? LIMIT 1');
        $stRole->execute([$roleName]);
        $roleId = $stRole->fetchColumn();
        if (!$roleId) {
            return false;
        }

        $st = $this->db->prepare('UPDATE users SET role_id = ?, auth_version = auth_version + 1 WHERE id = ?');
        return $st->execute([(int)$roleId, $userId]);
    }

    public function delete(int $userId): bool
    {
        $st = $this->db->prepare('DELETE FROM users WHERE id = ?');
        return $st->execute([$userId]);
    }

    /**
     * Tìm kiếm / lọc / phân trang danh sách tài khoản cho admin.
     * @return array{rows: array<int,array>, total: int}
     */
    public function search(string $q, string $role, string $status, int $page, int $perPage): array
    {
        $where = [];
        $args = [];
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $where[] = '(u.full_name LIKE ? OR u.email LIKE ?)';
            $args[] = $like;
            $args[] = $like;
        }
        if ($role === 'admin' || $role === 'user') {
            $where[] = 'r.name = ?';
            $args[] = $role;
        }
        if ($status === 'active') {
            $where[] = 'u.is_active = 1';
        } elseif ($status === 'locked') {
            $where[] = 'u.is_active = 0';
        }
        $w = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $count = $this->db->prepare("SELECT COUNT(*) FROM users u JOIN roles r ON r.id = u.role_id $w");
        $count->execute($args);
        $total = (int)$count->fetchColumn();

        $limit = max(1, $perPage);
        $offset = max(0, ($page - 1) * $limit);
        $st = $this->db->prepare(
            "SELECT u.id, u.full_name, u.email, u.avatar, u.is_active, r.name AS role, u.created_at,
                    COUNT(t.id) AS total_tasks,
                    SUM(CASE WHEN t.status = 'Hoàn thành' THEN 1 ELSE 0 END) AS done_tasks
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN tasks t ON t.user_id = u.id
             $w
             GROUP BY u.id, u.full_name, u.email, u.avatar, u.is_active, r.name, u.created_at
             ORDER BY u.id ASC
             LIMIT $limit OFFSET $offset"
        );
        $st->execute($args);
        return ['rows' => $st->fetchAll(), 'total' => $total];
    }

    public function roleIdByName(string $roleName): ?int
    {
        $st = $this->db->prepare('SELECT id FROM roles WHERE name = ? LIMIT 1');
        $st->execute([$roleName]);
        $id = $st->fetchColumn();
        return $id ? (int)$id : null;
    }

    public function countActiveAdmins(): int
    {
        return (int)$this->db->query(
            "SELECT COUNT(*) FROM users u JOIN roles r ON r.id = u.role_id WHERE r.name = 'admin' AND u.is_active = 1"
        )->fetchColumn();
    }

    /** Khóa/mở khóa; tăng auth_version để mọi phiên đang đăng nhập bị thu hồi ngay. */
    public function setActive(int $userId, bool $active): bool
    {
        $st = $this->db->prepare('UPDATE users SET is_active = ?, auth_version = auth_version + 1 WHERE id = ?');
        return $st->execute([$active ? 1 : 0, $userId]);
    }

    /** Buộc đăng xuất mọi thiết bị của một tài khoản. */
    public function revokeSessions(int $userId): bool
    {
        $st = $this->db->prepare('UPDATE users SET auth_version = auth_version + 1 WHERE id = ?');
        return $st->execute([$userId]);
    }
}
