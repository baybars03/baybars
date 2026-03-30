<?php

namespace App\Services;

use App\Models\Payment;

class PaymentService
{
    /**
     * Simple payment processing stub.
     * In production, integrate with a real payment gateway (iyzico, stripe, etc.)
     */
    public static function processPayment(int $studentId, int $coachId, int $appointmentId, float $amount): int
    {
        // Create payment record
        $paymentId = Payment::create([
            'student_id' => $studentId,
            'coach_id' => $coachId,
            'appointment_id' => $appointmentId,
            'amount' => $amount,
            'status' => 'tamamlandi', // Simulated success
        ]);

        return $paymentId;
    }

    public static function refund(int $paymentId): bool
    {
        // Stub for refund logic
        $db = \App\Core\Database::getInstance();
        $db->update('payments', ['status' => 'iade'], 'id = ?', [$paymentId]);
        return true;
    }
}
