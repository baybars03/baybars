<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\View;
use App\Models\CoachProfile;
use App\Models\StudentProfile;
use App\Models\User;

class ProfileController
{
    public function edit(): void
    {
        $userId = Auth::id();
        $user = User::find($userId);

        $profile = null;
        if (Auth::isStudent()) {
            $profile = StudentProfile::findByUserId($userId);
        } elseif (Auth::isCoach()) {
            $profile = CoachProfile::findByUserId($userId);
        }

        View::render('pages/profile/edit', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    public function update(): void
    {
        if (!Session::verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
            Session::flash('error', 'Gecersiz istek.');
            header('Location: /profil');
            exit;
        }

        $userId = Auth::id();

        // Update basic user info
        $userData = ['name' => trim($_POST['name'] ?? '')];
        if (!empty($userData['name'])) {
            User::update($userId, $userData);
            Session::set('user_name', $userData['name']);
        }

        // Update role-specific profile
        if (Auth::isStudent()) {
            StudentProfile::createOrUpdate($userId, [
                'school_name' => trim($_POST['school_name'] ?? ''),
                'grade' => (int) ($_POST['grade'] ?? 0),
                'target_department' => trim($_POST['target_department'] ?? ''),
                'strengths' => trim($_POST['strengths'] ?? ''),
                'weaknesses' => trim($_POST['weaknesses'] ?? ''),
                'study_preferences' => json_encode($_POST['study_preferences'] ?? []),
            ]);
        } elseif (Auth::isCoach()) {
            CoachProfile::createOrUpdate($userId, [
                'bio' => trim($_POST['bio'] ?? ''),
                'expertise' => trim($_POST['expertise'] ?? ''),
                'hourly_rate' => (float) ($_POST['hourly_rate'] ?? 0),
            ]);
        }

        Session::flash('success', 'Profil guncellendi.');
        header('Location: /profil');
        exit;
    }
}
