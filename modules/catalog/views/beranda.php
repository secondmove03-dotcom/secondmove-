<?php
/**
 * Prompt AI:
 * Sesuaikan halaman Beranda SecondMove dengan prototype marketplace kampus.
 * Tambahkan foto banner, kategori sesuai prototype kedua,
 * dan pertahankan integrasi produk serta kategori dari CatalogController.
 * Pertahankan maksimal empat produk, tombol Beli Sekarang menuju Pesanan,
 * dan informasi transaksi pada bagian bawah.
 */

$pageTitle = 'Beranda SecondMove';

$currentUser = $_SESSION['user'] ?? [];

$items = isset($items) && is_array($items) ? $items : [];
$categories = isset($categories) && is_array($categories) ? $categories : [];

/*
 * Kategori Beranda mengikuti prototype:
 * Semua, Pakaian, Perabotan, Elektronik, dan Buku & Kuliah.
 * ID kategori tetap berasal dari data CatalogController/database.
 * Aksesoris dan Perlengkapan Kuliah tidak ditampilkan.
 */
$homeCategoryLabels = [
    'pakaian'          => 'Pakaian',
    'perabotan'        => 'Perabotan',
    'furniture'        => 'Perabotan',
    'elektronik'       => 'Elektronik',
    'buku'             => 'Buku & Kuliah',
    'buku & kuliah'    => 'Buku & Kuliah',
    'buku dan kuliah'  => 'Buku & Kuliah',
];

$homeCategories = [];

foreach ($categories as $category) {
    $categoryName = trim((string) ($category['category_name'] ?? ''));
    $categoryKey = strtolower($categoryName);

    if (isset($homeCategoryLabels[$categoryKey])) {
        $categoryId = (int) ($category['category_id'] ?? 0);

        if ($categoryId > 0) {
            $displayLabel = $homeCategoryLabels[$categoryKey];

            if (!isset($homeCategories[$displayLabel])) {
                $homeCategories[$displayLabel] = [
                    'category_id' => $categoryId,
                    'category_name' => $displayLabel,
                ];
            }
        }
    }
}

$categoryOrder = [
    'Pakaian' => 1,
    'Perabotan' => 2,
    'Elektronik' => 3,
    'Buku & Kuliah' => 4,
];

usort(
    $homeCategories,
    static function (array $a, array $b) use ($categoryOrder): int {
        return ($categoryOrder[$a['category_name']] ?? 99)
            <=> ($categoryOrder[$b['category_name']] ?? 99);
    }
);

$displayItems = array_slice($items, 0, 4);

$conditionLabels = [
    'new'      => 'Baru',
    'like_new' => 'Seperti Baru',
    'good'     => 'Baik',
    'fair'     => 'Layak Pakai',
];

$formatPrice = static function ($price): string {
    return 'Rp ' . number_format((float) $price, 0, ',', '.');
};

/**
 * Membuat URL gambar produk dengan validasi path.
 */
if (!function_exists('secondmoveHomeImageUrl')) {
    function secondmoveHomeImageUrl(?string $imagePath): string
    {
        $imagePath = trim((string) $imagePath);

        if ($imagePath === '') {
            return '';
        }

        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            $scheme = strtolower(
                (string) parse_url($imagePath, PHP_URL_SCHEME)
            );

            return in_array($scheme, ['http', 'https'], true)
                ? $imagePath
                : '';
        }

        $imagePath = str_replace(
            '\\',
            '/',
            ltrim($imagePath, '/')
        );

        if (preg_match('~(^|/)\.\.(/|$)~', $imagePath)) {
            return '';
        }

        $root = dirname(__DIR__, 3);
        $public = $root . '/public';

        if (strpos($imagePath, 'public/') === 0) {
            $imagePath = substr($imagePath, 7);
        } elseif (strpos($imagePath, 'uploads/') === 0) {
            $imagePath = 'assets/' . $imagePath;
        }

        $file = $public . '/' . $imagePath;

        return is_file($file) ? url($imagePath) : '';
    }
}

require __DIR__ . '/../../shared/header.php';
?>

<style>
.sm-home, .sm-home * {
    box-sizing: border-box;
}

.sm-home {
    width: 100%;
    min-height: calc(100vh - 70px);
    padding: 30px 0;
    background: #fde9e6;
    color: #302522;
    font-family: Arial, Helvetica, sans-serif;
}

.sm-home-container {
    width: calc(100% - 48px);
    max-width: 1450px;
    margin: 0 auto;
    padding: 36px;
    border-radius: 25px;
    background: #fff;
    box-shadow: 0 5px 18px rgba(80, 35, 25, .05);
}

/* SEARCH */

