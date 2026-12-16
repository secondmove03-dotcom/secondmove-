
<?php
/**
 * SECONDMOVE - AUTH API CONTROLLER
 *
 * Prompt AI:
 * Buat endpoint API autentikasi berbasis JSON untuk SecondMove,
 * meliputi login, registrasi, logout, dan pemeriksaan sesi.
 * Gunakan UserModel yang sudah tersedia, validasi server-side,
 * password_hash, password_verify, session, CSRF, dan HTTP status code.
 */

require_once __DIR__ . '/../models/UserModel.php';

class AuthApiController
{
    private PDO $db;
    private UserModel $userModel;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->userModel = new UserModel($db);
    }

    /**
     * Membaca input JSON atau form.
     */
    private function getInput(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (stripos($contentType, 'application/json') !== false) {
            $rawInput = file_get_contents('php://input');
            $data = json_decode($rawInput, true);

            return is_array($data) ? $data : [];
        }

        return $_POST;
    }

    /**
     * Mengirim response JSON.
     */
    private function respond(
        int $status,
        string $message,
        array $data = []
    ): void {
        http_response_code($status);

        header('Content-Type: application/json; charset=UTF-8');

        echo json_encode([
            'success' => $status >= 200 && $status < 300,
            'message' => $message,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    /**
     * Memastikan HTTP method sesuai.
     */
    private function requireMethod(string $method): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== $method) {
            header('Allow: ' . $method);

            $this->respond(
                405,
                'Metode request tidak diizinkan.'
            );
        }
    }

    /**
     * Validasi CSRF.
     */
    private function validateCsrf(array $input): void
    {
        $token = $input['csrf_token']
            ?? $input['_token']
            ?? $_SERVER['HTTP_X_CSRF_TOKEN']
            ?? '';

        if (!verify_csrf((string) $token)) {
            $this->respond(
                419,
                'Token CSRF tidak valid atau sesi telah kedaluwarsa.'
            );
        }
    }

    /**
     * LOGIN PENGGUNA
     * POST: email, password, csrf_token
     */
    public function login(): void
    {
        $this->requireMethod('POST');

        $input = $this->getInput();

        $this->validateCsrf($input);

        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';

        $errors = [];

        if ($email === '') {
            $errors['email'] = 'Email wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        } elseif (strlen($email) > 150) {
            $errors['email'] = 'Email maksimal 150 karakter.';
        }

        if ($password === '') {
            $errors['password'] = 'Password wajib diisi.';
        }

        if (!empty($errors)) {
            $this->respond(422, 'Validasi login gagal.', [
                'errors' => $errors
            ]);
        }

        try {
            $user = $this->userModel->findByEmail($email);

            if (
                !$user ||
                !password_verify($password, $user['password_hash'])
            ) {
                $this->respond(401, 'Email atau password salah.');
            }

            if ($user['account_status'] !== 'active') {
                $this->respond(403, 'Akun tidak aktif atau diblokir.');
            }

            if ($user['role'] !== 'user') {
                $this->respond(
                    403,
                    'Silakan masuk melalui halaman Admin.'
                );
            }

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'user_id' => (int) $user['user_id'],
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'whatsapp_number' => $user['whatsapp_number'] ?? '',
                'address' => $user['address'] ?? '',
                'profile_photo' => $user['profile_photo'] ?? '',
                'role' => $user['role'],
                'account_status' => $user['account_status']
            ];

            $_SESSION['_last_activity'] = time();

            $this->respond(200, 'Login berhasil.', [
                'user' => $_SESSION['user']
            ]);

        } catch (PDOException $e) {
            error_log('Auth API Login: ' . $e->getMessage());

            $this->respond(
                500,
                'Terjadi kesalahan pada server.'
            );
        }
    }

    /**
     * REGISTRASI PENGGUNA
     * POST: full_name, email, whatsapp_number,
     *       password, confirm_password, csrf_token
     */
    public function register(): void
    {
        $this->requireMethod('POST');

        $input = $this->getInput();

        $this->validateCsrf($input);

        $fullName = trim($input['full_name'] ?? '');
        $email = trim($input['email'] ?? '');
        $whatsappNumber = trim($input['whatsapp_number'] ?? '');
        $password = $input['password'] ?? '';
        $confirmPassword = $input['confirm_password'] ?? '';

        $errors = [];

        if ($fullName === '') {
            $errors['full_name'] = 'Nama lengkap wajib diisi.';
        } elseif (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 100) {
            $errors['full_name'] = 'Nama lengkap harus 3–100 karakter.';
        }

        if ($email === '') {
            $errors['email'] = 'Email wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        } elseif (strlen($email) > 150) {
            $errors['email'] = 'Email maksimal 150 karakter.';
        }

        if ($whatsappNumber === '') {
            $errors['whatsapp_number'] = 'Nomor WhatsApp wajib diisi.';
        } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $whatsappNumber)) {
            $errors['whatsapp_number'] = 'Nomor WhatsApp tidak valid.';
        }

        if ($password === '') {
            $errors['password'] = 'Password wajib diisi.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password minimal 8 karakter.';
        }

        if ($confirmPassword === '') {
            $errors['confirm_password'] = 'Konfirmasi password wajib diisi.';
        } elseif ($password !== $confirmPassword) {
            $errors['confirm_password'] = 'Konfirmasi password tidak sama.';
        }

        if (!empty($errors)) {
            $this->respond(422, 'Validasi registrasi gagal.', [
                'errors' => $errors
            ]);
        }

        try {
            if ($this->userModel->findByEmail($email)) {
                $this->respond(
                    409,
                    'Email sudah terdaftar. Gunakan email lain.'
                );
            }

            $userData = [
                'full_name' => $fullName,
                'email' => $email,
                'password_hash' => password_hash(
                    $password,
                    PASSWORD_DEFAULT
                ),
                'whatsapp_number' => $whatsappNumber
            ];

            if ($this->userModel->create($userData)) {
                $this->respond(201, 'Registrasi berhasil.', [
                    'redirect' => 'index.php?page=login'
                ]);
            }

            $this->respond(
                500,
                'Registrasi gagal. Silakan coba kembali.'
            );

        } catch (PDOException $e) {
            error_log('Auth API Register: ' . $e->getMessage());

            $this->respond(
                500,
                'Terjadi kesalahan saat menyimpan data.'
            );
        }
    }

    /**
     * LOGOUT PENGGUNA
     * POST: csrf_token
     */
    public function logout(): void
    {
        $this->requireMethod('POST');

        $input = $this->getInput();

        $this->validateCsrf($input);

        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];

            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();

                setcookie(
                    session_name(),
                    '',
                    [
                        'expires' => time() - 42000,
                        'path' => $params['path'],
                        'domain' => $params['domain'],
                        'secure' => $params['secure'],
                        'httponly' => $params['httponly'],
                        'samesite' => $params['samesite'] ?? 'Lax'
                    ]
                );
            }

            session_destroy();
        }

        $this->respond(200, 'Logout berhasil.');
    }

    /**
     * PEMERIKSAAN SESSION LOGIN
     * GET: tidak memerlukan input.
     */
    public function me(): void
    {
        $this->requireMethod('GET');

        if (empty($_SESSION['user']['user_id'])) {
            $this->respond(401, 'Pengguna belum login.');
        }

        $this->respond(200, 'Session pengguna aktif.', [
            'user' => $_SESSION['user']
        ]);
    }
}
