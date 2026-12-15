
<?php
/**
 * Prompt AI:
 * Perbaiki ProductModel SecondMove agar ukuran produk tersimpan
 * dan dapat dibaca kembali saat tambah, edit, dan menampilkan produk.
 * Pertahankan seluruh fungsi katalog, pencarian, CRUD, dan gambar.
 */

class ProductModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getCategories(): array
    {
        $stmt = $this->db->query(
            "SELECT category_id, category_name
             FROM categories
             ORDER BY category_name ASC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCatalog(
        ?int $categoryId = null,
        string $keyword = '',
        string $sort = 'newest'
    ): array {
        $sql = "
            SELECT
                p.*,
                c.category_name,
                u.full_name AS seller_name,
                (
                    SELECT pi.image_path
                    FROM product_images pi
                    WHERE pi.product_id = p.product_id
                    ORDER BY pi.is_primary DESC, pi.image_id ASC
                    LIMIT 1
                ) AS main_image
            FROM products p
            INNER JOIN categories c
                ON c.category_id = p.category_id
            INNER JOIN users u
                ON u.user_id = p.seller_id
            WHERE p.product_status = 'available'
              AND u.account_status = 'active'
        ";

        $params = [];

        if ($categoryId !== null && $categoryId > 0) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }

        $keyword = trim($keyword);

        if ($keyword !== '') {
            $sql .= "
                AND (
                    p.product_name LIKE ?
                    OR COALESCE(p.description, '') LIKE ?
                    OR c.category_name LIKE ?
                    OR COALESCE(p.cod_location, '') LIKE ?
                    OR u.full_name LIKE ?
                )
            ";

            $search = '%' . $keyword . '%';

            for ($i = 0; $i < 5; $i++) {
                $params[] = $search;
            }
        }

        switch ($sort) {
            case 'cheapest':
                $sql .= " ORDER BY p.price ASC, p.created_at DESC";
                break;

            case 'expensive':
                $sql .= " ORDER BY p.price DESC, p.created_at DESC";
                break;

            case 'area':
                $sql .= "
                    ORDER BY
                        (p.cod_location IS NULL) ASC,
                        p.cod_location ASC,
                        p.created_at DESC
                ";
                break;

            default:
                $sql .= " ORDER BY p.created_at DESC";
                break;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSellerProducts(int $sellerId): array
    {
        $stmt = $this->db->prepare("
            SELECT
                p.*,
                c.category_name,
                (
                    SELECT pi.image_path
                    FROM product_images pi
                    WHERE pi.product_id = p.product_id
                    ORDER BY pi.is_primary DESC, pi.image_id ASC
                    LIMIT 1
                ) AS main_image
            FROM products p
            INNER JOIN categories c
                ON c.category_id = p.category_id
            WHERE p.seller_id = ?
            ORDER BY p.created_at DESC
        ");

        $stmt->execute([$sellerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $productId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                p.*,
                c.category_name,
                u.full_name AS seller_name
            FROM products p
            INNER JOIN categories c
                ON c.category_id = p.category_id
            INNER JOIN users u
                ON u.user_id = p.seller_id
            WHERE p.product_id = ?
            LIMIT 1
        ");

        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            return null;
        }

        $imageStmt = $this->db->prepare("
            SELECT image_id, image_path, is_primary
            FROM product_images
            WHERE product_id = ?
            ORDER BY is_primary DESC, image_id ASC
        ");

        $imageStmt->execute([$productId]);

        $product['images'] = $imageStmt->fetchAll(PDO::FETCH_ASSOC);

        return $product;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO products (
                seller_id,
                category_id,
                product_name,
                description,
                price,
                item_condition,
                product_status,
                cod_location,
                size_choice,
                size_detail
            ) VALUES (?, ?, ?, ?, ?, ?, 'available', ?, ?, ?)
        ");

        $stmt->execute([
            (int) $data['seller_id'],
            (int) $data['category_id'],
            trim($data['product_name']),
            trim($data['description'] ?? ''),
            (float) $data['price'],
            $data['item_condition'],
            trim($data['cod_location']),
            $data['size_choice'] ?? null,
            trim($data['size_detail'] ?? '') !== ''
                ? trim($data['size_detail'])
                : null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(
        int $productId,
        int $sellerId,
        array $data
    ): bool {
        $stmt = $this->db->prepare("
            UPDATE products SET
                category_id = ?,
                product_name = ?,
                description = ?,
                price = ?,
                item_condition = ?,
                cod_location = ?,
                product_status = ?,
                size_choice = ?,
                size_detail = ?,
                updated_at = CURRENT_TIMESTAMP
            WHERE product_id = ?
              AND seller_id = ?
        ");

        return $stmt->execute([
            (int) $data['category_id'],
            trim($data['product_name']),
            trim($data['description'] ?? ''),
            (float) $data['price'],
            $data['item_condition'],
            trim($data['cod_location']),
            $data['product_status'],
            $data['size_choice'] ?? null,
            trim($data['size_detail'] ?? '') !== ''
                ? trim($data['size_detail'])
                : null,
            $productId,
            $sellerId
        ]);
    }

    public function delete(int $productId, int $sellerId): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM products
            WHERE product_id = ?
              AND seller_id = ?
        ");

        return $stmt->execute([$productId, $sellerId]);
    }

    public function addImages(int $productId, array $paths): void
    {
        if (!$paths) {
            return;
        }

        $stmt = $this->db->prepare("
            INSERT INTO product_images (
                product_id,
                image_path,
                is_primary
            ) VALUES (?, ?, ?)
        ");

        foreach (array_values($paths) as $index => $path) {
            $stmt->execute([
                $productId,
                $path,
                $index === 0 ? 1 : 0
            ]);
        }
    }

    public function removeImages(int $productId): array
    {
        $stmt = $this->db->prepare("
            SELECT image_path
            FROM product_images
            WHERE product_id = ?
        ");

        $stmt->execute([$productId]);
        $paths = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $delete = $this->db->prepare("
            DELETE FROM product_images
            WHERE product_id = ?
        ");

        $delete->execute([$productId]);

        return $paths;
    }

    public function owns(int $productId, int $sellerId): bool
    {
        $stmt = $this->db->prepare("
            SELECT 1
            FROM products
            WHERE product_id = ?
              AND seller_id = ?
            LIMIT 1
        ");

        $stmt->execute([$productId, $sellerId]);

        return (bool) $stmt->fetchColumn();
    }
}
