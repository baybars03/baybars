<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\CoachProfile;
use App\Models\StudentProfile;
use App\Models\User;

class AuthController
{
    public function loginForm(): void
    {
        View::render('pages/login', [], 'layouts/auth');
    }

    public function login(): void
    {
        if (!Session::verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
            Session::flash('error', 'Gecersiz istek.');
            header('Location: /giris');
            exit;
        }

        $validator = new Validator($_POST);
        $validator->required('email', 'Email adresi zorunludur.')
                  ->email('email')
                  ->required('password', 'Sifre zorunludur.');

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            header('Location: /giris');
            exit;
        }

        $user = User::findByEmail($_POST['email']);

        if (!$user || !User::verifyPassword($_POST['password'], $user['password_hash'])) {
            Session::flash('error', 'Email veya sifre hatali.');
            header('Location: /giris');
            exit;
        }

        if (!$user['is_active']) {
            Session::flash('error', 'Hesabiniz devre disi birakilmistir.');
            header('Location: /giris');
            exit;
        }

        Auth::login($user);
        header('Location: /panel');
        exit;
    }

    public function registerForm(): void
    {
        View::render('pages/register', [], 'layouts/auth');
    }

    public function register(): void
    {
        if (!Session::verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
            Session::flash('error', 'Gecersiz istek.');
            header('Location: /kayit');
            exit;
        }

        $validator = new Validator($_POST);
        $validator->required('name', 'Ad soyad zorunludur.')
                  ->minLength('name', 2)
                  ->required('email', 'Email zorunludur.')
                  ->email('email')
                  ->unique('email', 'users', 'email')
                  ->required('password', 'Sifre zorunludur.')
                  ->minLength('password', 6, 'Sifre en az 6 karakter olmalidir.')
                  ->match('password', 'password_confirm', 'Sifreler eslesmiyoir.')
                  ->required('role', 'Rol secimi zorunludur.')
                  ->in('role', ['ogrenci', 'koc']);

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            foreach ($_POST as $key => $value) {
                if ($key !== 'password' && $key !== 'password_confirm') {
                    Session::flash('old_' . $key, $value);
                }
            }
            header('Location: /kayit');
            exit;
        }

        $userId = User::create([
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'password' => $_POST['password'],
            'role' => $_POST['role'],
        ]);

        // Create profile based on role
        if ($_POST['role'] === 'ogrenci') {
            StudentProfile::createOrUpdate($userId, [
                'school_name' => '',
                'grade' => 0,
                'target_department' => '',
                'strengths' => '',
                'weaknesses' => '',
                'study_preferences' => json_encode([]),
            ]);
        } elseif ($_POST['role'] === 'koc') {
            CoachProfile::createOrUpdate($userId, [
                'bio' => '',
                'expertise' => '',
                'hourly_rate' => 0,
                'is_approved' => 0,
                'rating' => 0,
                'total_sessions' => 0,
            ]);
        }

        $user = User::find($userId);
        Auth::login($user);

        Session::flash('success', 'Kayit basarili! Hosgeldiniz.');
        header('Location: /panel');
        exit;
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: /');
        exit;
    }
}
