<?php
/**
 * Prompt AI:
 * Implementasikan controller transaksi COD SecondMove dengan autentikasi,
 * validasi CSRF, pembuatan pesanan, dan pengalihan ke halaman pesanan.
 */

require_once __DIR__ . '/../models/OrderModel.php';

class OrdersController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private function requireActiveUser(): int
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['user']['user_id'])) {
            header('Location: ' . url('index.php?page=login'));
            exit;
        }

        $userId = (int) $_SESSION['user']['user_id'];

        $stmt = $this->db->prepare("
            SELECT user_id
            FROM users
            WHERE user_id = :user_id
              AND role = 'user'
              AND account_status = 'active'
            LIMIT 1
        ");

        $stmt->execute(['user_id' => $userId]);

        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            $_SESSION = [];
            session_destroy();

            header('Location: ' . url('index.php?page=login'));
            exit;
        }

        return $userId;
    }

    public function orders(): void
    {
        $userId = $this->requireActiveUser();

        $role = ($_GET['role'] ?? 'buyer') === 'seller'
            ? 'seller'
            : 'buyer';

        $status = (string) ($_GET['status'] ?? 'all');

        $allowedStatuses = [
            'all',
            'pending',
            'approved',
            'completed',
            'cancelled'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'all';
        }

        $keyword = trim((string) ($_GET['q'] ?? ''));
        $keyword = substr($keyword, 0, 80);

        $model = new OrderModel($this->db);

        $orders = $model->forUser($userId, $role, $status, $keyword);
        $counts = $model->countsForUser($userId, $role);
        $buyerCounts = $model->countsForUser($userId, 'buyer');
        $sellerCounts = $model->countsForUser($userId, 'seller');

        $user = $_SESSION['user'];

        $flash = function_exists('get_flash')
            ? get_flash()
            : null;

        require __DIR__ . '/../views/index.php';
    }

    public function orderDetail(): void
    {
        $userId = $this->requireActiveUser();

        $orderId = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (!$orderId) {
            http_response_code(400);
            exit('ID pesanan tidak valid.');
        }

        $model = new OrderModel($this->db);

        $order = $model->findForParticipant(
            (int) $orderId,
            $userId
        );

        if (!$order) {
            http_response_code(404);
            exit('Pesanan tidak ditemukan atau kamu tidak memiliki akses.');
        }

        $isBuyer = (int) $order['buyer_id'] === $userId;

        require __DIR__ . '/../views/detail.php';
    }

    /**
     * Membuat transaksi ketika pengguna klik Beli Sekarang.
     */
    public function orderCreate(): void
    {
        $userId = $this->requireActiveUser();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Permintaan tidak diizinkan. Gunakan tombol Beli Sekarang.');
        }

        $token = (string) ($_POST['csrf_token'] ?? '');
        $sessionToken = (string) ($_SESSION['csrf_token'] ?? '');

        if (
            $token === '' ||
            $sessionToken === '' ||
            !hash_equals($sessionToken, $token)
        ) {
            http_response_code(403);
            exit('Token keamanan tidak valid. Muat ulang halaman dan coba lagi.');
        }

        $productId = filter_var(
            $_POST['product_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (!$productId) {
            http_response_code(400);
            exit('Produk tidak valid.');
        }

        try {
            $model = new OrderModel($this->db);

            $orderId = $model->createCodOrder(
                $userId,
                (int) $productId
            );

            $_SESSION['success'] = 'Pesanan berhasil dibuat. Silakan koordinasikan jadwal COD dengan penjual.';

            header('Location: ' . url('index.php?page=orders&role=buyer'));
            exit;

        } catch (RuntimeException $e) {
            $_SESSION['error'] = $e->getMessage();

            header('Location: ' . url('index.php?page=catalog'));
            exit;

        } catch (Throwable $e) {
            error_log('SecondMove orderCreate error: ' . $e->getMessage());

            http_response_code(500);
            exit('Pesanan gagal dibuat karena terjadi kesalahan sistem. Silakan coba kembali.');
        }
    }

    public function orderUpdate(): void
    {
        $this->requireActiveUser();

        http_response_code(501);
        exit('Perubahan status pesanan belum tersedia.');
    }
}