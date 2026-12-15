
<?php
/**
 * Prompt AI:
 * Pertahankan struktur dan fungsi OrderModel SecondMove.
 * Perbaiki transaksi pembelian COD agar produk yang berhasil
 * dipesan otomatis berubah menjadi sold dalam transaksi PDO yang sama.
 * Pertahankan penguncian produk, validasi, daftar pesanan,
 * statistik pesanan, dan detail pesanan.
 */

class OrderModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Membuat pesanan COD.
     */
    public function createCodOrder(
        int $buyerId,
        int $productId,
        string $codLocation = 'Titik COD kampus - sepakati dengan penjual'
    ): int {
        try {
            $this->db->beginTransaction();

            // Kunci produk agar tidak dibeli bersamaan oleh dua pengguna.
            $stmt = $this->db->prepare("
                SELECT product_id, seller_id, price, product_status
                FROM products
                WHERE product_id = :product_id
                LIMIT 1
                FOR UPDATE
            ");

            $stmt->execute(['product_id' => $productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                throw new RuntimeException('Produk tidak ditemukan.');
            }

            if ($product['product_status'] !== 'available') {
                throw new RuntimeException('Produk sudah tidak tersedia.');
            }

            if ((int) $product['seller_id'] === $buyerId) {
                throw new RuntimeException('Kamu tidak dapat membeli produk sendiri.');
            }

            $sellerId = (int) $product['seller_id'];
            $price = (float) $product['price'];

            if ($price <= 0) {
                throw new RuntimeException('Harga produk tidak valid.');
            }

            // Pastikan akun penjual masih aktif.
            $sellerCheck = $this->db->prepare("
                SELECT user_id
                FROM users
                WHERE user_id = :seller_id
                  AND account_status = 'active'
                  AND role = 'user'
                LIMIT 1
            ");

            $sellerCheck->execute(['seller_id' => $sellerId]);

            if (!$sellerCheck->fetch(PDO::FETCH_ASSOC)) {
                throw new RuntimeException('Akun penjual tidak aktif.');
            }

            // Buat transaksi.
            $insertOrder = $this->db->prepare("
                INSERT INTO orders (
                    buyer_id,
                    seller_id,
                    order_status,
                    cod_datetime,
                    cod_location,
                    payment_method,
                    ordered_at
                ) VALUES (
                    :buyer_id,
                    :seller_id,
                    'pending',
                    NULL,
                    :cod_location,
                    'cash',
                    NOW()
                )
            ");

            $insertOrder->execute([
                'buyer_id' => $buyerId,
                'seller_id' => $sellerId,
                'cod_location' => $codLocation
            ]);

            $orderId = (int) $this->db->lastInsertId();

            // Masukkan barang ke detail transaksi.
            $insertItem = $this->db->prepare("
                INSERT INTO order_items (
                    order_id,
                    product_id,
                    quantity,
                    unit_price
                ) VALUES (
                    :order_id,
                    :product_id,
                    1,
                    :unit_price
                )
            ");

            $insertItem->execute([
                'order_id' => $orderId,
                'product_id' => $productId,
                'unit_price' => $price
            ]);

            // Tandai produk sebagai terjual setelah pesanan berhasil dibuat.
            // Kondisi available mencegah perubahan status yang tidak sesuai.
            $updateProduct = $this->db->prepare("
                UPDATE products
                SET product_status = 'sold'
                WHERE product_id = :product_id
                  AND product_status = 'available'
            ");

            $updateProduct->execute([
                'product_id' => $productId
            ]);

            if ($updateProduct->rowCount() !== 1) {
                throw new RuntimeException(
                    'Produk sudah dipesan pengguna lain. Silakan pilih produk lain.'
                );
            }

            // Simpan seluruh perubahan secara bersamaan.
            $this->db->commit();

            return $orderId;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Daftar pesanan pembeli atau penjual.
     */
    public function forUser(
        int $userId,
        string $role = 'buyer',
        string $status = 'all',
        string $keyword = ''
    ): array {
        $where = [];
        $params = [];

        if ($role === 'buyer') {
            $where[] = 'o.buyer_id = :buyer_id';
            $params['buyer_id'] = $userId;
        } else {
            $where[] = 'o.seller_id = :seller_id';
            $params['seller_id'] = $userId;
        }

        $allowedStatuses = [
            'pending',
            'approved',
            'completed',
            'cancelled'
        ];

        if ($status !== 'all' && in_array($status, $allowedStatuses, true)) {
            $where[] = 'o.order_status = :status';
            $params['status'] = $status;
        }

        if ($keyword !== '') {
            $where[] = "(
                p.product_name LIKE :keyword_product
                OR buyer.full_name LIKE :keyword_buyer
                OR seller.full_name LIKE :keyword_seller
                OR CAST(o.order_id AS CHAR) LIKE :keyword_order
            )";

            $like = '%' . $keyword . '%';
            $params['keyword_product'] = $like;
            $params['keyword_buyer'] = $like;
            $params['keyword_seller'] = $like;
            $params['keyword_order'] = $like;
        }

        $sql = "
            SELECT
                o.*,
                oi.quantity,
                oi.unit_price,
                p.product_id,
                p.product_name,
                p.item_condition,
                c.category_name,
                buyer.full_name AS buyer_name,
                seller.full_name AS seller_name,
                (
                    SELECT pi.image_path
                    FROM product_images pi
                    WHERE pi.product_id = p.product_id
                    ORDER BY pi.is_primary DESC, pi.image_id ASC
                    LIMIT 1
                ) AS main_image
            FROM orders o
            INNER JOIN order_items oi ON oi.order_id = o.order_id
            INNER JOIN products p ON p.product_id = oi.product_id
            LEFT JOIN categories c ON c.category_id = p.category_id
            INNER JOIN users buyer ON buyer.user_id = o.buyer_id
            INNER JOIN users seller ON seller.user_id = o.seller_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY o.ordered_at DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Statistik pesanan.
     */
    public function countsForUser(int $userId, string $role): array
    {
        $column = $role === 'seller' ? 'seller_id' : 'buyer_id';

        $stmt = $this->db->prepare("
            SELECT
                COUNT(*) AS total,
                SUM(order_status = 'pending') AS pending,
                SUM(order_status = 'approved') AS approved,
                SUM(order_status = 'completed') AS completed,
                SUM(order_status = 'cancelled') AS cancelled
            FROM orders
            WHERE {$column} = :user_id
        ");

        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'total' => (int) ($row['total'] ?? 0),
            'pending' => (int) ($row['pending'] ?? 0),
            'approved' => (int) ($row['approved'] ?? 0),
            'completed' => (int) ($row['completed'] ?? 0),
            'cancelled' => (int) ($row['cancelled'] ?? 0),
            'active' => (int) ($row['pending'] ?? 0) + (int) ($row['approved'] ?? 0)
        ];
    }

    /**
     * Detail pesanan hanya dapat dibuka oleh pembeli atau penjual terkait.
     */
    public function findForParticipant(int $orderId, int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                o.*,
                oi.quantity,
                oi.unit_price,
                p.product_id,
                p.product_name,
                p.description,
                p.item_condition,
                c.category_name,
                buyer.full_name AS buyer_name,
                buyer.email AS buyer_email,
                buyer.whatsapp_number AS buyer_whatsapp,
                seller.full_name AS seller_name,
                seller.email AS seller_email,
                seller.whatsapp_number AS seller_whatsapp,
                (
                    SELECT pi.image_path
                    FROM product_images pi
                    WHERE pi.product_id = p.product_id
                    ORDER BY pi.is_primary DESC, pi.image_id ASC
                    LIMIT 1
                ) AS main_image
            FROM orders o
            INNER JOIN order_items oi ON oi.order_id = o.order_id
            INNER JOIN products p ON p.product_id = oi.product_id
            LEFT JOIN categories c ON c.category_id = p.category_id
            INNER JOIN users buyer ON buyer.user_id = o.buyer_id
            INNER JOIN users seller ON seller.user_id = o.seller_id
            WHERE o.order_id = :order_id
              AND (o.buyer_id = :buyer_id OR o.seller_id = :seller_id)
            LIMIT 1
        ");

        $stmt->execute([
            'order_id' => $orderId,
            'buyer_id' => $userId,
            'seller_id' => $userId
        ]);

        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        return $order ?: null;
    }
}
