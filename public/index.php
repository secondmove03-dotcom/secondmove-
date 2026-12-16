
<?php
/**
 * SECONDMOVE
 * Main Entry Point / Routing
 *
 * Prompt AI:
 * Perbaiki routing SecondMove agar seluruh modul yang sudah tersedia
 * tetap berjalan, ChatController dimuat secara opsional karena modul
 * Chat belum dibuat, Dashboard Admin terhubung dengan AdminController,
 * dan seluruh halaman admin dilindungi pemeriksaan hak akses.
 *
 * Prompt AI:
 * Perkuat pemeriksaan autentikasi SecondMove dengan memvalidasi
 * user_id, role, dan account_status pada session sebelum pengguna
 * atau admin mengakses halaman yang dilindungi.
 *
 * Prompt AI:
 * Integrasikan halaman detail produk melalui CatalogController
 * tanpa mengubah routing modul SecondMove lainnya.
 */

// ==================================================
// 1. LOAD CONFIGURATION
// ==================================================

require_once __DIR__ . '/../app/core/bootstrap.php';

// ==================================================
// 2. LOAD CONTROLLERS
// ==================================================

require_once __DIR__ . '/../modules/auth/controllers/AuthController.php';
require_once __DIR__ . '/../modules/catalog/controllers/CatalogController.php';

// Prompt AI:
// Integrasikan endpoint JSON katalog produk SecondMove
// menggunakan ProductModel yang sudah tersedia.
require_once __DIR__ . '/../modules/catalog/controllers/ProductApiController.php';

require_once __DIR__ . '/../modules/screens/controllers/ScreenController.php';
require_once __DIR__ . '/../modules/orders/controllers/OrdersController.php';
require_once __DIR__ . '/../modules/admin/controllers/AdminController.php';

// Prompt AI:
// Muat controller laporan admin SecondMove untuk menampilkan
// laporan dan menyediakan fitur export CSV.
require_once __DIR__ . '/../modules/admin/controllers/ReportController.php';

// ChatController dimuat hanya jika file sudah tersedia.
$chatControllerPath = __DIR__ . '/../modules/chat/controllers/ChatController.php';

$chatController = null;

if (is_file($chatControllerPath)) {
    require_once $chatControllerPath;
}

// ==================================================
// 3. INITIALIZE CONTROLLERS
// ==================================================

$authController = new AuthController($pdo);
$catalogController = new CatalogController($pdo);
$productApiController = new ProductApiController($pdo);
$screenController = new ScreenController($pdo);
$ordersController = new OrdersController($pdo);
$adminController = new AdminController($pdo);

// Prompt AI:
// Inisialisasi ReportController menggunakan koneksi database
// PDO yang sama dengan modul admin SecondMove.
$reportController = new ReportController($pdo);

if (class_exists('ChatController')) {
    $chatController = new ChatController($pdo);
}

// ==================================================
// 4. AUTHENTICATION GUARDS
// ==================================================

// Prompt AI:
// Perkuat pemeriksaan autentikasi SecondMove dengan memvalidasi
// user_id, role, dan account_status pada session sebelum pengguna
// atau admin mengakses halaman yang dilindungi.

$requireUser = static function (): void {
    $sessionUser = $_SESSION['user'] ?? null;

    if (
        !is_array($sessionUser) ||
        empty($sessionUser['user_id']) ||
        ($sessionUser['role'] ?? '') !== 'user' ||
        ($sessionUser['account_status'] ?? '') !== 'active'
    ) {
        header('Location: ' . url('index.php?page=login'), true, 303);
        exit;
    }
};

$requireAdmin = static function (): void {
    $sessionUser = $_SESSION['user'] ?? null;

    if (
        !is_array($sessionUser) ||
        empty($sessionUser['user_id']) ||
        ($sessionUser['role'] ?? '') !== 'admin' ||
        ($sessionUser['account_status'] ?? '') !== 'active'
    ) {
        header('Location: ' . url('index.php?page=admin-login'), true, 303);
        exit;
    }
};

// ==================================================
// 5. GET REQUESTED PAGE
// ==================================================

$page = $_GET['page'] ?? 'splash';

// ==================================================
// 6. ROUTING
// ==================================================

