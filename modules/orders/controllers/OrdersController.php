
<?php
/**
 * Prompt AI:
 * Perbaiki controller pesanan SecondMove secara presisi.
 * Pertahankan autentikasi, daftar pesanan, detail, dan transaksi COD.
 * Selaraskan validasi CSRF dan pulihkan seluruh produk saat pesanan dibatalkan.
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

    /**
     * Prompt AI:
     * Selaraskan token CSRF dengan form lama yang menggunakan
     * _token maupun csrf_token tanpa menghilangkan validasi.
     */
    private function validateCsrf(): bool
    {
        $token = (string) (
            $_POST['csrf_token']
            ?? $_POST['_token']
            ?? ''
        );

        if ($token === '') {
            return false;
        }

        if (function_exists('verify_csrf')) {
            return verify_csrf($token);
        }

        $sessionTokens = [
            (string) ($_SESSION['_csrf_token'] ?? ''),
            (string) ($_SESSION['csrf_token'] ?? '')
        ];

        foreach ($sessionTokens as $sessionToken) {
            if (
                $sessionToken !== '' &&
                hash_equals($sessionToken, $token)
            ) {
                return true;
            }
        }

        return false;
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

        $keyword = substr(
            trim((string) ($_GET['q'] ?? '')),
            0,
            80
        );

        $model = new OrderModel($this->db);

        $orders = $model->forUser(
            $userId,
            $role,
            $status,
            $keyword
        );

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

        if (!$this->validateCsrf()) {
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

            $model->createCodOrder(
                $userId,
                (int) $productId
            );

            $_SESSION['success'] =
                'Pesanan berhasil dibuat. Silakan koordinasikan jadwal COD dengan penjual.';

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

    /**
     * Penjual: approve/cancel.
     * Pembeli: cancel/complete.
     */
    public function orderUpdate(): void
    {
        $userId = $this->requireActiveUser();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Metode permintaan tidak diizinkan.');
        }

        if (!$this->validateCsrf()) {
            http_response_code(403);
            exit('Token keamanan tidak valid. Muat ulang halaman dan coba lagi.');
        }

        $orderId = filter_var(
            $_POST['order_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $action = strtolower(trim((string) ($_POST['action'] ?? '')));

        if (
            !$orderId ||
            !in_array($action, ['approve', 'cancel', 'complete'], true)
        ) {
            $_SESSION['error'] = 'Data perubahan pesanan tidak valid.';

            header('Location: ' . url('index.php?page=orders'));
            exit;
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                SELECT order_id, buyer_id, seller_id, order_status
                FROM orders
                WHERE order_id = :order_id
                LIMIT 1
                FOR UPDATE
            ");

            $stmt->execute(['order_id' => (int) $orderId]);

            $order = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$order) {
                throw new RuntimeException('Pesanan tidak ditemukan.');
            }

            $isBuyer = (int) $order['buyer_id'] === $userId;
            $isSeller = (int) $order['seller_id'] === $userId;

            if (!$isBuyer && !$isSeller) {
                throw new RuntimeException(
                    'Kamu tidak memiliki akses untuk mengubah pesanan ini.'
                );
            }

            $currentStatus = $order['order_status'];
            $newStatus = '';

            if ($action === 'approve') {
                if (!$isSeller || $currentStatus !== 'pending') {
                    throw new RuntimeException(
                        'Hanya penjual yang dapat menyetujui pesanan pending.'
                    );
                }

                $newStatus = 'approved';

            } elseif ($action === 'cancel') {
                if ($currentStatus !== 'pending') {
                    throw new RuntimeException(
                        'Hanya pesanan pending yang dapat dibatalkan.'
                    );
                }

                $newStatus = 'cancelled';

            } elseif ($action === 'complete') {
                if (!$isBuyer || $currentStatus !== 'approved') {
                    throw new RuntimeException(
                        'Hanya pembeli yang dapat menyelesaikan pesanan approved.'
                    );
                }

                $newStatus = 'completed';
            }

            if ($newStatus === 'completed') {
                $update = $this->db->prepare("
                    UPDATE orders
                    SET order_status = 'completed',
                        completed_at = NOW()
                    WHERE order_id = :order_id
                      AND order_status = 'approved'
                ");

                $update->execute([
                    'order_id' => (int) $orderId
                ]);

            } else {
                $update = $this->db->prepare("
                    UPDATE orders
                    SET order_status = :new_status
                    WHERE order_id = :order_id
                      AND order_status = :current_status
                ");

                $update->execute([
                    'new_status' => $newStatus,
                    'order_id' => (int) $orderId,
                    'current_status' => $currentStatus
                ]);
            }

            if ($update->rowCount() !== 1) {
                throw new RuntimeException(
                    'Status pesanan gagal diperbarui. Silakan muat ulang halaman.'
                );
            }

            /**
             * Prompt AI:
             * Pulihkan semua produk pada order_items ketika pesanan
             * dibatalkan, bukan hanya produk pertama.
             */
            if ($newStatus === 'cancelled') {
                $restoreProducts = $this->db->prepare("
                    UPDATE products p
                    INNER JOIN order_items oi
                        ON oi.product_id = p.product_id
                    SET p.product_status = 'available'
                    WHERE oi.order_id = :order_id
                      AND p.product_status = 'sold'
                ");

                $restoreProducts->execute([
                    'order_id' => (int) $orderId
                ]);
            }

            $this->db->commit();

            $messages = [
                'approved' => 'Pesanan berhasil disetujui.',
                'cancelled' => 'Pesanan berhasil dibatalkan.',
                'completed' => 'Pesanan berhasil diselesaikan.'
            ];

            $_SESSION['success'] = $messages[$newStatus];

        } catch (RuntimeException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            $_SESSION['error'] = $e->getMessage();

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            error_log(
                'SecondMove orderUpdate error: ' . $e->getMessage()
            );

            $_SESSION['error'] =
                'Terjadi kesalahan sistem saat memperbarui pesanan.';
        }

        header(
            'Location: ' . url(
                'index.php?page=order-detail&id=' . (int) $orderId
            )
        );
        exit;
    }
}
