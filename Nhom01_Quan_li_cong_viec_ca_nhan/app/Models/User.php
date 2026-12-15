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
            'SELECT u.id, u.full_name, u.email, u.avatar, r.name AS role, u.created_at
             FROM users u JOIN roles r ON r.id = u.role_id ORDER BY u.id ASC'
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

    public function updateAvatar(int $userId, string $filename): bool
    {
        $st = $this->db->prepare('UPDATE users SET avatar = ? WHERE id = ?');
        return $st->execute([$filename, $userId]);
    }
}
