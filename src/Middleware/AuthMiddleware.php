<?php

namespace App\Middleware;

use App\Core\Auth;

class AuthMiddleware
{
    public static function handle(): bool
    {
        if (!Auth::check()) {
            header('Location: /giris');
            exit;
        }
        return true;
    }
}
