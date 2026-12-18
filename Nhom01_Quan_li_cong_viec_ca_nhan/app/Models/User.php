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

    public function setRecoveryCode(int $userId, string $recoveryCode): bool
    {
        $st = $this->db->prepare('UPDATE users SET recovery_code_hash = ? WHERE id = ?');
        return $st->execute([password_hash($recoveryCode, PASSWORD_DEFAULT), $userId]);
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
}