.sm-home-search {
    display: flex;
    align-items: center;
    gap: 13px;
    width: 100%;
    min-height: 60px;
    padding: 7px 11px 7px 20px;
    margin-bottom: 30px;
    border: 1px solid #eee4e1;
    border-radius: 13px;
    background: #faf7f6;
}

.sm-home-search-icon {
    color: #967c75;
    font-size: 23px;
}

.sm-home-search input {
    flex: 1;
    min-width: 0;
    border: none;
    outline: none;
    background: transparent;
    color: #382d29;
    font-size: 16px;
}

.sm-home-search input::placeholder {
    color: #a28f89;
}

.sm-home-search button {
    min-height: 49px;
    padding: 0 30px;
    border: none;
    border-radius: 11px;
    background: #cf472e;
    color: #fff;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
}

.sm-home-search button:hover {
    background: #ad321f;
}

/* HERO BANNER */

.sm-home-hero {
    position: relative;
    display: grid;
    grid-template-columns: minmax(0, 1.2fr) minmax(260px, .8fr);
    align-items: center;
    gap: 28px;
    min-height: 230px;
    padding: 28px 36px;
    margin-bottom: 20px;
    overflow: hidden;
    border-radius: 20px;
    background: linear-gradient(110deg, #df4b32, #a92f1d);
}

.sm-home-hero-content {
    position: relative;
    z-index: 2;
    min-width: 0;
    color: #fff;
}

.sm-home-hero-label {
    display: inline-block;
    padding: 7px 14px;
    margin-bottom: 14px;
    border-radius: 30px;
    background: rgba(255,255,255,.22);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .3px;
}

.sm-home-hero h1 {
    max-width: 570px;
    margin: 0 0 12px;
    color: #fff;
    font-size: clamp(25px, 2.5vw, 38px);
    font-weight: 800;
    line-height: 1.16;
}

.sm-home-hero p {
    max-width: 570px;
    margin: 0 0 18px;
    color: #fff1ed;
    font-size: 14px;
    line-height: 1.6;
}

.sm-home-hero-button {
    display: inline-flex;
    min-height: 42px;
    align-items: center;
    justify-content: center;
    padding: 0 23px;
    border-radius: 30px;
    background: #fff;
    color: #bd3b26;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s ease;
}

.sm-home-hero-button:hover {
    transform: translateY(-2px);
    background: #fff2ee;
    color: #9e2c1b;
}

/* FOTO BANNER */

.sm-home-hero-art {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-width: 0;
    min-height: 0;
}

.sm-home-hero-art img {
    display: block;
    width: 100%;
    max-width: 390px;
    height: 165px;
    border: 6px solid rgba(255,255,255,.22);
    border-radius: 15px;
    object-fit: cover;
    box-shadow: 0 8px 22px rgba(70,20,10,.16);
}

/* KATEGORI */

.sm-home-categories {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin: 28px 0 38px;
}

.sm-home-category {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 43px;
    padding: 9px 20px;
    border: 1px solid #eadbd7;
    border-radius: 25px;
    background: #fff;
    color: #604c45;
    font-size: 14px;
    text-decoration: none;
    transition: .2s ease;
}

.sm-home-category:hover,
.sm-home-category.active {
    border-color: #cf472e;
    background: #cf472e;
    color: #fff;
}

/* JUDUL PRODUK */

.sm-home-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 23px;
}

.sm-home-heading h2 {
    margin: 0 0 8px;
    color: #302522;
    font-size: 27px;
    font-weight: 800;
}

.sm-home-heading p {
    margin: 0;
    color: #95817b;
    font-size: 14px;
}

.sm-home-heading > a {
    color: #c9432d;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
}

/* PRODUK */

.sm-home-product-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
}

.sm-home-card {
    display: flex;
    min-width: 0;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid #eee5e2;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 4px 13px rgba(50, 30, 20, .05);
    transition: .2s ease;
}

.sm-home-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(50, 30, 20, .1);
}

.sm-home-photo {
    position: relative;
    width: 100%;
    height: 210px;
    overflow: hidden;
    background: #f5efed;
}

.sm-home-photo img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sm-home-no-image {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    color: #9b8179;
    font-size: 13px;
}

.sm-home-condition {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 7px 12px;
    border-radius: 20px;
    background: rgba(255,255,255,.95);
    color: #805044;
    font-size: 11px;
    font-weight: 700;
}

.sm-home-info {
    display: flex;
    flex: 1;
    flex-direction: column;
    padding: 16px;
}

.sm-home-meta {
    margin-bottom: 8px;
    color: #b34b37;
    font-size: 12px;
}

.sm-home-info h3 {
    min-height: 42px;
    margin: 0 0 9px;
    color: #352722;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.4;
}

.sm-home-price {
    margin: 3px 0 10px;
    color: #cf432c;
    font-size: 20px;
    font-weight: 800;
}

.sm-home-seller {
    margin: 0 0 15px;
    color: #928079;
    font-size: 12px;
}

