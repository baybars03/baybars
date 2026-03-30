<?php

namespace App\Middleware;

use App\Core\Auth;

class RoleMiddleware
{
    public static function handle(string $role): bool
    {
        if (Auth::role() !== $role) {
            http_response_code(403);
            echo 'Erisim reddedildi.';
            exit;
        }
        return true;
    }
}
