<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\View;
use App\Models\CoachAvailability;
use App\Models\CoachProfile;

class CoachController
{
    public function index(): void
    {
        $filters = [
            'expertise' => $_GET['expertise'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'sort' => $_GET['sort'] ?? 'rating',
        ];

        $coaches = CoachProfile::getApprovedCoaches($filters);

        View::render('pages/coaches/list', [
            'coaches' => $coaches,
            'filters' => $filters,
        ]);
    }

    public function show(string $id): void
    {
        $coach = CoachProfile::getWithUser((int) $id);

        if (!$coach) {
            http_response_code(404);
            View::render('pages/errors/404');
            return;
        }

        $availability = CoachAvailability::getByCoach((int) $id);

        // Get available slots for the next 7 days
        $availableSlots = [];
        for ($i = 0; $i < 7; $i++) {
            $date = date('Y-m-d', strtotime("+{$i} days"));
            $slots = CoachAvailability::getAvailableSlots((int) $id, $date);
            if (!empty($slots)) {
                $availableSlots[$date] = $slots;
            }
        }

        View::render('pages/coaches/profile', [
            'coach' => $coach,
            'availability' => $availability,
            'available_slots' => $availableSlots,
        ]);
    }

    public function availability(): void
    {
        $userId = Auth::id();
        $availability = CoachAvailability::getByCoach($userId);

        View::render('pages/coaches/availability', [
            'availability' => $availability,
        ]);
    }

    public function updateAvailability(): void
    {
        if (!Session::verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
            Session::flash('error', 'Gecersiz istek.');
            header('Location: /musaitlik');
            exit;
        }

        $userId = Auth::id();
        $slots = [];

        if (isset($_POST['slots']) && is_array($_POST['slots'])) {
            foreach ($_POST['slots'] as $slot) {
                if (!empty($slot['day_of_week']) && !empty($slot['start_time']) && !empty($slot['end_time'])) {
                    $slots[] = [
                        'day_of_week' => (int) $slot['day_of_week'],
                        'start_time' => $slot['start_time'],
                        'end_time' => $slot['end_time'],
                    ];
                }
            }
        }

        CoachAvailability::setAvailability($userId, $slots);

        Session::flash('success', 'Musaitlik takvimi guncellendi.');
        header('Location: /musaitlik');
        exit;
    }
}