.sm-home-buy {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-height: 45px;
    margin-top: auto;
    padding: 9px 12px;
    border: none;
    border-radius: 10px;
    background: #cf472e;
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.sm-home-buy:hover {
    background: #ad321f;
    color: #fff;
}

.sm-home-buy-disabled {
    background: #b8aaa6;
    cursor: not-allowed;
}

/* PRODUK KOSONG */

.sm-home-empty {
    padding: 45px 20px;
    border: 1px dashed #e4c9c1;
    border-radius: 15px;
    background: #fffafa;
    color: #806d68;
    text-align: center;
}

.sm-home-empty h3 {
    margin: 0 0 8px;
    font-size: 19px;
}

.sm-home-empty p {
    margin: 0;
    font-size: 14px;
}

/* FOOTER INFORMASI TRANSAKSI */

.sm-home-transaction-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    width: 100%;
    min-height: 60px;
    padding: 18px 0 8px;
    margin-top: 35px;
    border-top: 1px solid #f0dfdb;
    color: #806d68;
    font-size: 11px;
}

.sm-home-footer-left,
.sm-home-footer-right {
    display: flex;
    align-items: center;
    gap: 8px;
}

.sm-home-shield {
    color: #c9432d;
    font-size: 17px;
    font-weight: bold;
}

.sm-home-status-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #1594ad;
}

/* RESPONSIVE */

@media (max-width: 1000px) {
    .sm-home-product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .sm-home-hero {
        min-height: 220px;
        padding: 25px;
        gap: 20px;
    }

    .sm-home-hero h1 {
        font-size: clamp(24px, 3vw, 32px);
    }

    .sm-home-hero-art img {
        height: 150px;
    }
}

@media (max-width: 700px) {
    .sm-home {
        padding: 14px 0;
    }

    .sm-home-container {
        width: calc(100% - 24px);
        padding: 16px;
        border-radius: 15px;
    }

    .sm-home-search {
        min-height: 45px;
        padding: 5px 7px 5px 12px;
    }

    .sm-home-search input {
        font-size: 12px;
    }

    .sm-home-search button {
        min-height: 36px;
        padding: 0 15px;
        font-size: 12px;
    }

    .sm-home-hero {
        grid-template-columns: 1fr;
        gap: 16px;
        min-height: 0;
        padding: 22px;
        border-radius: 16px;
    }

    .sm-home-hero h1 {
        max-width: 100%;
        font-size: 27px;
    }

    .sm-home-hero p {
        font-size: 13px;
    }

    .sm-home-hero-art img {
        max-width: 100%;
        height: 170px;
    }

    .sm-home-heading h2 {
        font-size: 21px;
    }

    .sm-home-transaction-footer {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
        padding-top: 15px;
    }
}

@media (max-width: 480px) {
    .sm-home-product-grid {
        gap: 10px;
    }

    .sm-home-photo {
        height: 130px;
    }

    .sm-home-info {
        padding: 10px;
    }

    .sm-home-info h3 {
        font-size: 13px;
    }

    .sm-home-price {
        font-size: 16px;
    }

    .sm-home-heading h2 {
        font-size: 19px;
    }

    .sm-home-heading p,
    .sm-home-heading > a {
        font-size: 11px;
    }

    .sm-home-category {
        min-height: 34px;
        padding: 7px 13px;
        font-size: 11px;
    }

    .sm-home-hero {
        padding: 20px;
    }

    .sm-home-hero h1 {
        font-size: 27px;
    }
}
</style>