switch ($page) {

    // ----------------------------------------------
    // SPLASH SCREEN
    // ----------------------------------------------

    case 'splash':
    case 'welcome':

        $splashView = __DIR__ . '/../modules/splash/views/index.php';

        if (is_file($splashView)) {
            require $splashView;
        } else {
            http_response_code(404);
            echo 'Halaman Splash tidak ditemukan.';
        }

        break;

    // ----------------------------------------------
    // LOGIN PENGGUNA
    // ----------------------------------------------

    case 'login':

        $authController->login();

        break;

    // ----------------------------------------------
    // REGISTRASI PENGGUNA
    // ----------------------------------------------

    case 'register':

        $authController->register();

        break;

    // ----------------------------------------------
    // LOGIN ADMIN
    // ----------------------------------------------

    case 'admin-login':

        $authController->adminLogin();

        break;

    // ----------------------------------------------
    // LOGOUT
    // ----------------------------------------------

    case 'logout':

        $sessionUser = $_SESSION['user'] ?? null;

        if (!is_array($sessionUser) || empty($sessionUser['user_id'])) {
            header('Location: ' . url('index.php?page=login'), true, 303);
            exit;
        }

        if (($sessionUser['role'] ?? '') === 'admin') {
            $requireAdmin();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $authController->logoutAdmin();
            }

            require __DIR__ . '/../modules/screens/views/admin-logout-confirm.php';
        } else {
            $requireUser();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $authController->logout();
            }

            require __DIR__ . '/../modules/auth/views/logout-confirm.php';
        }

        break;

    // ----------------------------------------------
    // BERANDA PENGGUNA
    // ----------------------------------------------

    case 'beranda':

        $requireUser();

        $catalogController->home();

        break;

    // ----------------------------------------------
    // PROFIL PENGGUNA
    // ----------------------------------------------

    case 'profile':

        $requireUser();

        $authController->profile();

        break;

    // ----------------------------------------------
    // KATALOG PRODUK
    // ----------------------------------------------

    case 'catalog':
    case 'products':

        $catalogController->index();

        break;

    // ----------------------------------------------
    // PRODUK SAYA
    // ----------------------------------------------

    case 'my-products':

        $requireUser();

        $catalogController->mine();

        break;

    // ----------------------------------------------
    // TAMBAH PRODUK
    // ----------------------------------------------

    case 'product-create':

        $requireUser();

        $catalogController->create();

        break;

    // ----------------------------------------------
    // EDIT PRODUK
    // ----------------------------------------------

    case 'product-edit':

        $requireUser();

        $catalogController->edit();

        break;

    // ----------------------------------------------
    // HAPUS PRODUK
    // ----------------------------------------------

    case 'product-delete':

        $requireUser();

        $catalogController->delete();

        break;

    // ----------------------------------------------
    // DETAIL PRODUK
    // ----------------------------------------------

    case 'product-detail':

        $requireUser();

        // Prompt AI:
        // Gunakan CatalogController untuk mengambil dan
        // menampilkan detail produk dari ProductModel.
        $catalogController->detail();

        break;

    // ----------------------------------------------
    // PENCARIAN, KATEGORI, DAN SORTIR PRODUK
    // ----------------------------------------------

    case 'search':
    case 'pencarian':
    case 'category':
    case 'category-all':
    case 'category-buku':
    case 'category-elektronik':
    case 'category-pakaian':
    case 'category-aksesori':
    case 'category-perlengkapan':
    case 'category-perabotan':
    case 'category-atk':
    case 'sort-cheapest':
    case 'sort-area':
    case 'sort-fashion':

        $requireUser();

        if (str_starts_with($page, 'category-') && $page !== 'category-all') {

            $categoryMap = [
                'category-buku' => 'Buku',
                'category-elektronik' => 'Elektronik',
                'category-pakaian' => 'Pakaian',
                'category-aksesori' => 'Aksesori',
                'category-perlengkapan' => 'Perlengkapan Kuliah',
                'category-perabotan' => 'Perabotan',
                'category-atk' => 'ATK'
            ];

            if (isset($categoryMap[$page])) {

                $categoryQuery = $pdo->prepare(
                    'SELECT category_id
                     FROM categories
                     WHERE category_name = ?
                     LIMIT 1'
                );

                $categoryQuery->execute([$categoryMap[$page]]);

                $categoryId = $categoryQuery->fetchColumn();

                if ($categoryId) {
                    $_GET['category'] = (string) $categoryId;
                }
            }
        }

        if ($page === 'sort-cheapest') {
            $_GET['sort'] = 'cheapest';
        }

        if ($page === 'sort-area') {
            $_GET['sort'] = 'area';
        }

        if ($page === 'sort-fashion') {

            $categoryQuery = $pdo->prepare(
                'SELECT category_id
                 FROM categories
                 WHERE category_name = ?
                 LIMIT 1'
            );

            $categoryQuery->execute(['Pakaian']);

            $categoryId = $categoryQuery->fetchColumn();

            if ($categoryId) {
                $_GET['category'] = (string) $categoryId;
            }
        }

        $catalogController->index();

        break;

    // ----------------------------------------------
    // API PRODUK - JSON
    // ----------------------------------------------

    case 'api-products':

        $productApiController->index();

        break;

    // ----------------------------------------------
    // PESANAN PENGGUNA
    // ----------------------------------------------

    case 'orders':
    case 'pesanan':

        $requireUser();

        $ordersController->orders();

        break;

    // ----------------------------------------------
    // DETAIL PESANAN
    // ----------------------------------------------

    case 'order-detail':
    case 'detail-pesanan':

        $requireUser();

        $ordersController->orderDetail();

        break;

    // ----------------------------------------------
    // BUAT PESANAN
    // ----------------------------------------------

    case 'order-create':

        $requireUser();

        $ordersController->orderCreate();

        break;

    // ----------------------------------------------
    // UPDATE PESANAN
    // ----------------------------------------------

    case 'order-update':

        $requireUser();

        $ordersController->orderUpdate();

        break;

    // ----------------------------------------------
    // CHAT
    // ----------------------------------------------

    case 'chat-inbox':
    case 'chat':
    case 'chat-seller':

        $requireUser();

        if ($chatController === null) {
            http_response_code(503);
            echo 'Modul Chat SecondMove belum tersedia.';
            break;
        }

        if ($page === 'chat-inbox') {
            $chatController->chatInbox();
        } else {
            $chatController->chat();
        }

        break;

    // ----------------------------------------------
    // EDIT PROFIL
    // ----------------------------------------------

    case 'profile-edit':
    case 'edit-profile':

        $requireUser();

        $screenController->profileEdit();

        break;

    // ----------------------------------------------
    // MINI PROFILE
    // ----------------------------------------------

    case 'mini-profile':

        $requireUser();

        $screenController->miniProfile();

        break;

    // ----------------------------------------------
    // HALAMAN SETELAH LOGOUT
    // ----------------------------------------------

    case 'post-logout':

        require __DIR__ . '/../modules/screens/views/post-logout.php';

        break;

    // ----------------------------------------------
    // ADMIN: DASHBOARD
    // ----------------------------------------------

    case 'admin-dashboard':
    case 'admin':

        $requireAdmin();

        $adminController->dashboard();

        break;

    // ----------------------------------------------
    // ADMIN: MANAJEMEN PENGGUNA
    // ----------------------------------------------
    // Prompt AI:
    // Perbaiki routing menu Manajemen Pengguna Admin SecondMove
    // agar memeriksa hak akses dan memanggil AdminController.

    case 'admin-users':
    case 'admin-user-management':

        $requireAdmin();

        $adminController->users();

        break;

    // ----------------------------------------------
    // ADMIN: MANAJEMEN PRODUK
    // ----------------------------------------------

    case 'admin-products':
    case 'admin-product-management':

        $requireAdmin();

        $adminController->products();

        break;

    // ----------------------------------------------
    // ADMIN: LAPORAN
    // ----------------------------------------------

    case 'admin-reports':

        $requireAdmin();

        $reportController->index();

        break;

    // ----------------------------------------------
    // ADMIN: EXPORT CSV
    // ----------------------------------------------

    case 'admin-export-csv':

        $requireAdmin();

        $reportController->exportCsv();

        break;

    // ----------------------------------------------
    // ADMIN: DETAIL PENGGUNA
    // ----------------------------------------------

    case 'admin-user-detail':

        $requireAdmin();

        http_response_code(501);
        echo 'Fitur detail pengguna Admin belum dibuat.';

        break;

    // ----------------------------------------------
    // ADMIN: DETAIL PRODUK
    // ----------------------------------------------

    case 'admin-product-detail':

        $requireAdmin();

        http_response_code(501);
        echo 'Fitur detail produk Admin belum dibuat.';

        break;

    // ----------------------------------------------
    // ADMIN: AKSI PENGGUNA
    // ----------------------------------------------

    case 'admin-user-action':

        $requireAdmin();

        http_response_code(501);
        echo 'Fitur aksi pengguna Admin belum dibuat.';

        break;

    // ----------------------------------------------
    // ADMIN: AKSI PRODUK
    // ----------------------------------------------

    case 'admin-product-action':

        $requireAdmin();

        http_response_code(501);
        echo 'Fitur aksi produk Admin belum dibuat.';

        break;

    // ----------------------------------------------
    // KONFIRMASI LOGOUT ADMIN
    // ----------------------------------------------

    /**
     * SECONDMOVE - KONFIRMASI LOGOUT ADMIN
     *
     * Prompt AI:
     * Tampilkan halaman konfirmasi logout sebelum sesi admin dihapus.
     */

    case 'admin-logout-confirm':

        $requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->logoutAdmin();
        }

        $logoutView = __DIR__ . '/../modules/screens/views/admin-logout-confirm.php';

        if (is_file($logoutView) && is_readable($logoutView)) {
            require $logoutView;
        } else {
            http_response_code(500);
            echo 'File konfirmasi logout tidak ditemukan.';
        }

        break;

    // ----------------------------------------------
    // HALAMAN TIDAK DITEMUKAN
    // ----------------------------------------------

    default:

        http_response_code(404);

        echo '<h2>404 - Halaman tidak ditemukan.</h2>';

        echo '<p>Nilai PAGE yang diterima: ' .
            htmlspecialchars((string) $page, ENT_QUOTES, 'UTF-8') .
            '</p>';

        echo '<a href="' . e(url('index.php?page=splash')) . '">';
        echo 'Kembali ke halaman utama';
        echo '</a>';

        break;
}
