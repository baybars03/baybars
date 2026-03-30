<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\Payment;

class PaymentController
{
    public function index(): void
    {
        $userId = Auth::id();

        if (Auth::isStudent()) {
            $payments = Payment::getByStudent($userId);
        } else {
            $payments = Payment::getByCoach($userId);
        }

        View::render('pages/payments/list', [
            'payments' => $payments,
        ]);
    }
}
