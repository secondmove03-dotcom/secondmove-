
<?php

// =====================================
// SESSION
// =====================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// =====================================
// KONFIGURASI APLIKASI
// =====================================

if (!defined('BASE_URL')) {
    define('BASE_URL', '/secondmove/public');
}


// =====================================
// MEMANGGIL HELPERS
// =====================================

$helpersPath = __DIR__ . '/helpers.php';

if (file_exists($helpersPath)) {
    require_once $helpersPath;
}


// =====================================
// HELPER CADANGAN
// =====================================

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

if (!function_exists('set_flash')) {
    function set_flash(string $type, string $message): void
    {
        $_SESSION['_flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
}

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

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(string $token): bool
    {
        return isset($_SESSION['_csrf_token'])
            && $token !== ''
            && hash_equals($_SESSION['_csrf_token'], $token);
    }
}


// =====================================
// KONEKSI DATABASE
// =====================================

require_once dirname(__DIR__) . '/config/database.php';
