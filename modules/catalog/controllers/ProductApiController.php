
<?php
/**
 * SECONDMOVE - PRODUCT API CONTROLLER
 *
 * Prompt AI:
 * Buat endpoint API JSON untuk katalog produk SecondMove menggunakan
 * ProductModel yang sudah tersedia, dengan autentikasi pengguna,
 * validasi parameter, pembatasan hasil, dan HTTP status code.
 */

require_once __DIR__ . '/../models/ProductModel.php';

class ProductApiController
{
    private PDO $db;
    private ProductModel $products;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->products = new ProductModel($db);
    }

    /**
     * Mengambil daftar produk dalam format JSON.
     */
    public function index(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
            header('Allow: GET');

            $this->respond(405, [
                'success' => false,
                'message' => 'Metode permintaan tidak diizinkan.'
            ]);
        }

        // Endpoint hanya dapat digunakan pengguna yang sudah login.
        if (
            empty($_SESSION['user']['user_id'])
            || ($_SESSION['user']['role'] ?? '') !== 'user'
        ) {
            $this->respond(401, [
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ]);
        }

        // Validasi kata kunci.
        $keyword = $_GET['q'] ?? '';

        if (!is_string($keyword)) {
            $this->respond(422, [
                'success' => false,
                'message' => 'Kata kunci tidak valid.'
            ]);
        }

        $keyword = trim($keyword);

        if (mb_strlen($keyword) > 100) {
            $this->respond(422, [
                'success' => false,
                'message' => 'Kata kunci maksimal 100 karakter.'
            ]);
        }

        // Validasi kategori.
        $categoryId = null;

        if (isset($_GET['category']) && $_GET['category'] !== '') {
            $category = filter_var(
                $_GET['category'],
                FILTER_VALIDATE_INT
            );

            if ($category === false || $category < 1) {
                $this->respond(422, [
                    'success' => false,
                    'message' => 'Kategori tidak valid.'
                ]);
            }

            $categoryId = $category;
        }

        // Validasi pengurutan.
        $sort = $_GET['sort'] ?? 'newest';

        $allowedSort = [
            'newest',
            'cheapest',
            'expensive',
            'area'
        ];

        if (
            !is_string($sort)
            || !in_array($sort, $allowedSort, true)
        ) {
            $this->respond(422, [
                'success' => false,
                'message' => 'Pilihan pengurutan tidak valid.'
            ]);
        }

        try {
            $items = $this->products->getCatalog(
                $categoryId,
                $keyword,
                $sort
            );

            // Batasi jumlah produk yang dikirim melalui API.
            $items = array_slice($items, 0, 20);

            $data = [];

            foreach ($items as $item) {
                $data[] = [
                    'product_id' => (int) $item['product_id'],
                    'product_name' => $item['product_name'],
                    'description' => $item['description'],
                    'price' => (float) $item['price'],
                    'item_condition' => $item['item_condition'],
                    'product_status' => $item['product_status'],
                    'cod_location' => $item['cod_location'],
                    'size_choice' => $item['size_choice'],
                    'size_detail' => $item['size_detail'],
                    'category_name' => $item['category_name'],
                    'seller_name' => $item['seller_name'],
                    'main_image' => $item['main_image']
                ];
            }

            $this->respond(200, [
                'success' => true,
                'message' => 'Data produk berhasil diambil.',
                'total' => count($data),
                'data' => $data
            ]);

        } catch (Throwable $exception) {
            error_log(
                '[SecondMove Product API] '
                . $exception->getMessage()
            );

            $this->respond(500, [
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data produk.'
            ]);
        }
    }

    /**
     * Mengirim respons JSON dan menghentikan proses.
     */
    private function respond(int $status, array $payload): void
    {
        http_response_code($status);

        echo json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_INVALID_UTF8_SUBSTITUTE
        );

        exit;
    }
}
