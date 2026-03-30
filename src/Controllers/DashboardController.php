<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\Appointment;
use App\Models\CoachProfile;
use App\Models\Message;
use App\Models\StudyPlan;
use App\Models\AIConversation;

class DashboardController
{
    public function index(): void
    {
        $userId = Auth::id();
        $role = Auth::role();

        if ($role === 'admin') {
            header('Location: /admin');
            exit;
        }

        $data = [
            'user' => Auth::user(),
            'upcoming_appointments' => Appointment::getUpcoming($userId),
            'unread_messages' => Message::getUnreadCount($userId),
        ];

        if ($role === 'ogrenci') {
            $data['study_plans'] = StudyPlan::getStudentPlans($userId);
            $data['ai_conversations'] = AIConversation::getStudentConversations($userId);
            View::render('pages/dashboard/student', $data);
        } else {
            $data['coach_profile'] = CoachProfile::findByUserId($userId);
            $data['appointments'] = Appointment::getCoachAppointments($userId);
            View::render('pages/dashboard/coach', $data);
        }
    }
}
