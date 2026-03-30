<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\View;
use App\Models\Appointment;
use App\Models\CoachProfile;
use App\Models\Payment;
use App\Models\User;

class AdminController
{
    public function dashboard(): void
    {
        $stats = [
            'total_users' => User::count(),
            'total_students' => User::countByRole('ogrenci'),
            'total_coaches' => User::countByRole('koc'),
            'pending_appointments' => Appointment::countByStatus('beklemede'),
            'total_revenue' => Payment::getTotalRevenue(),
            'pending_coaches' => count(CoachProfile::getPendingCoaches()),
        ];

        View::render('pages/admin/dashboard', [
            'stats' => $stats,
        ], 'layouts/admin');
    }

    public function users(): void
    {
        $users = User::all();

        View::render('pages/admin/users', [
            'users' => $users,
        ], 'layouts/admin');
    }

    public function coaches(): void
    {
        $pendingCoaches = CoachProfile::getPendingCoaches();
        $approvedCoaches = CoachProfile::getApprovedCoaches();

        View::render('pages/admin/coaches', [
            'pending_coaches' => $pendingCoaches,
            'approved_coaches' => $approvedCoaches,
        ], 'layouts/admin');
    }

    public function approveCoach(string $id): void
    {
        if (!Session::verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
            Session::flash('error', 'Gecersiz istek.');
            header('Location: /admin/koclar');
            exit;
        }

        CoachProfile::approve((int) $id);
        Session::flash('success', 'Koc onaylandi.');
        header('Location: /admin/koclar');
        exit;
    }

    public function rejectCoach(string $id): void
    {
        if (!Session::verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
            Session::flash('error', 'Gecersiz istek.');
            header('Location: /admin/koclar');
            exit;
        }

        CoachProfile::reject((int) $id);
        Session::flash('success', 'Koc reddedildi.');
        header('Location: /admin/koclar');
        exit;
    }
}
