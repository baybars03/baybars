<?php

namespace App\Models;

use App\Core\Database;

class CoachAvailability
{
    private static function db(): Database
    {
        return Database::getInstance();
    }

    public static function getByCoach(int $coachId): array
    {
        return self::db()->fetchAll(
            'SELECT * FROM coach_availability WHERE coach_id = ? ORDER BY day_of_week ASC, start_time ASC',
            [$coachId]
        );
    }

    public static function setAvailability(int $coachId, array $slots): void
    {
        // Clear existing
        self::db()->delete('coach_availability', 'coach_id = ?', [$coachId]);

        // Insert new slots
        foreach ($slots as $slot) {
            self::db()->insert('coach_availability', [
                'coach_id' => $coachId,
                'day_of_week' => $slot['day_of_week'],
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
            ]);
        }
    }

    public static function getAvailableSlots(int $coachId, string $date): array
    {
        $dayOfWeek = (int) date('N', strtotime($date));

        $availability = self::db()->fetchAll(
            'SELECT * FROM coach_availability WHERE coach_id = ? AND day_of_week = ?',
            [$coachId, $dayOfWeek]
        );

        // Get existing appointments for this date
        $appointments = self::db()->fetchAll(
            "SELECT scheduled_at, duration_minutes FROM appointments 
             WHERE coach_id = ? AND DATE(scheduled_at) = ? AND status IN ('beklemede', 'onaylandi')",
            [$coachId, $date]
        );

        $bookedTimes = [];
        foreach ($appointments as $apt) {
            $start = strtotime($apt['scheduled_at']);
            $end = $start + ($apt['duration_minutes'] * 60);
            $bookedTimes[] = ['start' => $start, 'end' => $end];
        }

        $slots = [];
        foreach ($availability as $avail) {
            $slotStart = strtotime($date . ' ' . $avail['start_time']);
            $slotEnd = strtotime($date . ' ' . $avail['end_time']);

            // Generate hourly slots
            while ($slotStart + 3600 <= $slotEnd) {
                $isBooked = false;
                foreach ($bookedTimes as $booked) {
                    if ($slotStart < $booked['end'] && ($slotStart + 3600) > $booked['start']) {
                        $isBooked = true;
                        break;
                    }
                }

                if (!$isBooked) {
                    $slots[] = [
                        'time' => date('H:i', $slotStart),
                        'datetime' => date('Y-m-d H:i:s', $slotStart),
                    ];
                }

                $slotStart += 3600;
            }
        }

        return $slots;
    }
}
