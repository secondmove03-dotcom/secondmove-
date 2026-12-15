
<?php

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        );
    }
}


// Membuat URL aplikasi
if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $baseUrl = defined('BASE_URL')
            ? BASE_URL
            : '/secondmove/public';

        return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
    }
}


// Mengarahkan halaman
if (!function_exists('redirect')) {
    function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }
}


// Membuat token CSRF
if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }
}


// Memeriksa token CSRF
if (!function_exists('verify_csrf')) {
    function verify_csrf(string $token): bool
    {
        if (
            empty($_SESSION['_csrf_token']) ||
            empty($token)
        ) {
            return false;
        }

        return hash_equals(
            $_SESSION['_csrf_token'],
            $token
        );
    }
}


// Menyimpan pesan notifikasi
if (!function_exists('set_flash')) {
    function set_flash(string $type, string $message): void
    {
        $_SESSION['_flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
}


// Mengambil pesan notifikasi
if (!function_exists('get_flash')) {
    function get_flash(): ?array
    {
        if (!isset($_SESSION['_flash'])) {
            return null;
        }

        $flash = $_SESSION['_flash'];

        unset($_SESSION['_flash']);

        return $flash;
    }
}
