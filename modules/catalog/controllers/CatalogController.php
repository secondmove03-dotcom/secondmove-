
<?php
/**
 * Prompt AI:
 * Tambahkan fitur detail produk SecondMove menggunakan ProductModel
 * tanpa mengubah fungsi katalog, pencarian, CRUD, dan upload gambar.
 */

require_once __DIR__ . '/../models/ProductModel.php';

class CatalogController
{
    private PDO $db;
    private ProductModel $products;
    private string $uploadDirectory;
    private string $uploadRelativePath = 'assets/uploads/products';

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->products = new ProductModel($db);

        $this->uploadDirectory =
            dirname(__DIR__, 3) . '/public/' . $this->uploadRelativePath;

        if (!is_dir($this->uploadDirectory)) {
            mkdir($this->uploadDirectory, 0775, true);
        }
    }

    /**
     * Halaman Beranda.
     * Menampilkan maksimal 4 produk dari database.
     */
    public function home(): void
    {
        $categories = $this->products->getCategories();

        $items = $this->products->getCatalog(null, '');
        $items = array_slice($items, 0, 4);

        $flash = get_flash();

        require __DIR__ . '/../views/beranda.php';
    }

    /**
     * Halaman Pencarian.
     * Menampilkan maksimal 8 produk sesuai kategori dan kata kunci.
     */
    public function index(): void
    {
        $categoryId = isset($_GET['category'])
            && ctype_digit((string) $_GET['category'])
            && (int) $_GET['category'] > 0
                ? (int) $_GET['category']
                : null;

        $keyword = trim((string) ($_GET['q'] ?? ''));

        if (mb_strlen($keyword) > 100) {
            $keyword = mb_substr($keyword, 0, 100);
        }

        $categories = $this->products->getCategories();

        $items = $this->products->getCatalog(
            $categoryId,
            $keyword
        );

        $items = array_slice($items, 0, 8);

        $flash = get_flash();

        require __DIR__ . '/../views/catalog.php';
    }

    /**
     * Prompt AI:
     * Menampilkan detail produk berdasarkan ID.
     * Data diambil melalui ProductModel::find().
     */
    public function detail(): void
    {
        $productId = $this->getProductId();

        $product = $this->products->find($productId);

        if (
            !$product
            || ($product['product_status'] ?? '') !== 'available'
        ) {
            http_response_code(404);
            exit('Produk tidak ditemukan atau sudah tidak tersedia.');
        }

        $flash = get_flash();

        require __DIR__ . '/../views/product-detail.php';
    }

    /**
     * Halaman daftar produk milik pengguna.
     */
    public function mine(): void
    {
        $this->requireUser();

        $sellerId = (int) $_SESSION['user']['user_id'];
        $items = $this->products->getSellerProducts($sellerId);

        $activeCount = count(array_filter(
            $items,
            fn($item) => $item['product_status'] === 'available'
        ));

        $soldCount = count(array_filter(
            $items,
            fn($item) => $item['product_status'] === 'sold'
        ));

        $flash = get_flash();

        require __DIR__ . '/../views/my-products.php';
    }

    /**
     * Menampilkan formulir dan menyimpan produk baru.
     */
    public function create(): void
    {
        $this->requireUser();

        $product = $this->emptyProduct();
        $categories = $this->products->getCategories();
        $errors = [];
        $formTitle = 'Tambah Barang Bekas';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $product = $this->collectFormData();

            $errors = $this->validate($product);

            if (!verify_csrf($_POST['_token'] ?? '')) {
                $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman.';
            }

            $files = $this->saveUploadedImages(
                $_FILES['photos'] ?? [],
                $errors
            );

            if (!$files) {
                $errors[] = 'Unggah minimal 1 foto produk.';
            }

            if (!$errors) {
                try {
                    $productId = $this->products->create(
                        $product + [
                            'seller_id' => (int) $_SESSION['user']['user_id']
                        ]
                    );

                    $this->products->addImages($productId, $files);

                    set_flash(
                        'success',
                        'Produk berhasil ditambahkan ke katalog SecondMove.'
                    );

                    $this->redirect('index.php?page=my-products');

                } catch (Throwable $e) {
                    $this->deleteFiles($files);
                    error_log($e->getMessage());

                    $errors[] = 'Produk gagal disimpan. Pastikan migrasi Modul 2 sudah dijalankan.';
                }
            } else {
                $this->deleteFiles($files);
            }
        }

        require __DIR__ . '/../views/product-form.php';
    }

    /**
     * Mengubah produk milik pengguna yang sedang login.
     */
    public function edit(): void
    {
        $this->requireUser();

        $productId = $this->getProductId();
        $sellerId = (int) $_SESSION['user']['user_id'];

        $product = $this->products->find($productId);

        if (!$product || (int) $product['seller_id'] !== $sellerId) {
            http_response_code(404);
            exit('Produk tidak ditemukan atau bukan milik akun Anda.');
        }

        $categories = $this->products->getCategories();
        $errors = [];
        $formTitle = 'Edit Produk';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newData = $this->collectFormData();

            $newData['product_status'] =
                in_array(
                    $_POST['product_status'] ?? '',
                    ['available', 'sold', 'hidden'],
                    true
                )
                ? $_POST['product_status']
                : $product['product_status'];

            $errors = $this->validate($newData);

            if (!verify_csrf($_POST['_token'] ?? '')) {
                $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman.';
            }

            $files = $this->saveUploadedImages(
                $_FILES['photos'] ?? [],
                $errors
            );

            if (!$errors) {
                try {
                    $this->products->update(
                        $productId,
                        $sellerId,
                        $newData
                    );

                    if ($files) {
                        $oldPaths = $this->products->removeImages($productId);
                        $this->products->addImages($productId, $files);
                        $this->deleteFiles($oldPaths);
                    }

                    set_flash('success', 'Perubahan produk berhasil disimpan.');

                    $this->redirect('index.php?page=my-products');

                } catch (Throwable $e) {
                    $this->deleteFiles($files);
                    error_log($e->getMessage());

                    $errors[] = 'Perubahan produk gagal disimpan.';
                }
            } else {
                $this->deleteFiles($files);
            }

            $product = array_merge($product, $newData);
        }

        require __DIR__ . '/../views/product-form.php';
    }

    /**
     * Menghapus produk milik pengguna.
     */
    public function delete(): void
    {
        $this->requireUser();

        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
            || !verify_csrf($_POST['_token'] ?? '')
        ) {
            http_response_code(419);
            exit('Permintaan tidak valid.');
        }

        $productId = $this->getProductId();
        $sellerId = (int) $_SESSION['user']['user_id'];

        if (!$this->products->owns($productId, $sellerId)) {
            http_response_code(404);
            exit('Produk tidak ditemukan.');
        }

        $paths = $this->products->removeImages($productId);
        $this->products->delete($productId, $sellerId);
        $this->deleteFiles($paths);

        set_flash('success', 'Produk berhasil dihapus.');

        $this->redirect('index.php?page=my-products');
    }

    /**
     * Data awal formulir produk.
     */
    private function emptyProduct(): array
    {
        return [
            'product_name' => '',
            'category_id' => '',
            'description' => '',
            'price' => '',
            'item_condition' => 'good',
            'cod_location' => '',
            'size_choice' => '',
            'size_detail' => '',
            'product_status' => 'available',
            'images' => []
        ];
    }

    /**
     * Mengambil data produk dari formulir.
     */
    private function collectFormData(): array
    {
        return [
            'product_name' => trim($_POST['product_name'] ?? ''),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'description' => trim($_POST['description'] ?? ''),
            'price' => trim($_POST['price'] ?? ''),
            'item_condition' => $_POST['item_condition'] ?? '',
            'cod_location' => trim($_POST['cod_location'] ?? ''),

            'size_choice' => in_array(
                $_POST['size_choice'] ?? '',
                ['S', 'M', 'L', 'XL', '2L', '3L'],
                true
            ) ? $_POST['size_choice'] : '',

            'size_detail' => trim(
                (string) ($_POST['size_detail'] ?? '')
            ),

            'product_status' => 'available'
        ];
    }

    /**
     * Validasi data produk di sisi server.
     */
    private function validate(array $data): array
    {
        $errors = [];

        if (
            $data['product_name'] === ''
            || mb_strlen($data['product_name']) > 150
        ) {
            $errors[] = 'Nama produk wajib diisi (maksimal 150 karakter).';
        }

        if ($data['category_id'] < 1) {
            $errors[] = 'Silakan pilih kategori produk.';
        }

        if (!is_numeric($data['price']) || (float) $data['price'] <= 0) {
            $errors[] = 'Harga harus berupa angka lebih dari 0.';
        }

        if (!in_array(
            $data['item_condition'],
            ['new', 'like_new', 'good', 'fair'],
            true
        )) {
            $errors[] = 'Kondisi produk tidak valid.';
        }

        if (
            $data['cod_location'] === ''
            || mb_strlen($data['cod_location']) > 255
        ) {
            $errors[] = 'Lokasi COD wajib diisi (maksimal 255 karakter).';
        }

        if (mb_strlen($data['description']) > 5000) {
            $errors[] = 'Deskripsi maksimal 5.000 karakter.';
        }

        if (!in_array(
            $data['size_choice'],
            ['', 'S', 'M', 'L', 'XL', '2L', '3L'],
            true
        )) {
            $errors[] = 'Pilihan ukuran tidak valid.';
        }

        if (mb_strlen($data['size_detail']) > 150) {
            $errors[] = 'Rincian ukuran maksimal 150 karakter.';
        }

        return $errors;
    }

    /**
     * Upload maksimal 5 foto produk.
     * Format yang diperbolehkan: JPG, PNG, WEBP.
     * Maksimal ukuran setiap foto: 2 MB.
     */
    private function saveUploadedImages(array $input, array &$errors): array
    {
        if (
            empty($input)
            || !isset($input['name'])
            || !is_array($input['name'])
        ) {
            return [];
        }

        $valid = [];
        $total = count($input['name']);

        if ($total > 5) {
            $errors[] = 'Maksimal 5 foto untuk setiap produk.';
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);

        for ($i = 0; $i < min($total, 5); $i++) {
            if (($input['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            if (($input['error'][$i] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                $errors[] = 'Salah satu foto gagal diunggah.';
                continue;
            }

            if (($input['size'][$i] ?? 0) > 2 * 1024 * 1024) {
                $errors[] = 'Ukuran setiap foto maksimal 2 MB.';
                continue;
            }

            $tmp = $input['tmp_name'][$i] ?? '';
            $mime = is_uploaded_file($tmp) ? $finfo->file($tmp) : false;

            if (!$mime || !isset($allowed[$mime])) {
                $errors[] = 'Format foto harus JPG, PNG, atau WEBP.';
                continue;
            }

            $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

            if (!move_uploaded_file(
                $tmp,
                $this->uploadDirectory . '/' . $filename
            )) {
                $errors[] = 'Foto gagal disimpan. Periksa izin folder upload.';
                continue;
            }

            $valid[] = $this->uploadRelativePath . '/' . $filename;
        }

        return $valid;
    }

    /**
     * Menghapus file foto dari penyimpanan.
     */
    private function deleteFiles(array $paths): void
    {
        foreach ($paths as $path) {
            $full = dirname(__DIR__, 3)
                . '/public/'
                . ltrim($path, '/');

            if (is_file($full)) {
                @unlink($full);
            }
        }
    }

    /**
     * Memastikan pengguna sudah login dan memiliki role user.
     */
    private function requireUser(): void
    {
        if (empty($_SESSION['user']['user_id'])) {
            set_flash(
                'error',
                'Silakan login terlebih dahulu untuk mengelola produk.'
            );

            $this->redirect('index.php?page=login');
        }

        if (($_SESSION['user']['role'] ?? '') !== 'user') {
            http_response_code(403);
            exit('Fitur penjual hanya dapat digunakan oleh akun pengguna.');
        }
    }

    /**
     * Mengambil dan memvalidasi ID produk.
     */
    private function getProductId(): int
    {
        $id = $_GET['id'] ?? $_POST['product_id'] ?? '';

        if (!ctype_digit((string) $id) || (int) $id < 1) {
            http_response_code(400);
            exit('ID produk tidak valid.');
        }

        return (int) $id;
    }

    /**
     * Redirect ke halaman lain.
     */
    private function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }
}
