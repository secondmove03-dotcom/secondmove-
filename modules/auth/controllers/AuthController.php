
<?php
/**
 * SECONDMOVE - AUTH CONTROLLER
 *
 * Prompt AI:
 * Perbaiki dan rapikan autentikasi SecondMove agar login pengguna
 * diarahkan ke Beranda, registrasi diarahkan ke Login, login Admin
 * diarahkan ke Dashboard Admin, dan logout menghapus session serta
 * cookie lalu kembali ke halaman Splash.
 */

require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    private PDO $db;
    private UserModel $userModel;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->userModel = new UserModel($db);
    }

    /**
     * Arahkan pengguna yang sudah login sesuai role.
     */
    private function redirectAuthenticatedUser(): void
    {
        if (empty($_SESSION['user']['user_id'])) {
            return;
        }

        $role = $_SESSION['user']['role'] ?? '';

        if ($role === 'user') {
            $this->redirectTo('index.php?page=beranda');
        }

        if ($role === 'admin') {
            $this->redirectTo('index.php?page=admin-dashboard');
        }
    }

    /**
     * LOGIN PENGGUNA
     */
    public function login(): void
    {
        $this->redirectAuthenticatedUser();

        $errors = [];
        $old = ['email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $old['email'] = $email;

            $token = $_POST['csrf_token']
                ?? $_POST['_token']
                ?? '';

            if (!verify_csrf($token)) {
                $errors[] = 'Sesi formulir tidak valid. Silakan coba kembali.';
            }

            if ($email === '') {
                $errors[] = 'Email wajib diisi.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Format email tidak valid.';
            }

            if ($password === '') {
                $errors[] = 'Password wajib diisi.';
            }

            if (empty($errors)) {
                $user = $this->userModel->findByEmail($email);

                if (
                    !$user ||
                    !password_verify($password, $user['password_hash'])
                ) {
                    $errors[] = 'Email atau password salah.';

                } elseif ($user['account_status'] !== 'active') {
                    $errors[] = 'Akun tidak aktif atau diblokir.';

                } elseif ($user['role'] !== 'user') {
                    $errors[] = 'Silakan masuk melalui halaman Admin.';

                } else {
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

                    set_flash(
                        'success',
                        'Login berhasil. Selamat datang di SecondMove!'
                    );

                    $this->redirectTo('index.php?page=beranda');
                }
            }
        }

        require __DIR__ . '/../views/login.php';
    }

    /**
     * REGISTRASI PENGGUNA
     */
    public function register(): void
    {
        $this->redirectAuthenticatedUser();

        $errors = [];

        $old = [
            'full_name' => '',
            'email' => '',
            'whatsapp_number' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $whatsappNumber = trim($_POST['whatsapp_number'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            $old = [
                'full_name' => $fullName,
                'email' => $email,
                'whatsapp_number' => $whatsappNumber
            ];

            $token = $_POST['csrf_token']
                ?? $_POST['_token']
                ?? '';

            if (!verify_csrf($token)) {
                $errors[] = 'Sesi formulir tidak valid. Silakan coba kembali.';
            }

            if ($fullName === '') {
                $errors[] = 'Nama lengkap wajib diisi.';
            } elseif (strlen($fullName) < 3) {
                $errors[] = 'Nama lengkap minimal 3 karakter.';
            } elseif (strlen($fullName) > 100) {
                $errors[] = 'Nama lengkap maksimal 100 karakter.';
            }

            if ($email === '') {
                $errors[] = 'Email wajib diisi.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Format email tidak valid.';
            } elseif (strlen($email) > 150) {
                $errors[] = 'Email maksimal 150 karakter.';
            }

            if ($whatsappNumber === '') {
                $errors[] = 'Nomor WhatsApp wajib diisi.';
            } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $whatsappNumber)) {
                $errors[] = 'Nomor WhatsApp tidak valid.';
            }

            if ($password === '') {
                $errors[] = 'Password wajib diisi.';
            } elseif (strlen($password) < 8) {
                $errors[] = 'Password minimal 8 karakter.';
            }

            if ($confirmPassword === '') {
                $errors[] = 'Konfirmasi password wajib diisi.';
            } elseif ($password !== $confirmPassword) {
                $errors[] = 'Konfirmasi password tidak sama.';
            }

            if (empty($errors)) {
                $existingUser = $this->userModel->findByEmail($email);

                if ($existingUser) {
                    $errors[] = 'Email sudah terdaftar. Gunakan email lain.';
                }
            }

            if (empty($errors)) {
                try {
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
                        set_flash(
                            'success',
                            'Registrasi berhasil. Silakan login menggunakan akun Anda.'
                        );

                        $this->redirectTo('index.php?page=login');
                    }

                    $errors[] = 'Registrasi gagal. Silakan coba kembali.';

                } catch (PDOException $e) {
                    error_log('Registrasi SecondMove: ' . $e->getMessage());

                    $errors[] = 'Terjadi kesalahan saat menyimpan data. Periksa kembali database.';
                }
            }
        }

        require __DIR__ . '/../views/register.php';
    }

    /**
     * LOGIN KHUSUS ADMIN
     */
    public function adminLogin(): void
    {
        $this->redirectAuthenticatedUser();

        $errors = [];
        $old = ['email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $old['email'] = $email;

            $token = $_POST['csrf_token']
                ?? $_POST['_token']
                ?? '';

            if (!verify_csrf($token)) {
                $errors[] = 'Sesi formulir tidak valid. Silakan coba kembali.';
            }

            if ($email === '' || $password === '') {
                $errors[] = 'Email dan password wajib diisi.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Format email tidak valid.';
            }

            if (empty($errors)) {
                $admin = $this->userModel->findByEmail($email);

                if (
                    !$admin ||
                    !password_verify($password, $admin['password_hash'])
                ) {
                    $errors[] = 'Email atau password admin salah.';

                } elseif ($admin['role'] !== 'admin') {
                    $errors[] = 'Akun ini bukan akun administrator.';

                } elseif ($admin['account_status'] !== 'active') {
                    $errors[] = 'Akun admin tidak aktif atau diblokir.';

                } else {
                    session_regenerate_id(true);

                    $_SESSION['user'] = [
                        'user_id' => (int) $admin['user_id'],
                        'full_name' => $admin['full_name'],
                        'email' => $admin['email'],
                        'role' => $admin['role'],
                        'account_status' => $admin['account_status']
                    ];

                    set_flash(
                        'success',
                        'Login Admin berhasil.'
                    );

                    $this->redirectTo('index.php?page=admin-dashboard');
                }
            }
        }

        require __DIR__ . '/../views/admin-login.php';
    }

    /**
     * AI Prompt:
     * Buat fitur Kelola Profil SecondMove agar pengguna dapat melihat
     * dan memperbarui nama lengkap, email, serta nomor WhatsApp.
     * Gunakan validasi server-side, pemeriksaan email duplikat,
     * dan prepared statement melalui UserModel.
     */
    public function profile(): void
    {
        if (empty($_SESSION['user']['user_id'])) {
            $this->redirectTo('index.php?page=login');
        }

        $userId = (int) $_SESSION['user']['user_id'];
        $errors = [];
        $user = $this->userModel->findById($userId);

        if (!$user) {
            $_SESSION = [];
            $this->redirectTo('index.php?page=login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $whatsappNumber = trim($_POST['whatsapp_number'] ?? '');

            $token = $_POST['csrf_token']
                ?? $_POST['_token']
                ?? '';

            if (!verify_csrf($token)) {
                $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
            }

            if ($fullName === '') {
                $errors[] = 'Nama lengkap wajib diisi.';
            } elseif (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 100) {
                $errors[] = 'Nama lengkap harus 3–100 karakter.';
            }

            if ($email === '') {
                $errors[] = 'Email wajib diisi.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Format email tidak valid.';
            } elseif (strlen($email) > 150) {
                $errors[] = 'Email maksimal 150 karakter.';
            }

            if ($whatsappNumber === '') {
                $errors[] = 'Nomor WhatsApp wajib diisi.';
            } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $whatsappNumber)) {
                $errors[] = 'Nomor WhatsApp harus 8–20 karakter angka atau tanda +.';
            }

            if (
                empty($errors) &&
                $this->userModel->emailExistsForOtherUser($email, $userId)
            ) {
                $errors[] = 'Email sudah digunakan oleh akun lain.';
            }

            if (empty($errors)) {
                try {
                    $updated = $this->userModel->updateProfile($userId, [
                        'full_name' => $fullName,
                        'email' => $email,
                        'whatsapp_number' => $whatsappNumber,
                        'address' => $user['address'] ?? '',
                        'profile_photo' => $user['profile_photo'] ?? null
                    ]);

                    if ($updated) {
                        $updatedUser = $this->userModel->findById($userId);

                        if ($updatedUser) {
                            $_SESSION['user'] = array_merge(
                                $_SESSION['user'],
                                [
                                    'user_id' => (int) $updatedUser['user_id'],
                                    'full_name' => $updatedUser['full_name'],
                                    'email' => $updatedUser['email'],
                                    'whatsapp_number' => $updatedUser['whatsapp_number'],
                                    'address' => $updatedUser['address'] ?? '',
                                    'profile_photo' => $updatedUser['profile_photo'] ?? '',
                                    'role' => $updatedUser['role'],
                                    'account_status' => $updatedUser['account_status']
                                ]
                            );

                            set_flash('success', 'Profil berhasil diperbarui.');

                            $this->redirectTo('index.php?page=profile');
                        }
                    }

                    $errors[] = 'Profil gagal diperbarui. Silakan coba kembali.';
                } catch (PDOException $e) {
                    error_log('Update profil SecondMove: ' . $e->getMessage());
                    $errors[] = 'Terjadi kesalahan saat menyimpan profil.';
                }
            }

            // Pertahankan input yang dikirim jika validasi gagal.
            $user['full_name'] = $fullName;
            $user['email'] = $email;
            $user['whatsapp_number'] = $whatsappNumber;
        }

        $flash = get_flash();

        require __DIR__ . '/../views/profile.php';
    }

    /**
     * LOGOUT KHUSUS ADMIN
     *
     * Prompt AI:
     * Amankan logout admin menggunakan POST dan validasi CSRF
     * sebelum session serta cookie dihapus.
     */
    public function logoutAdmin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Metode logout tidak diizinkan.');
        }

        $token = $_POST['csrf_token'] ?? '';

        if (!verify_csrf($token)) {
            http_response_code(403);
            exit('Token CSRF tidak valid. Silakan muat ulang halaman.');
        }

        $this->destroySession();

        $this->redirectTo('index.php?page=splash');
    }

    /**
     * LOGOUT PENGGUNA
     *
     * Prompt AI:
     * Amankan logout pengguna menggunakan POST dan validasi CSRF
     * tanpa mengubah tujuan redirect menuju halaman Splash.
     */
    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Metode logout tidak diizinkan.');
        }

        $token = $_POST['csrf_token'] ?? '';

        if (!verify_csrf($token)) {
            http_response_code(403);
            exit('Token CSRF tidak valid. Silakan muat ulang halaman.');
        }

        $this->destroySession();

        $this->redirectTo('index.php?page=splash');
    }

    /**
     * HAPUS SESSION DAN COOKIE SESSION
     */
    private function destroySession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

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

    /**
     * REDIRECT
     */
    private function redirectTo(string $path): void
    {
        header('Location: ' . url($path), true, 303);
        exit;
    }
}
