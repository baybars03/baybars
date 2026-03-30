<?php

namespace App\Core;

class Auth
{
    public static function login(array $user): void
    {
        Session::set('user_id', $user['id']);
        Session::set('user_role', $user['role']);
        Session::set('user_name', $user['name']);
        Session::set('user_email', $user['email']);
        session_regenerate_id(true);
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    public static function check(): bool
    {
        return Session::has('user_id');
    }

    public static function id(): ?int
    {
        return Session::get('user_id');
    }

    public static function role(): ?string
    {
        return Session::get('user_role');
    }

    public static function name(): ?string
    {
        return Session::get('user_name');
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        $db = Database::getInstance();
        return $db->fetch('SELECT * FROM users WHERE id = ?', [self::id()]);
    }

    public static function isStudent(): bool
    {
        return self::role() === 'ogrenci';
    }

    public static function isCoach(): bool
    {
        return self::role() === 'koc';
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function isPremium(): bool
    {
        if (!self::check()) {
            return false;
        }
        $db = Database::getInstance();
        $user = $db->fetch('SELECT is_premium FROM users WHERE id = ?', [self::id()]);
        return $user && (bool) $user['is_premium'];
    }
}
