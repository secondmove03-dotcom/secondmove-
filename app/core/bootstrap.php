
<?php
/**
 * SECONDMOVE - APPLICATION BOOTSTRAP
 *
 * Prompt AI:
 * Tambahkan session timeout otomatis selama 30 menit tidak aktif
 * dan pengaturan cookie session yang aman tanpa mengubah helper,
 * konfigurasi aplikasi, CSRF, maupun koneksi database yang tersedia.
 */

// =====================================
// SESSION CONFIGURATION
// =====================================

$sessionTimeout = 1800; // 30 menit

if (session_status() === PHP_SESSION_NONE) {

    // Pengaturan cookie session.
    $isSecure = (
        isset($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== 'off'
    );

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', (string) $sessionTimeout);

    session_start();

    // Periksa batas waktu tidak aktif.
    $lastActivity = $_SESSION['_last_activity'] ?? null;

    if (
        $lastActivity !== null
        && (
            !is_numeric($lastActivity)
            || (time() - (int) $lastActivity) >= $sessionTimeout
        )
    ) {
        // Hapus seluruh data session yang sudah kedaluwarsa.
        $_SESSION = [];

        // Ganti ID session dan hapus data session lama.
        session_regenerate_id(true);
    }

    // Catat aktivitas terakhir.
    $_SESSION['_last_activity'] = time();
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
