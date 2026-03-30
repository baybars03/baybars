<?php

namespace App\Models;

use App\Core\Database;

class CoachProfile
{
    private static function db(): Database
    {
        return Database::getInstance();
    }

    public static function findByUserId(int $userId): ?array
    {
        return self::db()->fetch('SELECT * FROM coach_profiles WHERE user_id = ?', [$userId]);
    }

    public static function createOrUpdate(int $userId, array $data): void
    {
        $existing = self::findByUserId($userId);

        if ($existing) {
            self::db()->update('coach_profiles', $data, 'user_id = ?', [$userId]);
        } else {
            $data['user_id'] = $userId;
            self::db()->insert('coach_profiles', $data);
        }
    }

    public static function getApprovedCoaches(array $filters = []): array
    {
        $sql = 'SELECT u.id, u.name, u.email, u.avatar, cp.*
                FROM users u
                JOIN coach_profiles cp ON u.id = cp.user_id
                WHERE cp.is_approved = 1 AND u.is_active = 1';
        $params = [];

        if (!empty($filters['expertise'])) {
            $sql .= ' AND cp.expertise LIKE ?';
            $params[] = '%' . $filters['expertise'] . '%';
        }

        if (!empty($filters['min_price'])) {
            $sql .= ' AND cp.hourly_rate >= ?';
            $params[] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= ' AND cp.hourly_rate <= ?';
            $params[] = $filters['max_price'];
        }

        $sortOptions = [
            'rating' => 'cp.rating DESC',
            'price_low' => 'cp.hourly_rate ASC',
            'price_high' => 'cp.hourly_rate DESC',
            'sessions' => 'cp.total_sessions DESC',
        ];

        $sort = $filters['sort'] ?? 'rating';
        $sql .= ' ORDER BY ' . ($sortOptions[$sort] ?? $sortOptions['rating']);

        return self::db()->fetchAll($sql, $params);
    }

    public static function getWithUser(int $userId): ?array
    {
        return self::db()->fetch(
            'SELECT u.*, cp.bio, cp.expertise, cp.hourly_rate, cp.is_approved, cp.rating, cp.total_sessions
             FROM users u
             JOIN coach_profiles cp ON u.id = cp.user_id
             WHERE u.id = ?',
            [$userId]
        );
    }

    public static function getPendingCoaches(): array
    {
        return self::db()->fetchAll(
            'SELECT u.*, cp.*
             FROM users u
             JOIN coach_profiles cp ON u.id = cp.user_id
             WHERE cp.is_approved = 0
             ORDER BY u.created_at DESC'
        );
    }

    public static function approve(int $userId): void
    {
        self::db()->update('coach_profiles', ['is_approved' => 1], 'user_id = ?', [$userId]);
    }

    public static function reject(int $userId): void
    {
        self::db()->update('coach_profiles', ['is_approved' => 0], 'user_id = ?', [$userId]);
    }
}
