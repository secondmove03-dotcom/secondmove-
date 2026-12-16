
<?php
/**
 * Prompt AI:
 * Kembangkan OrderModel SecondMove agar mendukung pesanan dengan
 * beberapa produk. Pertahankan transaksi COD, validasi produk,
 * penguncian database, statistik, dan kompatibilitas data pesanan lama.
 */

class OrderModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Membuat pesanan COD untuk satu produk.
     * Tetap kompatibel dengan tombol Beli Sekarang yang sudah ada.
     */
    public function createCodOrder(
        int $buyerId,
        int $productId,
        string $codLocation = 'Titik COD kampus - sepakati dengan penjual'
    ): int {
        try {
            $this->db->beginTransaction();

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
                throw new RuntimeException(
                    'Kamu tidak dapat membeli produk sendiri.'
                );
            }

            $sellerId = (int) $product['seller_id'];
            $price = (float) $product['price'];

            if ($price <= 0) {
                throw new RuntimeException('Harga produk tidak valid.');
            }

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
     * Satu baris hasil untuk satu order, bukan satu baris per produk.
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

        if (
            $status !== 'all' &&
            in_array($status, $allowedStatuses, true)
        ) {
            $where[] = 'o.order_status = :status';
            $params['status'] = $status;
        }

        if ($keyword !== '') {
            $where[] = "(
                EXISTS (
                    SELECT 1
                    FROM order_items search_oi
                    INNER JOIN products search_p
                        ON search_p.product_id = search_oi.product_id
                    WHERE search_oi.order_id = o.order_id
                      AND search_p.product_name LIKE :keyword_product
                )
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

                1 AS quantity,

                COALESCE((
                    SELECT SUM(
                        oi_total.quantity * oi_total.unit_price
                    )
                    FROM order_items oi_total
                    WHERE oi_total.order_id = o.order_id
                ), 0) AS unit_price,

                (
                    SELECT COUNT(*)
                    FROM order_items oi_count
                    WHERE oi_count.order_id = o.order_id
                ) AS item_count,

                (
                    SELECT GROUP_CONCAT(
                        p.product_name
                        ORDER BY oi.order_item_id
                        SEPARATOR ', '
                    )
                    FROM order_items oi
                    INNER JOIN products p
                        ON p.product_id = oi.product_id
                    WHERE oi.order_id = o.order_id
                ) AS product_name,

                (
                    SELECT p.product_id
                    FROM order_items oi
                    INNER JOIN products p
                        ON p.product_id = oi.product_id
                    WHERE oi.order_id = o.order_id
                    ORDER BY oi.order_item_id
                    LIMIT 1
                ) AS product_id,

                (
                    SELECT p.item_condition
                    FROM order_items oi
                    INNER JOIN products p
                        ON p.product_id = oi.product_id
                    WHERE oi.order_id = o.order_id
                    ORDER BY oi.order_item_id
                    LIMIT 1
                ) AS item_condition,

                (
                    SELECT GROUP_CONCAT(
                        DISTINCT c.category_name
                        SEPARATOR ', '
                    )
                    FROM order_items oi
                    INNER JOIN products p
                        ON p.product_id = oi.product_id
                    LEFT JOIN categories c
                        ON c.category_id = p.category_id
                    WHERE oi.order_id = o.order_id
                ) AS category_name,

                buyer.full_name AS buyer_name,
                seller.full_name AS seller_name,

                (
                    SELECT pi.image_path
                    FROM order_items oi
                    INNER JOIN product_images pi
                        ON pi.product_id = oi.product_id
                    WHERE oi.order_id = o.order_id
                    ORDER BY
                        pi.is_primary DESC,
                        pi.image_id ASC
                    LIMIT 1
                ) AS main_image

            FROM orders o

            INNER JOIN users buyer
                ON buyer.user_id = o.buyer_id

            INNER JOIN users seller
                ON seller.user_id = o.seller_id

            WHERE " . implode(' AND ', $where) . "

            ORDER BY o.ordered_at DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Statistik pesanan berdasarkan peran pengguna.
     */
    public function countsForUser(int $userId, string $role): array
    {
        $column = $role === 'seller'
            ? 'seller_id'
            : 'buyer_id';

        $stmt = $this->db->prepare("
            SELECT
                COUNT(*) AS total,
                COALESCE(SUM(order_status = 'pending'), 0) AS pending,
                COALESCE(SUM(order_status = 'approved'), 0) AS approved,
                COALESCE(SUM(order_status = 'completed'), 0) AS completed,
                COALESCE(SUM(order_status = 'cancelled'), 0) AS cancelled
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
            'active' =>
                (int) ($row['pending'] ?? 0) +
                (int) ($row['approved'] ?? 0)
        ];
    }

    /**
     * Detail pesanan dan seluruh produk di dalamnya.
     * Data produk pertama tetap disediakan untuk kompatibilitas
     * dengan tampilan detail.php yang lama.
     */
    public function findForParticipant(
        int $orderId,
        int $userId
    ): ?array {
        $stmt = $this->db->prepare("
            SELECT
                o.*,
                buyer.full_name AS buyer_name,
                buyer.email AS buyer_email,
                buyer.whatsapp_number AS buyer_whatsapp,
                seller.full_name AS seller_name,
                seller.email AS seller_email,
                seller.whatsapp_number AS seller_whatsapp
            FROM orders o

            INNER JOIN users buyer
                ON buyer.user_id = o.buyer_id

            INNER JOIN users seller
                ON seller.user_id = o.seller_id

            WHERE o.order_id = :order_id
              AND (
                  o.buyer_id = :buyer_id
                  OR o.seller_id = :seller_id
              )

            LIMIT 1
        ");

        $stmt->execute([
            'order_id' => $orderId,
            'buyer_id' => $userId,
            'seller_id' => $userId
        ]);

        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return null;
        }

        $itemsQuery = $this->db->prepare("
            SELECT
                oi.order_item_id,
                oi.product_id,
                oi.quantity,
                oi.unit_price,
                (oi.quantity * oi.unit_price) AS subtotal,
                p.product_name,
                p.description,
                p.item_condition,
                c.category_name,

                (
                    SELECT pi.image_path
                    FROM product_images pi
                    WHERE pi.product_id = p.product_id
                    ORDER BY
                        pi.is_primary DESC,
                        pi.image_id ASC
                    LIMIT 1
                ) AS main_image

            FROM order_items oi

            INNER JOIN products p
                ON p.product_id = oi.product_id

            LEFT JOIN categories c
                ON c.category_id = p.category_id

            WHERE oi.order_id = :order_id

            ORDER BY oi.order_item_id ASC
        ");

        $itemsQuery->execute([
            'order_id' => $orderId
        ]);

        $items = $itemsQuery->fetchAll(PDO::FETCH_ASSOC);

        if (!$items) {
            return null;
        }

        $firstItem = $items[0];

        // Pertahankan field produk tunggal untuk tampilan lama.
        $order['product_id'] = $firstItem['product_id'];
        $order['product_name'] = $firstItem['product_name'];
        $order['description'] = $firstItem['description'];
        $order['item_condition'] = $firstItem['item_condition'];
        $order['category_name'] = $firstItem['category_name'];
        $order['main_image'] = $firstItem['main_image'];
        $order['quantity'] = $firstItem['quantity'];
        $order['unit_price'] = $firstItem['unit_price'];

        $order['items'] = $items;
        $order['item_count'] = count($items);

        $order['total_price'] = array_sum(
            array_map(
                static fn(array $item): float =>
                    (float) $item['subtotal'],
                $items
            )
        );

        return $order;
    }
}
