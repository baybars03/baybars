<?php

namespace App\Models;

use App\Core\Database;

class Appointment
{
    private static function db(): Database
    {
        return Database::getInstance();
    }

    public static function find(int $id): ?array
    {
        return self::db()->fetch('SELECT * FROM appointments WHERE id = ?', [$id]);
    }

    public static function create(array $data): int
    {
        $roomId = 'appointment_' . uniqid() . '_' . bin2hex(random_bytes(4));

        return self::db()->insert('appointments', [
            'student_id' => $data['student_id'],
            'coach_id' => $data['coach_id'],
            'scheduled_at' => $data['scheduled_at'],
            'duration_minutes' => $data['duration_minutes'] ?? 60,
            'status' => 'beklemede',
            'jitsi_room_id' => $roomId,
            'notes' => $data['notes'] ?? '',
        ]);
    }

    public static function updateStatus(int $id, string $status): void
    {
        self::db()->update('appointments', ['status' => $status], 'id = ?', [$id]);
    }

    public static function getStudentAppointments(int $studentId): array
    {
        return self::db()->fetchAll(
            'SELECT a.*, u.name as coach_name
             FROM appointments a
             JOIN users u ON a.coach_id = u.id
             WHERE a.student_id = ?
             ORDER BY a.scheduled_at DESC',
            [$studentId]
        );
    }

    public static function getCoachAppointments(int $coachId): array
    {
        return self::db()->fetchAll(
            'SELECT a.*, u.name as student_name
             FROM appointments a
             JOIN users u ON a.student_id = u.id
             WHERE a.coach_id = ?
             ORDER BY a.scheduled_at DESC',
            [$coachId]
        );
    }

    public static function getWithDetails(int $id): ?array
    {
        return self::db()->fetch(
            'SELECT a.*,
                    s.name as student_name, s.email as student_email,
                    c.name as coach_name, c.email as coach_email
             FROM appointments a
             JOIN users s ON a.student_id = s.id
             JOIN users c ON a.coach_id = c.id
             WHERE a.id = ?',
            [$id]
        );
    }

    public static function countByStatus(string $status): int
    {
        $result = self::db()->fetch('SELECT COUNT(*) as total FROM appointments WHERE status = ?', [$status]);
        return (int) ($result['total'] ?? 0);
    }

    public static function getUpcoming(int $userId): array
    {
        return self::db()->fetchAll(
            'SELECT a.*, 
                    CASE WHEN a.student_id = ? THEN c.name ELSE s.name END as other_name
             FROM appointments a
             JOIN users s ON a.student_id = s.id
             JOIN users c ON a.coach_id = c.id
             WHERE (a.student_id = ? OR a.coach_id = ?)
               AND a.status IN ("beklemede", "onaylandi")
               AND a.scheduled_at >= NOW()
             ORDER BY a.scheduled_at ASC
             LIMIT 5',
            [$userId, $userId, $userId]
        );
    }
}