<main class="sm-home">

    <div class="sm-home-container">

        <!-- SEARCH BAR -->
        <form
            class="sm-home-search"
            method="GET"
            action="<?= e(url('index.php')) ?>"
        >
            <input type="hidden" name="page" value="catalog">

            <span class="sm-home-search-icon" aria-hidden="true">⌕</span>

            <input
                type="search"
                name="q"
                maxlength="100"
                placeholder="Cari pakaian, perabotan, elektronik pre-loved..."
                aria-label="Cari produk"
            >

            <button type="submit">Cari</button>
        </form>

        <!-- HERO BANNER -->
        <section class="sm-home-hero">

            <div class="sm-home-hero-content">

                <span class="sm-home-hero-label">
                    ✂ TIPS BERES-BERES
                </span>

                <h1>
                    Biar Kamar Nggak Sesak,
                    Jual Barangmu di SecondMove!
                </h1>

                <p>
                    Ubah barang jarang pakai jadi uang tambahan dengan mudah.
                    Transaksi aman khusus sesama mahasiswa &amp; warga sekitar.
                </p>

                <a
                    class="sm-home-hero-button"
                    href="<?= e(url('index.php?page=catalog')) ?>"
                >
                    Mulai Jual →
                </a>

            </div>

            <!-- FOTO BANNER -->
            <div class="sm-home-hero-art">
                <img
                    src="<?= e(url('assets/images/banner-secondmove.png')) ?>"
                    alt="Kamar mahasiswa dengan laptop dan barang preloved"
                    loading="eager"
                >
            </div>

        </section>

        <!-- KATEGORI -->
        <nav class="sm-home-categories" aria-label="Kategori produk">

            <a
                class="sm-home-category active"
                href="<?= e(url('index.php?page=catalog')) ?>"
            >
                Semua
            </a>

            <?php foreach ($homeCategories as $category): ?>

                <a
                    class="sm-home-category"
                    href="<?= e(url(
                        'index.php?page=catalog&category=' .
                        (int) $category['category_id']
                    )) ?>"
                >
                    <?= e($category['category_name']) ?>
                </a>

            <?php endforeach; ?>

        </nav>

        <!-- PILIHAN PRODUK -->
        <section aria-labelledby="sm-home-products-title">

            <div class="sm-home-heading">

                <div>
                    <h2 id="sm-home-products-title">
                        Pilihan di Sekitarmu
                    </h2>

                    <p>
                        Temukan barang menarik dari sesama pengguna SecondMove.
                    </p>
                </div>

                <a href="<?= e(url('index.php?page=catalog')) ?>">
                    Lihat Semua →
                </a>

            </div>

            <?php if (empty($displayItems)): ?>

                <div class="sm-home-empty">
                    <h3>Belum ada produk tersedia</h3>

                    <p>
                        Produk yang ditambahkan pengguna akan muncul di sini.
                    </p>
                </div>

            <?php else: ?>

                <div class="sm-home-product-grid">

                    <?php foreach ($displayItems as $item): ?>

                        <?php
                        $imageUrl = secondmoveHomeImageUrl(
                            $item['main_image'] ?? ''
                        );

                        $productName = $item['product_name'] ?? 'Produk';

                        $productId = (int) (
                            $item['product_id'] ?? 0
                        );

                        $sellerId = (int) (
                            $item['seller_id'] ?? 0
                        );

                        $currentUserId = (int) (
                            $currentUser['user_id'] ?? 0
                        );

                        $isOwnProduct = $currentUserId > 0
                            && $currentUserId === $sellerId;

                        $isAvailable = (
                            $item['product_status'] ?? ''
                        ) === 'available';

                        $condition = $conditionLabels[
                            $item['item_condition'] ?? 'good'
                        ] ?? 'Baik';
                        ?>

                        <article class="sm-home-card">

                            <div class="sm-home-photo">

                                <?php if ($imageUrl !== ''): ?>

                                    <img
                                        src="<?= e($imageUrl) ?>"
                                        alt="<?= e($productName) ?>"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <div class="sm-home-no-image">
                                        Foto tidak tersedia
                                    </div>

                                <?php endif; ?>

                                <span class="sm-home-condition">
                                    <?= e($condition) ?>
                                </span>

                            </div>

                            <div class="sm-home-info">

                                <div class="sm-home-meta">
                                    <?= e(
                                        $item['category_name'] ?? 'Lainnya'
                                    ) ?>
                                </div>

                                <h3>
                                    <?= e($productName) ?>
                                </h3>

                                <div class="sm-home-price">
                                    <?= e($formatPrice(
                                        $item['price'] ?? 0
                                    )) ?>
                                </div>

                                <p class="sm-home-seller">
                                    Penjual:
                                    <?= e(
                                        $item['seller_name'] ??
                                        'Pengguna SecondMove'
                                    ) ?>
                                </p>

                                <?php if ($isOwnProduct): ?>

                                    <span class="sm-home-buy sm-home-buy-disabled">
                                        Produk Milikmu
                                    </span>

                                <?php elseif (!$isAvailable || $productId <= 0): ?>

                                    <span class="sm-home-buy sm-home-buy-disabled">
                                        Tidak Tersedia
                                    </span>

                                <?php else: ?>

                                    <a
                                        class="sm-home-buy"
                                        href="<?= e(url('index.php?page=orders')) ?>"
                                    >
                                        Pesan Sekarang
                                    </a>

                                <?php endif; ?>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

        <!-- INFORMASI TRANSAKSI BAGIAN BAWAH -->
        <div class="sm-home-transaction-footer">

            <div class="sm-home-footer-left">
                <span class="sm-home-shield">♧</span>

                <span>
                    Transaksi Terproteksi &amp; COD Aman Kampus
                </span>
            </div>

            <div class="sm-home-footer-right">
                <span class="sm-home-status-dot"></span>

                <span>
                    100% Bebas Biaya Admin Penjual
                </span>
            </div>

        </div>

    </div>

</main>

<?php require __DIR__ . '/../../shared/footer.php'; ?>