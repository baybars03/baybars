<?php

declare(strict_types=1);

// Autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

// Start session
\App\Core\Session::start();

// Set timezone
date_default_timezone_set('Europe/Istanbul');

// Error handling
$appConfig = require __DIR__ . '/../config/app.php';
if ($appConfig['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Initialize router
$router = new \App\Core\Router();

// Register middleware
$router->addMiddleware('auth', function () {
    if (!\App\Core\Auth::check()) {
        header('Location: /giris');
        return false;
    }
    return true;
});

$router->addMiddleware('guest', function () {
    if (\App\Core\Auth::check()) {
        header('Location: /panel');
        return false;
    }
    return true;
});

$router->addMiddleware('admin', function () {
    if (!\App\Core\Auth::isAdmin()) {
        http_response_code(403);
        \App\Core\View::render('pages/errors/403');
        return false;
    }
    return true;
});

$router->addMiddleware('coach', function () {
    if (!\App\Core\Auth::isCoach() && !\App\Core\Auth::isAdmin()) {
        http_response_code(403);
        \App\Core\View::render('pages/errors/403');
        return false;
    }
    return true;
});

$router->addMiddleware('student', function () {
    if (!\App\Core\Auth::isStudent()) {
        http_response_code(403);
        \App\Core\View::render('pages/errors/403');
        return false;
    }
    return true;
});

// ---- PUBLIC ROUTES ----
$router->get('/', [\App\Controllers\HomeController::class, 'index']);
$router->get('/giris', [\App\Controllers\AuthController::class, 'loginForm'], ['guest']);
$router->post('/giris', [\App\Controllers\AuthController::class, 'login'], ['guest']);
$router->get('/kayit', [\App\Controllers\AuthController::class, 'registerForm'], ['guest']);
$router->post('/kayit', [\App\Controllers\AuthController::class, 'register'], ['guest']);
$router->get('/cikis', [\App\Controllers\AuthController::class, 'logout']);

// ---- AUTHENTICATED ROUTES ----
$router->get('/panel', [\App\Controllers\DashboardController::class, 'index'], ['auth']);
$router->get('/profil', [\App\Controllers\ProfileController::class, 'edit'], ['auth']);
$router->post('/profil', [\App\Controllers\ProfileController::class, 'update'], ['auth']);

// AI Coach
$router->get('/ai-koc', [\App\Controllers\AICoachController::class, 'index'], ['auth', 'student']);
$router->post('/ai-koc/mesaj', [\App\Controllers\AICoachController::class, 'sendMessage'], ['auth', 'student']);
$router->get('/ai-koc/gecmis', [\App\Controllers\AICoachController::class, 'history'], ['auth', 'student']);
$router->post('/ai-koc/yeni-sohbet', [\App\Controllers\AICoachController::class, 'newConversation'], ['auth', 'student']);

// Study Plans
$router->get('/ders-plani', [\App\Controllers\StudyPlanController::class, 'index'], ['auth', 'student']);
$router->get('/ders-plani/olustur', [\App\Controllers\StudyPlanController::class, 'create'], ['auth', 'student']);
$router->post('/ders-plani/olustur', [\App\Controllers\StudyPlanController::class, 'store'], ['auth', 'student']);
$router->post('/ders-plani/ai-olustur', [\App\Controllers\StudyPlanController::class, 'aiGenerate'], ['auth', 'student']);
$router->get('/ders-plani/{id}', [\App\Controllers\StudyPlanController::class, 'show'], ['auth', 'student']);
$router->post('/ders-plani/gorev-tamamla', [\App\Controllers\StudyPlanController::class, 'toggleTask'], ['auth', 'student']);

// Coaches
$router->get('/koclar', [\App\Controllers\CoachController::class, 'index'], ['auth']);
$router->get('/koclar/{id}', [\App\Controllers\CoachController::class, 'show'], ['auth']);

// Appointments
$router->get('/randevular', [\App\Controllers\AppointmentController::class, 'index'], ['auth']);
$router->post('/randevu/olustur', [\App\Controllers\AppointmentController::class, 'store'], ['auth', 'student']);
$router->post('/randevu/durum', [\App\Controllers\AppointmentController::class, 'updateStatus'], ['auth']);
$router->get('/randevu/video/{id}', [\App\Controllers\AppointmentController::class, 'video'], ['auth']);

// Coach availability
$router->get('/musaitlik', [\App\Controllers\CoachController::class, 'availability'], ['auth', 'coach']);
$router->post('/musaitlik', [\App\Controllers\CoachController::class, 'updateAvailability'], ['auth', 'coach']);

// Messages
$router->get('/mesajlar', [\App\Controllers\MessageController::class, 'index'], ['auth']);
$router->get('/mesajlar/{id}', [\App\Controllers\MessageController::class, 'conversation'], ['auth']);
$router->post('/mesajlar/gonder', [\App\Controllers\MessageController::class, 'send'], ['auth']);
$router->get('/mesajlar/yeni/{id}', [\App\Controllers\MessageController::class, 'fetchNew'], ['auth']);

// ---- ADMIN ROUTES ----
$router->get('/admin', [\App\Controllers\AdminController::class, 'dashboard'], ['auth', 'admin']);
$router->get('/admin/kullanicilar', [\App\Controllers\AdminController::class, 'users'], ['auth', 'admin']);
$router->get('/admin/koclar', [\App\Controllers\AdminController::class, 'coaches'], ['auth', 'admin']);
$router->post('/admin/koc-onayla/{id}', [\App\Controllers\AdminController::class, 'approveCoach'], ['auth', 'admin']);
$router->post('/admin/koc-reddet/{id}', [\App\Controllers\AdminController::class, 'rejectCoach'], ['auth', 'admin']);

// Dispatch
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$router->dispatch($method, $uri);
