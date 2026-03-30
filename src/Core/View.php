<?php

namespace App\Core;

class View
{
    private static string $basePath = __DIR__ . '/../../templates/';

    public static function render(string $template, array $data = [], ?string $layout = 'layouts/app'): void
    {
        extract($data);

        $content = self::capture($template, $data);

        if ($layout) {
            $data['content'] = $content;
            extract($data);
            require self::$basePath . $layout . '.php';
        } else {
            echo $content;
        }
    }

    public static function capture(string $template, array $data = []): string
    {
        extract($data);
        ob_start();
        require self::$basePath . $template . '.php';
        return ob_get_clean();
    }

    public static function partial(string $template, array $data = []): void
    {
        extract($data);
        require self::$basePath . $template . '.php';
    }

    public static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    public static function csrf(): string
    {
        $token = Session::getCsrfToken();
        return '<input type="hidden" name="_csrf_token" value="' . self::e($token) . '">';
    }

    public static function url(string $path = ''): string
    {
        $baseUrl = $_ENV['APP_URL'] ?? 'http://localhost:8000';
        return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
    }

    public static function asset(string $path): string
    {
        return self::url($path);
    }

    public static function old(string $key, string $default = ''): string
    {
        return self::e(Session::getFlash('old_' . $key, $default));
    }

    public static function error(string $key): ?string
    {
        $errors = Session::getFlash('errors', []);
        return $errors[$key] ?? null;
    }

    public static function errors(): array
    {
        return Session::getFlash('errors', []);
    }

    public static function success(): ?string
    {
        return Session::getFlash('success');
    }

    public static function formatDate(string $date, string $format = 'd.m.Y H:i'): string
    {
        return date($format, strtotime($date));
    }
}
