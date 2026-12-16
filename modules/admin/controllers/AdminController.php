
<?php
/**
 * SECONDMOVE - ADMIN CONTROLLER
 *
 * Prompt AI:
 * Perbaiki dan kembangkan controller Admin SecondMove agar dashboard,
 * manajemen pengguna, dan manajemen produk terhubung dengan database MySQL.
 * Data produk mengambil kategori, penjual, dan gambar produk.
 * Dashboard menghitung rekap product_reports dan menampilkan aktivitas
 * terbaru berdasarkan tabel users, products, dan orders.
 */

class AdminController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * ROUTING HALAMAN ADMIN
     */
    public function adminPage(string $page): void
    {
        $this->requireAdmin();

        switch ($page) {
            case 'dashboard':
                $this->dashboard();
                break;

            case 'users':
                $this->users();
                break;

            case 'products':
                $this->products();
                break;

            default:
                http_response_code(404);
                exit('Halaman admin tidak ditemukan.');
        }
    }

    /**
     * DASHBOARD ADMIN
     */
    public function dashboard(): void
    {
        $this->requireAdmin();

        $totalUsers = 0;
        $totalProducts = 0;
        $totalReports = 0;
        $activities = [];

        // Menghitung total pengguna.
        try {
            $totalUsers = (int) $this->db
                ->query("SELECT COUNT(*) FROM users")
                ->fetchColumn();
        } catch (PDOException $e) {
            error_log('Admin users count: ' . $e->getMessage());
        }

        // Menghitung total produk.
        try {
            $totalProducts = (int) $this->db
                ->query("SELECT COUNT(*) FROM products")
                ->fetchColumn();
        } catch (PDOException $e) {
            error_log('Admin products count: ' . $e->getMessage());
        }

        // Menghitung jumlah rekap laporan penjualan.
        try {
            $totalReports = (int) $this->db
                ->query("SELECT COUNT(*) FROM product_reports")
                ->fetchColumn();
        } catch (PDOException $e) {
            error_log('Admin reports count: ' . $e->getMessage());
        }

        // Mengambil aktivitas terbaru dari tabel yang tersedia.
        try {
            $stmt = $this->db->query(
                "SELECT *
                 FROM (
                    SELECT
                        CONCAT('Pengguna baru: ', full_name) AS description,
                        created_at,
                        'user' AS activity_type
                    FROM users

                    UNION ALL

                    SELECT
                        CONCAT('Produk baru: ', product_name) AS description,
                        created_at,
                        'product' AS activity_type
                    FROM products

                    UNION ALL

                    SELECT
                        CONCAT('Pesanan baru #', order_id) AS description,
                        ordered_at AS created_at,
                        'order' AS activity_type
                    FROM orders
                 ) AS recent_activities
                 ORDER BY created_at DESC
                 LIMIT 8"
            );

            $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log('Admin activities query: ' . $e->getMessage());
        }

        require __DIR__ . '/../views/dashboard.php';
    }

    /**
     * MANAJEMEN PENGGUNA
     */
    public function users(): void
    {
        $this->requireAdmin();

        try {
            $stmt = $this->db->query(
                "SELECT
                    user_id,
                    full_name,
                    email,
                    whatsapp_number,
                    role,
                    account_status,
                    created_at
                 FROM users
                 ORDER BY created_at DESC"
            );

            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log('Admin users query error: ' . $e->getMessage());

            http_response_code(500);
            exit('Data pengguna gagal dimuat.');
        }

        require __DIR__ . '/../views/users.php';
    }

    /**
     * MANAJEMEN PRODUK
     */
    public function products(): void
    {
        $this->requireAdmin();

        try {
            $stmt = $this->db->query(
                "SELECT
                    p.*,
                    c.category_name,
                    u.full_name AS seller_name,
                    (
                        SELECT pi.image_path
                        FROM product_images pi
                        WHERE pi.product_id = p.product_id
                        ORDER BY
                            pi.is_primary DESC,
                            pi.image_id ASC
                        LIMIT 1
                    ) AS main_image
                FROM products p
                LEFT JOIN categories c
                    ON c.category_id = p.category_id
                LEFT JOIN users u
                    ON u.user_id = p.seller_id
                ORDER BY p.created_at DESC"
            );

            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log('Admin products query error: ' . $e->getMessage());

            http_response_code(500);

            echo '<div style="padding:20px;font-family:Arial">';
            echo '<h3>Data produk gagal dimuat.</h3>';
            echo '<p>Periksa tabel products, categories, users, dan product_images.</p>';
            echo '</div>';

            return;
        }

        $viewPath = __DIR__ . '/../views/products.php';

        if (!is_file($viewPath)) {
            http_response_code(500);
            exit('File modules/admin/views/products.php tidak ditemukan.');
        }

        require $viewPath;
    }

    /**
     * VALIDASI AKSES ADMIN
     */
    private function requireAdmin(): void
    {
        if (
            empty($_SESSION['user']) ||
            !is_array($_SESSION['user']) ||
            ($_SESSION['user']['role'] ?? '') !== 'admin'
        ) {
            header(
                'Location: ' . url('index.php?page=admin-login'),
                true,
                303
            );

            exit;
        }
    }
}
