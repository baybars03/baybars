<?php

namespace App\Models;

use App\Core\Database;

class StudentProfile
{
    private static function db(): Database
    {
        return Database::getInstance();
    }

    public static function findByUserId(int $userId): ?array
    {
        return self::db()->fetch('SELECT * FROM student_profiles WHERE user_id = ?', [$userId]);
    }

    public static function createOrUpdate(int $userId, array $data): void
    {
        $existing = self::findByUserId($userId);

        if ($existing) {
            self::db()->update('student_profiles', $data, 'user_id = ?', [$userId]);
        } else {
            $data['user_id'] = $userId;
            self::db()->insert('student_profiles', $data);
        }
    }

    public static function getWithUser(int $userId): ?array
    {
        return self::db()->fetch(
            'SELECT u.*, sp.school_name, sp.grade, sp.target_department, sp.strengths, sp.weaknesses, sp.study_preferences
             FROM users u
             LEFT JOIN student_profiles sp ON u.id = sp.user_id
             WHERE u.id = ?',
            [$userId]
        );
    }
}
