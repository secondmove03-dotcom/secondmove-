<?php
/**
 * AI Prompt:
 * Perbaiki ScreenController untuk fitur Edit Profil SecondMove.
 * Gunakan PHP Native, PDO, session, UserModel, validasi server-side,
 * upload foto profil maksimal 2 MB, dan verifikasi CSRF menggunakan
 * helper verify_csrf() yang sudah tersedia.
 */

require_once __DIR__ . '/../../auth/models/UserModel.php';

class ScreenController
{
    private PDO $db;
    private UserModel $userModel;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->userModel = new UserModel($db);
    }

    public function profileEdit(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Memastikan pengguna sudah login
        if (
            empty($_SESSION['user']['user_id']) ||
            ($_SESSION['user']['role'] ?? '') !== 'user'
        ) {
            header('Location: index.php?page=login');
            exit;
        }

        $userId = (int) $_SESSION['user']['user_id'];

        // Mengambil data pengguna dari database
        $user = $this->userModel->findById($userId);

        if (
            !$user ||
            ($user['role'] ?? '') !== 'user' ||
            ($user['account_status'] ?? '') !== 'active'
        ) {
            session_unset();
            session_destroy();

            header('Location: index.php?page=login');
            exit;
        }

        $errors = [];
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // =====================================
            // VALIDASI CSRF
            // =====================================

            $token = $_POST['csrf_token'] ?? '';

            if (!verify_csrf($token)) {
                $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
            }

            // =====================================
            // MENGAMBIL DATA FORM
            // =====================================

            $fullName = trim($_POST['full_name'] ?? '');
            $whatsappNumber = trim($_POST['whatsapp_number'] ?? '');
            $address = trim($_POST['address'] ?? '');

            // =====================================
            // VALIDASI NAMA
            // =====================================

            if ($fullName === '') {
                $errors[] = 'Nama lengkap wajib diisi.';
            } elseif (mb_strlen($fullName) > 100) {
                $errors[] = 'Nama lengkap maksimal 100 karakter.';
            }

            // =====================================
            // VALIDASI NOMOR WHATSAPP
            // =====================================

            if ($whatsappNumber === '') {
                $errors[] = 'Nomor WhatsApp wajib diisi.';
            } elseif (
                !preg_match('/^[0-9+\-\s]{8,20}$/', $whatsappNumber)
            ) {
                $errors[] = 'Format nomor WhatsApp tidak valid.';
            }

            // =====================================
            // VALIDASI ALAMAT
            // =====================================

            if ($address === '') {
                $errors[] = 'Alamat wajib diisi.';
            } elseif (mb_strlen($address) > 255) {
                $errors[] = 'Alamat maksimal 255 karakter.';
            }

            // =====================================
            // UPLOAD FOTO PROFIL
            // =====================================

            $profilePhoto = null;

            if (
                isset($_FILES['profile_photo']) &&
                $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE
            ) {
                $photo = $_FILES['profile_photo'];

                if ($photo['error'] !== UPLOAD_ERR_OK) {
                    $errors[] = 'Foto profil gagal diunggah.';
                } elseif ($photo['size'] > 2 * 1024 * 1024) {
                    $errors[] = 'Ukuran foto maksimal 2 MB.';
                } else {
                    $allowedMimeTypes = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp'
                    ];

                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mimeType = $finfo->file($photo['tmp_name']);

                    if (!isset($allowedMimeTypes[$mimeType])) {
                        $errors[] = 'Format foto harus JPG, PNG, atau WEBP.';
                    } else {
                        $uploadDirectory = dirname(__DIR__, 3)
                            . '/public/uploads/profiles/';

                        if (
                            !is_dir($uploadDirectory) &&
                            !mkdir($uploadDirectory, 0755, true)
                        ) {
                            $errors[] = 'Folder upload foto tidak dapat dibuat.';
                        } elseif (!is_writable($uploadDirectory)) {
                            $errors[] = 'Folder upload foto tidak dapat ditulis.';
                        } else {
                            $extension = $allowedMimeTypes[$mimeType];

                            $fileName = bin2hex(random_bytes(16))
                                . '.' . $extension;

                            $destination = $uploadDirectory . $fileName;

                            if (
                                move_uploaded_file(
                                    $photo['tmp_name'],
                                    $destination
                                )
                            ) {
                                $profilePhoto = 'uploads/profiles/' . $fileName;
                            } else {
                                $errors[] = 'Foto profil gagal disimpan.';
                            }
                        }
                    }
                }
            }

            // =====================================
            // MENYIMPAN PERUBAHAN PROFIL
            // =====================================

            if (empty($errors)) {
                $updated = $this->userModel->updateProfile(
                    $userId,
                    [
                        'full_name' => $fullName,
                        'whatsapp_number' => $whatsappNumber,
                        'address' => $address,
                        'profile_photo' => $profilePhoto
                    ]
                );

                if ($updated) {
                    // Memperbarui data session
                    $_SESSION['user']['full_name'] = $fullName;
                    $_SESSION['user']['whatsapp_number'] = $whatsappNumber;
                    $_SESSION['user']['address'] = $address;

                    if ($profilePhoto !== null) {
                        $_SESSION['user']['profile_photo'] = $profilePhoto;
                    }

                    header('Location: index.php?page=profile-edit&success=1');
                    exit;
                }

                $errors[] = 'Profil gagal diperbarui. Silakan coba kembali.';
            }

            // Mempertahankan input ketika validasi gagal
            $user['full_name'] = $fullName;
            $user['whatsapp_number'] = $whatsappNumber;
            $user['address'] = $address;

            if ($profilePhoto !== null) {
                $user['profile_photo'] = $profilePhoto;
            }
        }

        // =====================================
        // NOTIFIKASI BERHASIL
        // =====================================

        if (
            $_SERVER['REQUEST_METHOD'] === 'GET' &&
            isset($_GET['success']) &&
            $_GET['success'] === '1'
        ) {
            $success = 'Profil berhasil diperbarui.';

            // Mengambil data terbaru setelah redirect
            $user = $this->userModel->findById($userId);
        }

        // =====================================
        // MEMANGGIL VIEW
        // =====================================

        require __DIR__ . '/../views/profile-edit.php';
    }
}