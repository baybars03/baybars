<?php

namespace App\Models;

use App\Core\Database;

class User
{
    private static function db(): Database
    {
        return Database::getInstance();
    }

    public static function find(int $id): ?array
    {
        return self::db()->fetch('SELECT * FROM users WHERE id = ?', [$id]);
    }

    public static function findByEmail(string $email): ?array
    {
        return self::db()->fetch('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public static function create(array $data): int
    {
        return self::db()->insert('users', [
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
            'name' => $data['name'],
            'role' => $data['role'],
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function update(int $id, array $data): int
    {
        return self::db()->update('users', $data, 'id = ?', [$id]);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function all(int $limit = 50, int $offset = 0): array
    {
        return self::db()->fetchAll(
            'SELECT * FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?',
            [$limit, $offset]
        );
    }

    public static function count(): int
    {
        $result = self::db()->fetch('SELECT COUNT(*) as total FROM users');
        return (int) ($result['total'] ?? 0);
    }

    public static function countByRole(string $role): int
    {
        $result = self::db()->fetch('SELECT COUNT(*) as total FROM users WHERE role = ?', [$role]);
        return (int) ($result['total'] ?? 0);
    }
}
