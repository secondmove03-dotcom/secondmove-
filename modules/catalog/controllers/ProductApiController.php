
<?php
/**
 * SECONDMOVE - PRODUCT API CONTROLLER
 *
 * Prompt AI:
 * Kembangkan API produk SecondMove menjadi CRUD JSON lengkap.
 * Tambahkan validasi server-side, CSRF, autentikasi pengguna,
 * pemeriksaan kepemilikan produk, dan HTTP status code.
 * Pertahankan fungsi katalog, pencarian, filter, dan pengurutan.
 * Tidak menambahkan fitur upload gambar baru.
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
     * Memastikan pengguna sudah login.
     */
    private function requireUser(): int
    {
        $userId = $_SESSION['user']['user_id'] ?? null;

        if (
            !$userId
            || ($_SESSION['user']['role'] ?? '') !== 'user'
        ) {
            $this->respond(401, [
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ]);
        }

        return (int) $userId;
    }

    /**
     * Memeriksa HTTP method.
     */
    private function requireMethod(string $method): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== $method) {
            header('Allow: ' . $method);

            $this->respond(405, [
                'success' => false,
                'message' => 'Metode permintaan tidak diizinkan.'
            ]);
        }
    }

    /**
     * Membaca input JSON atau form.
     */
    private function getInput(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (stripos($contentType, 'application/json') !== false) {
            $rawInput = file_get_contents('php://input');
            $data = json_decode($rawInput, true);

            if (!is_array($data)) {
                $this->respond(400, [
                    'success' => false,
                    'message' => 'Format JSON tidak valid.'
                ]);
            }

            return $data;
        }

        if (
            in_array($_SERVER['REQUEST_METHOD'] ?? '', ['PUT', 'PATCH'])
            && empty($_POST)
        ) {
            $rawInput = file_get_contents('php://input');
            $data = [];

            parse_str($rawInput, $data);

            return $data;
        }

        return $_POST;
    }

    /**
     * Memvalidasi token CSRF.
     */
    private function validateCsrf(array $input): void
    {
        $token = $input['csrf_token']
            ?? $input['_token']
            ?? $_SERVER['HTTP_X_CSRF_TOKEN']
            ?? '';

        if (!verify_csrf((string) $token)) {
            $this->respond(419, [
                'success' => false,
                'message' => 'Token CSRF tidak valid atau sesi kedaluwarsa.'
            ]);
        }
    }

    /**
     * Validasi data produk di server.
     */
    private function validateProduct(array $input): array
    {
        $errors = [];

        $productName = trim($input['product_name'] ?? '');
        $description = trim($input['description'] ?? '');
        $price = $input['price'] ?? '';
        $categoryId = filter_var(
            $input['category_id'] ?? null,
            FILTER_VALIDATE_INT
        );
        $itemCondition = trim($input['item_condition'] ?? '');
        $codLocation = trim($input['cod_location'] ?? '');
        $sizeChoice = trim($input['size_choice'] ?? '');
        $sizeDetail = trim($input['size_detail'] ?? '');

        if ($productName === '') {
            $errors['product_name'] = 'Nama produk wajib diisi.';
        } elseif (mb_strlen($productName) > 150) {
            $errors['product_name'] = 'Nama produk maksimal 150 karakter.';
        }

        if (mb_strlen($description) > 5000) {
            $errors['description'] = 'Deskripsi maksimal 5000 karakter.';
        }

        if (
            $price === ''
            || !is_numeric($price)
            || !is_finite((float) $price)
            || (float) $price <= 0
        ) {
            $errors['price'] = 'Harga harus berupa angka lebih dari 0.';
        }

        if ($categoryId === false || $categoryId < 1) {
            $errors['category_id'] = 'Kategori produk tidak valid.';
        }

        if ($itemCondition === '') {
            $errors['item_condition'] = 'Kondisi produk wajib dipilih.';
        } elseif (mb_strlen($itemCondition) > 50) {
            $errors['item_condition'] = 'Kondisi produk tidak valid.';
        }

        if ($codLocation === '') {
            $errors['cod_location'] = 'Lokasi COD wajib diisi.';
        } elseif (mb_strlen($codLocation) > 255) {
            $errors['cod_location'] = 'Lokasi COD maksimal 255 karakter.';
        }

        if (mb_strlen($sizeChoice) > 50) {
            $errors['size_choice'] = 'Pilihan ukuran maksimal 50 karakter.';
        }

        if (mb_strlen($sizeDetail) > 255) {
            $errors['size_detail'] = 'Detail ukuran maksimal 255 karakter.';
        }

        if ($categoryId !== false && $categoryId > 0) {
            $categories = $this->products->getCategories();

            $categoryIds = array_map(
                'intval',
                array_column($categories, 'category_id')
            );

            if (!in_array($categoryId, $categoryIds, true)) {
                $errors['category_id'] = 'Kategori tidak ditemukan.';
            }
        }

        if (!empty($errors)) {
            $this->respond(422, [
                'success' => false,
                'message' => 'Validasi data produk gagal.',
                'errors' => $errors
            ]);
        }

        return [
            'category_id' => (int) $categoryId,
            'product_name' => $productName,
            'description' => $description,
            'price' => (float) $price,
            'item_condition' => $itemCondition,
            'cod_location' => $codLocation,
            'size_choice' => $sizeChoice !== '' ? $sizeChoice : null,
            'size_detail' => $sizeDetail
        ];
    }

    /**
     * GET /api/products
     * Menampilkan katalog produk.
     */
    public function index(): void
    {
        $this->requireMethod('GET');
        $this->requireUser();

        header('Cache-Control: no-store');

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

        $categoryId = null;

        if (isset($_GET['category']) && $_GET['category'] !== '') {
            $categoryId = filter_var(
                $_GET['category'],
                FILTER_VALIDATE_INT
            );

            if ($categoryId === false || $categoryId < 1) {
                $this->respond(422, [
                    'success' => false,
                    'message' => 'Kategori tidak valid.'
                ]);
            }
        }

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

            $items = array_slice($items, 0, 20);

            $this->respond(200, [
                'success' => true,
                'message' => 'Data produk berhasil diambil.',
                'total' => count($items),
                'data' => $items
            ]);

        } catch (Throwable $exception) {
            error_log('[Product API Index] ' . $exception->getMessage());

            $this->respond(500, [
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil produk.'
            ]);
        }
    }

    /**
     * GET /api/products/{id}
     * Menampilkan detail produk.
     */
    public function show(int $productId): void
    {
        $this->requireMethod('GET');
        $this->requireUser();

        if ($productId < 1) {
            $this->respond(400, [
                'success' => false,
                'message' => 'ID produk tidak valid.'
            ]);
        }

        try {
            $product = $this->products->find($productId);

            if (!$product) {
                $this->respond(404, [
                    'success' => false,
                    'message' => 'Produk tidak ditemukan.'
                ]);
            }

            $this->respond(200, [
                'success' => true,
                'message' => 'Detail produk berhasil diambil.',
                'data' => $product
            ]);

        } catch (Throwable $exception) {
            error_log('[Product API Show] ' . $exception->getMessage());

            $this->respond(500, [
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil detail produk.'
            ]);
        }
    }

    /**
     * POST /api/products
     * Menambahkan produk.
     */
    public function store(): void
    {
        $this->requireMethod('POST');

        $sellerId = $this->requireUser();
        $input = $this->getInput();

        $this->validateCsrf($input);

        $data = $this->validateProduct($input);

        try {
            $data['seller_id'] = $sellerId;

            $productId = $this->products->create($data);

            $this->respond(201, [
                'success' => true,
                'message' => 'Produk berhasil ditambahkan.',
                'data' => [
                    'product_id' => $productId
                ]
            ]);

        } catch (Throwable $exception) {
            error_log('[Product API Store] ' . $exception->getMessage());

            $this->respond(500, [
                'success' => false,
                'message' => 'Terjadi kesalahan saat menambahkan produk.'
            ]);
        }
    }

    /**
     * PUT /api/products/{id}
     * Mengubah produk milik pengguna.
     */
    public function update(int $productId): void
    {
        $this->requireMethod('PUT');

        $sellerId = $this->requireUser();

        if ($productId < 1) {
            $this->respond(400, [
                'success' => false,
                'message' => 'ID produk tidak valid.'
            ]);
        }

        $input = $this->getInput();

        $this->validateCsrf($input);

        try {
            if (!$this->products->owns($productId, $sellerId)) {
                $this->respond(404, [
                    'success' => false,
                    'message' => 'Produk tidak ditemukan atau bukan milik Anda.'
                ]);
            }

            $data = $this->validateProduct($input);

            // Pertahankan status produk yang sudah tersimpan.
            $existingProduct = $this->products->find($productId);

            if (!$existingProduct) {
                $this->respond(404, [
                    'success' => false,
                    'message' => 'Produk tidak ditemukan.'
                ]);
            }

            $data['product_status'] = $existingProduct['product_status'];

            $updated = $this->products->update(
                $productId,
                $sellerId,
                $data
            );

            if (!$updated) {
                $this->respond(500, [
                    'success' => false,
                    'message' => 'Produk gagal diperbarui.'
                ]);
            }

            $this->respond(200, [
                'success' => true,
                'message' => 'Produk berhasil diperbarui.',
                'data' => [
                    'product_id' => $productId
                ]
            ]);

        } catch (Throwable $exception) {
            error_log('[Product API Update] ' . $exception->getMessage());

            $this->respond(500, [
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui produk.'
            ]);
        }
    }

    /**
     * DELETE /api/products/{id}
     * Menghapus produk milik pengguna.
     */
    public function destroy(int $productId): void
    {
        $this->requireMethod('DELETE');

        $sellerId = $this->requireUser();

        if ($productId < 1) {
            $this->respond(400, [
                'success' => false,
                'message' => 'ID produk tidak valid.'
            ]);
        }

        $input = $this->getInput();

        $this->validateCsrf($input);

        try {
            if (!$this->products->owns($productId, $sellerId)) {
                $this->respond(404, [
                    'success' => false,
                    'message' => 'Produk tidak ditemukan atau bukan milik Anda.'
                ]);
            }

            $deleted = $this->products->delete(
                $productId,
                $sellerId
            );

            if (!$deleted) {
                $this->respond(500, [
                    'success' => false,
                    'message' => 'Produk gagal dihapus.'
                ]);
            }

            $this->respond(200, [
                'success' => true,
                'message' => 'Produk berhasil dihapus.'
            ]);

        } catch (Throwable $exception) {
            error_log('[Product API Delete] ' . $exception->getMessage());

            $this->respond(500, [
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus produk.'
            ]);
        }
    }

    /**
     * Mengirim respons JSON.
     */
    private function respond(int $status, array $payload): void
    {
        http_response_code($status);

        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');

        echo json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_INVALID_UTF8_SUBSTITUTE
        );

        exit;
    }
}
