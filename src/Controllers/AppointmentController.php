<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\View;
use App\Models\Appointment;
use App\Services\JitsiService;

class AppointmentController
{
    public function index(): void
    {
        $userId = Auth::id();

        if (Auth::isStudent()) {
            $appointments = Appointment::getStudentAppointments($userId);
        } else {
            $appointments = Appointment::getCoachAppointments($userId);
        }

        View::render('pages/appointments/list', [
            'appointments' => $appointments,
        ]);
    }

    public function store(): void
    {
        if (!Session::verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
            Session::flash('error', 'Gecersiz istek.');
            header('Location: /koclar');
            exit;
        }

        $studentId = Auth::id();
        $coachId = (int) ($_POST['coach_id'] ?? 0);
        $scheduledAt = $_POST['scheduled_at'] ?? '';
        $notes = trim($_POST['notes'] ?? '');

        if (!$coachId || !$scheduledAt) {
            Session::flash('error', 'Lutfen tum alanlari doldurun.');
            header('Location: /koclar/' . $coachId);
            exit;
        }

        $appointmentId = Appointment::create([
            'student_id' => $studentId,
            'coach_id' => $coachId,
            'scheduled_at' => $scheduledAt,
            'duration_minutes' => 60,
            'notes' => $notes,
        ]);

        Session::flash('success', 'Randevu talebiniz olusturuldu.');
        header('Location: /randevular');
        exit;
    }

    public function updateStatus(): void
    {
        if (!Session::verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
            Session::flash('error', 'Gecersiz istek.');
            header('Location: /randevular');
            exit;
        }

        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $status = $_POST['status'] ?? '';

        $validStatuses = ['onaylandi', 'iptal', 'tamamlandi'];
        if (!in_array($status, $validStatuses)) {
            Session::flash('error', 'Gecersiz durum.');
            header('Location: /randevular');
            exit;
        }

        $appointment = Appointment::find($appointmentId);
        if (!$appointment) {
            Session::flash('error', 'Randevu bulunamadi.');
            header('Location: /randevular');
            exit;
        }

        // Verify permission
        $userId = Auth::id();
        if ($appointment['student_id'] !== $userId && $appointment['coach_id'] !== $userId) {
            Session::flash('error', 'Bu islemi yapmaya yetkiniz yok.');
            header('Location: /randevular');
            exit;
        }

        Appointment::updateStatus($appointmentId, $status);
        Session::flash('success', 'Randevu durumu guncellendi.');
        header('Location: /randevular');
        exit;
    }

    public function video(string $id): void
    {
        $appointment = Appointment::getWithDetails((int) $id);

        if (!$appointment) {
            http_response_code(404);
            View::render('pages/errors/404');
            return;
        }

        $userId = Auth::id();
        if ($appointment['student_id'] !== $userId && $appointment['coach_id'] !== $userId) {
            http_response_code(403);
            View::render('pages/errors/403');
            return;
        }

        $jitsi = new JitsiService();
        $config = $jitsi->getEmbedConfig(
            $appointment['jitsi_room_id'],
            Auth::name()
        );

        View::render('pages/appointments/video', [
            'appointment' => $appointment,
            'jitsi_config' => $config,
        ]);
    }
}
