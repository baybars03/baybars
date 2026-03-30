<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;

class HomeController
{
    public function index(): void
    {
        if (Auth::check()) {
            header('Location: /panel');
            exit;
        }

        View::render('pages/home', [], 'layouts/auth');
    }
}
