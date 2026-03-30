<?php

namespace App\Models;

use App\Core\Database;

class Payment
{
    private static function db(): Database
    {
        return Database::getInstance();
    }

    public static function create(array $data): int
    {
        return self::db()->insert('payments', [
            'student_id' => $data['student_id'],
            'coach_id' => $data['coach_id'],
            'appointment_id' => $data['appointment_id'] ?? null,
            'amount' => $data['amount'],
            'status' => $data['status'] ?? 'beklemede',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function getByStudent(int $studentId): array
    {
        return self::db()->fetchAll(
            'SELECT p.*, u.name as coach_name
             FROM payments p
             JOIN users u ON p.coach_id = u.id
             WHERE p.student_id = ?
             ORDER BY p.created_at DESC',
            [$studentId]
        );
    }

    public static function getByCoach(int $coachId): array
    {
        return self::db()->fetchAll(
            'SELECT p.*, u.name as student_name
             FROM payments p
             JOIN users u ON p.student_id = u.id
             WHERE p.coach_id = ?
             ORDER BY p.created_at DESC',
            [$coachId]
        );
    }

    public static function getTotalRevenue(): float
    {
        $result = self::db()->fetch("SELECT SUM(amount) as total FROM payments WHERE status = 'tamamlandi'");
        return (float) ($result['total'] ?? 0);
    }
}
