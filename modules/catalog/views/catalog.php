
<?php
/**
 * Prompt AI:
 * Sesuaikan halaman Pencarian SecondMove dengan referensi gambar keempat.
 * Tambahkan riwayat pencarian, toolbar filter, sorting, filter kategori,
 * area kampus, toggle grid/list, tombol favorit, harga, lokasi produk,
 * dan tombol Pesan Sekarang. Pertahankan data database, route, dan
 * seluruh fungsi produk yang sudah berjalan.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pageTitle = 'Pencarian Produk SecondMove';

$items = isset($items) && is_array($items) ? $items : [];
$categories = isset($categories) && is_array($categories) ? $categories : [];

$keyword = trim((string) ($_GET['q'] ?? ''));
$selectedCategory = max(0, (int) ($_GET['category'] ?? 0));
$currentUser = $_SESSION['user'] ?? null;

$formatRupiah = static function ($value): string {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
};

$conditionLabel = static function ($condition): string {
    $labels = [
        'new'      => 'Baru',
        'like_new' => 'Seperti Baru',
        'good'     => 'Normal',
        'fair'     => 'Jarang Pakai',
    ];

    return $labels[$condition] ?? 'Normal';
};

/**
 * Mengubah path gambar database menjadi URL publik.
 */
$productImageUrl = static function (array $product): string {
    $path = trim((string) (
        $product['main_image']
        ?? $product['image_path']
        ?? $product['primary_image']
        ?? ''
    ));

    if ($path === '') {
        return '';
    }

    if (filter_var($path, FILTER_VALIDATE_URL)) {
        $scheme = strtolower((string) parse_url($path, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true) ? $path : '';
    }

    $path = ltrim(str_replace('\\', '/', $path), '/');

    if (str_contains($path, '..')) {
        return '';
    }

    if (strpos($path, 'public/') === 0) {
        $path = substr($path, 7);
    }

    if (strpos($path, 'uploads/') === 0) {
        $path = 'assets/' . $path;
    }

    $publicDirectory = dirname(__DIR__, 3) . '/public/';
    $filePath = $publicDirectory . str_replace('/', DIRECTORY_SEPARATOR, $path);

    return is_file($filePath) ? url($path) : '';
};

require __DIR__ . '/../../shared/header.php';
?>

<style>
/* =====================================================
   SECONDMOVE - HALAMAN PENCARIAN
===================================================== */

.catalog-page,
.catalog-page * {
    box-sizing: border-box;
}

.catalog-page {
    min-height: calc(100vh - 60px);
    padding: 16px 0 28px;
    background: #fde9e6;
    color: #302522;
    font-family: Arial, Helvetica, sans-serif;
}

.catalog-container {
    width: calc(100% - 44px);
    max-width: 1450px;
    margin: 0 auto;
    padding: 24px;
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 5px 18px rgba(80, 35, 25, .06);
}

/* SEARCH */

.catalog-search-form {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    margin: 0 0 24px;
}

.catalog-search-box {
    display: flex;
    flex: 1;
    min-width: 0;
    height: 48px;
    align-items: center;
    gap: 11px;
    padding: 0 15px;
    border: 1px solid #eee5e2;
    border-radius: 13px;
    background: #f8f5f4;
}

.catalog-search-icon {
    flex: 0 0 auto;
    color: #715c56;
    font-size: 19px;
}

.catalog-search-box input {
    width: 100%;
    min-width: 0;
    border: 0;
    outline: none;
    background: transparent;
    color: #302522;
    font-size: 14px;
}

.catalog-search-box input::placeholder {
    color: #9a8984;
}

.catalog-search-clear {
    display: inline-flex;
    width: 23px;
    height: 23px;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #eee2df;
    color: #8b7771;
    font-size: 17px;
    line-height: 1;
    text-decoration: none;
}

.catalog-search-submit {
    height: 48px;
    min-width: 105px;
    padding: 0 22px;
    border: 0;
    border-radius: 12px;
    background: #cf472e;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
}

.catalog-search-submit:hover {
    background: #b83b26;
}

.catalog-search-reset {
    padding: 10px 12px;
    color: #76645e;
    font-size: 13px;
    text-decoration: none;
    white-space: nowrap;
}

/* RIWAYAT PENCARIAN */

.catalog-recent {
    margin: 0 0 19px;
}

.catalog-recent-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 9px;
}

.catalog-recent-heading h2 {
    margin: 0;
    color: #39302d;
    font-size: 14px;
    font-weight: 700;
}

.catalog-recent-clear {
    padding: 4px 0;
    border: 0;
    background: transparent;
    color: #c9432d;
    font-size: 11px;
    cursor: pointer;
}

.catalog-recent-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.catalog-recent-empty {
    color: #9a8984;
    font-size: 12px;
}

.catalog-recent-chip {
    display: inline-flex;
    min-height: 29px;
    align-items: center;
    gap: 7px;
    padding: 3px 9px 3px 12px;
    border-radius: 20px;
    background: #f5e4e1;
    color: #715a54;
    font-size: 11px;
}

.catalog-recent-chip button {
    padding: 0;
    border: 0;
    background: transparent;
    color: inherit;
    font: inherit;
    cursor: pointer;
}

.catalog-recent-chip .catalog-recent-remove {
    color: #8d7770;
    font-size: 15px;
    line-height: 1;
}

/* TOOLBAR FILTER */

.catalog-toolbar {
    display: flex;
    align-items: center;
    gap: 9px;
    min-height: 58px;
    padding: 9px 11px;
    margin: 18px 0 17px;
    border-radius: 13px;
    background: #faf7f6;
}

.catalog-filter-button {
    display: inline-flex;
    min-height: 34px;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 14px;
    border: 0;
    border-radius: 9px;
    background: #cf472e;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.catalog-toolbar-select {
    max-width: 190px;
    min-height: 34px;
    padding: 0 28px 0 11px;
    border: 1px solid #eee7e4;
    border-radius: 9px;
    outline: none;
    background: #fff;
    color: #51413c;
    font-size: 11px;
    cursor: pointer;
}

.catalog-toolbar-spacer {
    flex: 1;
}

.catalog-view-toggle {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    padding: 3px;
    border-radius: 9px;
    background: #fff;
}

.catalog-view-toggle button {
    display: inline-flex;
    width: 29px;
    height: 28px;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 7px;
    background: transparent;
    color: #8d7b75;
    font-size: 15px;
    cursor: pointer;
}

.catalog-view-toggle button.active {
    background: #cf472e;
    color: #fff;
}

/* FILTER HARGA */

.catalog-filter-panel {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 12px;
    padding: 14px;
    margin: -7px 0 17px;
    border: 1px solid #f0e4e1;
    border-radius: 12px;
    background: #fffafa;
}

.catalog-filter-panel[hidden] {
    display: none !important;
}

.catalog-filter-field {
    display: flex;
    min-width: 150px;
    flex-direction: column;
    gap: 6px;
    color: #78645e;
    font-size: 11px;
}

.catalog-filter-field input {
    width: 170px;
    height: 35px;
    padding: 0 10px;
    border: 1px solid #eadbd7;
    border-radius: 8px;
    outline: none;
    background: #fff;
    color: #302522;
}

.catalog-filter-apply,
.catalog-filter-reset {
    min-height: 35px;
    padding: 0 13px;
    border: 0;
    border-radius: 8px;
    background: #cf472e;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.catalog-filter-reset {
    border: 1px solid #eadbd7;
    background: #fff;
    color: #806d68;
}

.catalog-filter-error {
    width: 100%;
    margin: 0;
    color: #bd3828;
    font-size: 11px;
}

/* JUMLAH HASIL */

.catalog-result-caption {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin: 0 0 16px;
    color: #907d77;
    font-size: 11px;
}

.catalog-result-caption strong {
    color: #51413c;
}

.catalog-query-label {
    color: #a1847b;
}

/* GRID PRODUK */

.catalog-product-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    align-items: stretch;
    gap: 16px;
}

.catalog-product-card {
    position: relative;
    display: flex;
    min-width: 0;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid #f0e6e3;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 5px 16px rgba(50, 30, 20, .045);
    transition: transform .2s ease, box-shadow .2s ease;
}

.catalog-product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 22px rgba(50, 30, 20, .09);
}

.catalog-product-card[hidden] {
    display: none !important;
}

/* FOTO PRODUK */

.catalog-product-photo {
    position: relative;
    width: 100%;
    height: 176px;
    overflow: hidden;
    background: #f3eeec;
}

.catalog-product-photo > a {
    display: block;
    width: 100%;
    height: 100%;
}

.catalog-product-photo img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.catalog-photo-empty {
    display: flex;
    width: 100%;
    height: 100%;
    align-items: center;
    justify-content: center;
    background: #f3eeec;
    color: #a18c86;
    font-size: 13px;
}

.catalog-condition {
    position: absolute;
    top: 10px;
    left: 10px;
    max-width: calc(100% - 20px);
    padding: 6px 11px;
    border-radius: 20px;
    background: rgba(255,255,255,.96);
    color: #51413c;
    font-size: 10px;
    font-weight: 700;
    box-shadow: 0 2px 7px rgba(0,0,0,.08);
    pointer-events: none;
}

.catalog-favorite {
    position: absolute;
    top: 9px;
    right: 9px;
    display: inline-flex;
    width: 29px;
    height: 29px;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 50%;
    background: rgba(255,255,255,.95);
    color: #6c5751;
    font-size: 18px;
    line-height: 1;
    box-shadow: 0 2px 7px rgba(0,0,0,.08);
    cursor: pointer;
}

.catalog-favorite[aria-pressed="true"] {
    color: #cf472e;
}

/* INFORMASI PRODUK */

.catalog-product-info {
    display: flex;
    flex: 1;
    flex-direction: column;
    padding: 11px 12px 12px;
}

.catalog-product-name {
    display: -webkit-box;
    min-height: 37px;
    margin: 0 0 6px;
    overflow: hidden;
    color: #302522;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.4;
    text-decoration: none;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.catalog-product-name:hover {
    color: #c9432d;
}

.catalog-product-category {
    display: block;
    min-height: 16px;
    margin-bottom: 6px;
    color: #a1847b;
    font-size: 10px;
}

.catalog-product-price {
    margin-bottom: 5px;
    color: #cf432c;
    font-size: 16px;
    font-weight: 800;
}

.catalog-product-location {
    min-height: 29px;
    margin: 0 0 10px;
    color: #9a817b;
    font-size: 10px;
    line-height: 1.45;
}

/* TOMBOL PESAN */

.catalog-buy-button {
    display: flex;
    width: 100%;
    min-height: 37px;
    align-items: center;
    justify-content: center;
    margin-top: auto;
    padding: 7px 9px;
    border: 0;
    border-radius: 9px;
    background: #cf472e;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: background .2s, transform .2s;
}

.catalog-buy-button:hover {
    transform: translateY(-1px);
    background: #b83b26;
    color: #fff;
}

.catalog-buy-button:disabled {
    background: #b8aaa6;
    cursor: not-allowed;
    transform: none;
}

/* TAMPILAN LIST */

.catalog-product-grid.is-list {
    grid-template-columns: 1fr;
    gap: 11px;
}

.catalog-product-grid.is-list .catalog-product-card {
    display: grid;
    grid-template-columns: 190px minmax(0, 1fr);
    min-height: 150px;
}

.catalog-product-grid.is-list .catalog-product-photo {
    height: 100%;
    min-height: 150px;
}

.catalog-product-grid.is-list .catalog-product-info {
    padding: 13px 16px;
}

.catalog-product-grid.is-list .catalog-product-name {
    min-height: 0;
    font-size: 15px;
}

.catalog-product-grid.is-list .catalog-product-location {
    min-height: 0;
}

.catalog-product-grid.is-list .catalog-buy-button {
    max-width: 220px;
}

/* ALERT DAN PRODUK KOSONG */

.catalog-alert {
    padding: 12px 15px;
    margin-bottom: 16px;
    border-radius: 10px;
    background: #fff1ed;
    color: #a53c29;
    font-size: 13px;
}

.catalog-empty {
    padding: 48px 20px;
    border: 1px dashed #e5c9c2;
    border-radius: 15px;
    background: #fffafa;
    text-align: center;
}

.catalog-empty h3 {
    margin: 0 0 9px;
    color: #493832;
    font-size: 18px;
}

.catalog-empty p {
    margin: 0 0 17px;
    color: #95817b;
    font-size: 13px;
}

.catalog-empty a,
.catalog-empty-reset {
    display: inline-flex;
    padding: 10px 17px;
    border: 0;
    border-radius: 9px;
    background: #cf472e;
    color: #fff;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

/* FOOTER */

.catalog-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding-top: 16px;
    margin-top: 25px;
    border-top: 1px solid #f0e9e7;
    color: #907d77;
    font-size: 10px;
}

.catalog-bottom strong {
    color: #1596a5;
}

/* RESPONSIVE */

@media (max-width: 1050px) {
    .catalog-product-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 760px) {
    .catalog-page {
        padding: 12px 0 20px;
    }

    .catalog-container {
        width: calc(100% - 22px);
        padding: 15px;
        border-radius: 15px;
    }

    .catalog-product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 11px;
    }

    .catalog-product-photo {
        height: 145px;
    }

    .catalog-toolbar {
        flex-wrap: wrap;
    }

    .catalog-toolbar-spacer {
        display: none;
    }

    .catalog-view-toggle {
        margin-left: auto;
    }

    .catalog-toolbar-select {
        flex: 1;
        min-width: 125px;
    }

    .catalog-result-caption {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .catalog-search-form {
        flex-wrap: wrap;
    }

    .catalog-search-box {
        flex-basis: 100%;
    }

    .catalog-search-submit {
        flex: 1;
    }

    .catalog-product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .catalog-product-photo {
        height: 125px;
    }

    .catalog-product-info {
        padding: 9px;
    }

    .catalog-product-name {
        font-size: 12px;
    }

    .catalog-product-price {
        font-size: 14px;
    }

    .catalog-product-location,
    .catalog-product-category {
        font-size: 9px;
    }

    .catalog-buy-button {
        min-height: 34px;
        font-size: 10px;
    }

    .catalog-product-grid.is-list .catalog-product-card {
        grid-template-columns: 115px minmax(0, 1fr);
    }

    .catalog-product-grid.is-list .catalog-product-photo {
        min-height: 145px;
    }

    .catalog-bottom {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

<main class="catalog-page">
    <div class="catalog-container">

        <!-- PESAN FLASH -->
        <?php if (!empty($flash)): ?>
            <div class="catalog-alert">
                <?= e(is_array($flash) ? ($flash['message'] ?? '') : $flash) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="catalog-alert">
                <?= e($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="catalog-alert">
                <?= e($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- FORM PENCARIAN -->
        <form
            class="catalog-search-form"
            method="GET"
            action="<?= e(url('index.php')) ?>"
            id="catalogSearchForm"
        >
            <input type="hidden" name="page" value="catalog">

            <?php if ($selectedCategory > 0): ?>
                <input type="hidden" name="category" value="<?= $selectedCategory ?>">
            <?php endif; ?>

            <div class="catalog-search-box">
                <span class="catalog-search-icon" aria-hidden="true">⌕</span>

                <input
                    type="search"
                    id="catalogSearchInput"
                    name="q"
                    maxlength="100"
                    value="<?= e($keyword) ?>"
                    placeholder="Cari barang yang kamu inginkan..."
                    aria-label="Cari produk"
                    autocomplete="off"
                >

                <?php if ($keyword !== ''): ?>
                    <a
                        class="catalog-search-clear"
                        href="<?= e(url('index.php?page=catalog')) ?>"
                        aria-label="Hapus pencarian"
                    >×</a>
                <?php endif; ?>
            </div>

            <button class="catalog-search-submit" type="submit">
                ⌕ Cari
            </button>

            <a
                class="catalog-search-reset"
                href="<?= e(url('index.php?page=catalog')) ?>"
            >Batal</a>
        </form>

        <!-- PENCARIAN TERAKHIR -->
        <section class="catalog-recent" aria-labelledby="catalogRecentTitle">

            <div class="catalog-recent-heading">
                <h2 id="catalogRecentTitle">
                    ◴ &nbsp;Pencarian Terakhir
                </h2>

                <button
                    type="button"
                    class="catalog-recent-clear"
                    id="catalogClearRecent"
                >
                    Hapus Semua
                </button>
            </div>

            <div
                class="catalog-recent-chips"
                id="catalogRecentChips"
                aria-live="polite"
            >
                <span class="catalog-recent-empty">
                    Riwayat pencarian akan muncul di sini.
                </span>
            </div>

        </section>

        <!-- TOOLBAR FILTER -->
        <div class="catalog-toolbar">

            <button
                type="button"
                class="catalog-filter-button"
                id="catalogToggleFilter"
                aria-expanded="false"
                aria-controls="catalogFilterPanel"
            >
                ☷ &nbsp;Filter
            </button>

            <select
                class="catalog-toolbar-select"
                id="catalogSort"
                aria-label="Urutkan produk"
            >
                <option value="newest">Urutkan: Terbaru</option>
                <option value="cheapest">Urutkan: Termurah</option>
                <option value="expensive">Urutkan: Termahal</option>
            </select>

            <form
                method="GET"
                action="<?= e(url('index.php')) ?>"
                id="catalogCategoryForm"
            >
                <input type="hidden" name="page" value="catalog">

                <?php if ($keyword !== ''): ?>
                    <input
                        type="hidden"
                        name="q"
                        value="<?= e($keyword) ?>"
                    >
                <?php endif; ?>

                <select
                    class="catalog-toolbar-select"
                    name="category"
                    aria-label="Filter kategori"
                    onchange="this.form.submit()"
                >
                    <option value="0">Semua Kategori</option>

                    <?php foreach ($categories as $category): ?>
                        <?php
                        $categoryId = (int) ($category['category_id'] ?? 0);
                        $categoryName = (string) ($category['category_name'] ?? '');
                        ?>

                        <option
                            value="<?= $categoryId ?>"
                            <?= $selectedCategory === $categoryId ? 'selected' : '' ?>
                        >
                            <?= e($categoryName) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </form>

            <select
                class="catalog-toolbar-select"
                id="catalogArea"
                aria-label="Filter area kampus"
            >
                <option value="all">⌖ Area: Semua Lokasi</option>
                <option value="campus">⌖ Area Kampus</option>
            </select>

            <span class="catalog-toolbar-spacer"></span>

            <div
                class="catalog-view-toggle"
                role="group"
                aria-label="Tampilan produk"
            >
                <button
                    type="button"
                    class="active"
                    id="catalogGridView"
                    aria-label="Tampilan grid"
                    aria-pressed="true"
                >▦</button>

                <button
                    type="button"
                    id="catalogListView"
                    aria-label="Tampilan daftar"
                    aria-pressed="false"
                >☷</button>
            </div>

        </div>

        <!-- FILTER HARGA -->
        <div
            class="catalog-filter-panel"
            id="catalogFilterPanel"
            hidden
        >

            <label class="catalog-filter-field">
                Harga minimum
                <input
                    type="number"
                    min="0"
                    step="1000"
                    id="catalogMinPrice"
                    placeholder="Rp 0"
                >
            </label>

            <label class="catalog-filter-field">
                Harga maksimum
                <input
                    type="number"
                    min="0"
                    step="1000"
                    id="catalogMaxPrice"
                    placeholder="Tanpa batas"
                >
            </label>

            <button
                type="button"
                class="catalog-filter-apply"
                id="catalogApplyPrice"
            >
                Terapkan Filter
            </button>

            <button
                type="button"
                class="catalog-filter-reset"
                id="catalogResetPrice"
            >
                Reset
            </button>

            <p
                class="catalog-filter-error"
                id="catalogFilterError"
                role="alert"
            ></p>

        </div>

        <!-- JUMLAH HASIL -->
        <div class="catalog-result-caption">

            <span>
                Menampilkan
                <strong id="catalogVisibleCount">
                    <?= count($items) ?>
                </strong>
                produk untuk kos &amp; pre-loved terverifikasi
            </span>

            <?php if ($keyword !== ''): ?>
                <span class="catalog-query-label">
                    Kata kunci: “<?= e($keyword) ?>”
                </span>
            <?php endif; ?>

        </div>

        <!-- DAFTAR PRODUK -->
        <?php if (empty($items)): ?>

            <div class="catalog-empty">

                <h3>Produk tidak ditemukan</h3>

                <p>
                    <?php if ($keyword !== ''): ?>
                        Tidak ada produk yang cocok dengan pencarian
                        "<?= e($keyword) ?>".
                    <?php else: ?>
                        Belum ada produk tersedia pada kategori ini.
                    <?php endif; ?>
                </p>

                <a href="<?= e(url('index.php?page=catalog')) ?>">
                    Lihat Semua Produk
                </a>

            </div>

        <?php else: ?>

            <section
                class="catalog-product-grid"
                id="catalogProductGrid"
            >

                <?php foreach ($items as $product): ?>

                    <?php
                    $productId = (int) ($product['product_id'] ?? 0);

                    $productName = (string) (
                        $product['product_name'] ?? 'Produk SecondMove'
                    );

                    $categoryName = (string) (
                        $product['category_name'] ?? 'Lainnya'
                    );

                    $sellerName = (string) (
                        $product['seller_name']
                        ?? $product['full_name']
                        ?? 'Pengguna SecondMove'
                    );

                    $price = (float) ($product['price'] ?? 0);

                    $condition = $conditionLabel(
                        $product['item_condition'] ?? 'good'
                    );

                    $imageUrl = $productImageUrl($product);

                    $location = trim(
                        (string) ($product['cod_location'] ?? '')
                    );

                    $createdAt = (string) (
                        $product['created_at'] ?? ''
                    );

                    $sellerId = (int) ($product['seller_id'] ?? 0);

                    $currentUserId = (int) (
                        $currentUser['user_id'] ?? 0
                    );

                    $isOwnProduct = $currentUserId > 0
                        && $currentUserId === $sellerId;

                    $isAvailable = (
                        $product['product_status'] ?? 'available'
                    ) === 'available';

                    $detailUrl = url(
                        'index.php?page=product-detail&id=' . $productId
                    );
                    ?>

                    <article
                        class="catalog-product-card"
                        data-price="<?= e((string) $price) ?>"
                        data-location="<?= e($location) ?>"
                        data-created="<?= e($createdAt) ?>"
                        data-category="<?= e($categoryName) ?>"
                    >

                        <!-- FOTO PRODUK -->
                        <div class="catalog-product-photo">

                            <a
                                href="<?= e($detailUrl) ?>"
                                aria-label="Lihat <?= e($productName) ?>"
                            >

                                <?php if ($imageUrl !== ''): ?>

                                    <img
                                        src="<?= e($imageUrl) ?>"
                                        alt="<?= e($productName) ?>"
                                        loading="lazy"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >

                                    <span
                                        class="catalog-photo-empty"
                                        style="display:none;"
                                    >
                                        Foto tidak tersedia
                                    </span>

                                <?php else: ?>

                                    <span class="catalog-photo-empty">
                                        Foto tidak tersedia
                                    </span>

                                <?php endif; ?>

                            </a>

                            <span class="catalog-condition">
                                <?= e($condition) ?>
                            </span>

                            <button
                                type="button"
                                class="catalog-favorite"
                                aria-label="Tambahkan <?= e($productName) ?> ke favorit"
                                aria-pressed="false"
                            >
                                ♡
                            </button>

                        </div>

                        <!-- INFORMASI PRODUK -->
                        <div class="catalog-product-info">

                            <a
                                class="catalog-product-name"
                                href="<?= e($detailUrl) ?>"
                                title="<?= e($productName) ?>"
                            >
                                <?= e($productName) ?>
                            </a>

                            <span class="catalog-product-category">
                                <?= e($categoryName) ?>
                            </span>

                            <div class="catalog-product-price">
                                <?= e($formatRupiah($price)) ?>
                            </div>

                            <p class="catalog-product-location">
                                ⌖
                                <?= e(
                                    $location !== ''
                                        ? $location
                                        : 'Lokasi COD disepakati'
                                ) ?>
                            </p>

                            <?php if ($isOwnProduct): ?>

                                <button
                                    type="button"
                                    class="catalog-buy-button"
                                    disabled
                                >
                                    Produk Milikmu
                                </button>

                            <?php elseif (!$isAvailable || $productId <= 0): ?>

                                <button
                                    type="button"
                                    class="catalog-buy-button"
                                    disabled
                                >
                                    Tidak Tersedia
                                </button>

                            <?php else: ?>

                                <a
                                    class="catalog-buy-button"
                                    href="<?= e(url('index.php?page=orders')) ?>"
                                    aria-label="Pesan <?= e($productName) ?>"
                                >
                                    ♧ &nbsp;Pesan Sekarang
                                </a>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </section>

            <div
                class="catalog-empty"
                id="catalogClientEmpty"
                hidden
            >
                <h3>Tidak ada produk yang sesuai filter</h3>

                <p>
                    Ubah rentang harga atau area pencarian
                    untuk melihat produk lainnya.
                </p>

                <button
                    type="button"
                    class="catalog-empty-reset"
                    id="catalogClearClientFilters"
                >
                    Reset Filter
                </button>
            </div>

        <?php endif; ?>

        <!-- FOOTER INFORMASI -->
        <div class="catalog-bottom">

            <span>
                ♧ Transaksi Terproteksi &amp; COD Aman Kampus
            </span>

            <span>
                <strong>●</strong>
                100% Bebas Biaya Admin Penjual
            </span>

        </div>

    </div>
</main>

<script>
/**
 * Prompt AI:
 * Tambahkan riwayat pencarian, filter harga dan area,
 * sorting, tombol favorit, serta tampilan grid/list.
 */

document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('catalogSearchInput');
    const searchForm = document.getElementById('catalogSearchForm');

    const recentContainer = document.getElementById('catalogRecentChips');
    const clearRecentButton = document.getElementById('catalogClearRecent');

    const productGrid = document.getElementById('catalogProductGrid');

    const sortSelect = document.getElementById('catalogSort');
    const areaSelect = document.getElementById('catalogArea');

    const filterToggle = document.getElementById('catalogToggleFilter');
    const filterPanel = document.getElementById('catalogFilterPanel');

    const minPriceInput = document.getElementById('catalogMinPrice');
    const maxPriceInput = document.getElementById('catalogMaxPrice');

    const filterError = document.getElementById('catalogFilterError');
    const visibleCount = document.getElementById('catalogVisibleCount');
    const clientEmpty = document.getElementById('catalogClientEmpty');

    const RECENT_KEY = 'secondmove_recent_searches_v1';

    /* RIWAYAT PENCARIAN */

    function getRecentSearches() {
        try {
            const stored = JSON.parse(
                localStorage.getItem(RECENT_KEY) || '[]'
            );

            return Array.isArray(stored)
                ? stored
                    .filter(value => typeof value === 'string')
                    .slice(0, 6)
                : [];

        } catch (error) {
            return [];
        }
    }

    function saveRecentSearches(values) {
        try {
            localStorage.setItem(
                RECENT_KEY,
                JSON.stringify(values.slice(0, 6))
            );
        } catch (error) {
            // Pencarian tetap berjalan jika penyimpanan browser tidak tersedia.
        }
    }

    function renderRecentSearches() {
        if (!recentContainer) return;

        recentContainer.replaceChildren();

        const values = getRecentSearches();

        if (values.length === 0) {
            const empty = document.createElement('span');

            empty.className = 'catalog-recent-empty';
            empty.textContent = 'Riwayat pencarian akan muncul di sini.';

            recentContainer.appendChild(empty);
            return;
        }

        values.forEach(value => {

            const chip = document.createElement('span');
            chip.className = 'catalog-recent-chip';

            const openButton = document.createElement('button');

            openButton.type = 'button';
            openButton.textContent = value;

            openButton.addEventListener('click', function () {

                if (searchInput && searchForm) {
                    searchInput.value = value;
                    searchForm.requestSubmit();
                }

            });

            const removeButton = document.createElement('button');

            removeButton.type = 'button';
            removeButton.className = 'catalog-recent-remove';
            removeButton.textContent = '×';

            removeButton.setAttribute(
                'aria-label',
                'Hapus ' + value
            );

            removeButton.addEventListener('click', function () {

                saveRecentSearches(
                    getRecentSearches().filter(
                        item => item !== value
                    )
                );

                renderRecentSearches();

            });

            chip.append(openButton, removeButton);

            recentContainer.appendChild(chip);

        });
    }

    if (searchForm && searchInput) {

        searchForm.addEventListener('submit', function () {

            const value = searchInput.value.trim();

            if (!value) return;

            const next = [
                value,
                ...getRecentSearches().filter(
                    item => item.toLowerCase() !== value.toLowerCase()
                )
            ];

            saveRecentSearches(next);

        });

    }

    if (clearRecentButton) {

        clearRecentButton.addEventListener('click', function () {

            saveRecentSearches([]);

            renderRecentSearches();

        });

    }

    renderRecentSearches();

    /* BUKA DAN TUTUP FILTER */

    if (filterToggle && filterPanel) {

        filterToggle.addEventListener('click', function () {

            const willOpen = filterPanel.hidden;

            filterPanel.hidden = !willOpen;

            filterToggle.setAttribute(
                'aria-expanded',
                willOpen ? 'true' : 'false'
            );

        });

    }

    if (productGrid) {

        const gridButton = document.getElementById('catalogGridView');
        const listButton = document.getElementById('catalogListView');

        /* GRID DAN LIST */

        if (gridButton && listButton) {

            gridButton.addEventListener('click', function () {

                productGrid.classList.remove('is-list');

                gridButton.classList.add('active');
                listButton.classList.remove('active');

                gridButton.setAttribute('aria-pressed', 'true');
                listButton.setAttribute('aria-pressed', 'false');

            });

            listButton.addEventListener('click', function () {

                productGrid.classList.add('is-list');

                listButton.classList.add('active');
                gridButton.classList.remove('active');

                listButton.setAttribute('aria-pressed', 'true');
                gridButton.setAttribute('aria-pressed', 'false');

            });

        }

        /* FAVORIT */

        productGrid.querySelectorAll('.catalog-favorite').forEach(button => {

            button.addEventListener('click', function () {

                const active =
                    button.getAttribute('aria-pressed') === 'true';

                button.setAttribute(
                    'aria-pressed',
                    active ? 'false' : 'true'
                );

                button.textContent = active ? '♡' : '♥';

            });

        });

        /* FILTER HARGA DAN LOKASI */

        function applyClientFilters() {

            const min = minPriceInput && minPriceInput.value !== ''
                ? Number(minPriceInput.value)
                : 0;

            const max = maxPriceInput && maxPriceInput.value !== ''
                ? Number(maxPriceInput.value)
                : Infinity;

            const area = areaSelect
                ? areaSelect.value
                : 'all';

            if (
                !Number.isFinite(min) ||
                min < 0 ||
                max < min
            ) {

                if (filterError) {
                    filterError.textContent =
                        'Rentang harga tidak valid. Periksa harga minimum dan maksimum.';
                }

                return;
            }

            if (filterError) {
                filterError.textContent = '';
            }

            let shown = 0;

            productGrid.querySelectorAll('.catalog-product-card').forEach(card => {

                const price = Number(card.dataset.price || 0);

                const location = (
                    card.dataset.location || ''
                ).toLowerCase();

                const matchesPrice =
                    price >= min && price <= max;

                const matchesArea =
                    area !== 'campus' ||
                    /kampus|univ|universitas|kos|kost|depok|malang|lenteng agung/i.test(location);

                const visible = matchesPrice && matchesArea;

                card.hidden = !visible;

                if (visible) {
                    shown++;
                }

            });

            if (visibleCount) {
                visibleCount.textContent = String(shown);
            }

            if (clientEmpty) {
                clientEmpty.hidden = shown !== 0;
            }

        }

        const applyPriceButton =
            document.getElementById('catalogApplyPrice');

        if (applyPriceButton) {
            applyPriceButton.addEventListener(
                'click',
                applyClientFilters
            );
        }

        if (areaSelect) {
            areaSelect.addEventListener(
                'change',
                applyClientFilters
            );
        }

        /* RESET FILTER */

        function resetClientFilters() {

            if (minPriceInput) minPriceInput.value = '';
            if (maxPriceInput) maxPriceInput.value = '';

            if (areaSelect) areaSelect.value = 'all';

            if (filterError) {
                filterError.textContent = '';
            }

            productGrid.querySelectorAll('.catalog-product-card').forEach(card => {
                card.hidden = false;
            });

            if (visibleCount) {
                visibleCount.textContent = String(
                    productGrid.querySelectorAll('.catalog-product-card').length
                );
            }

            if (clientEmpty) {
                clientEmpty.hidden = true;
            }

        }

        const resetPriceButton =
            document.getElementById('catalogResetPrice');

        if (resetPriceButton) {
            resetPriceButton.addEventListener(
                'click',
                resetClientFilters
            );
        }

        const clearClientFilters =
            document.getElementById('catalogClearClientFilters');

        if (clearClientFilters) {
            clearClientFilters.addEventListener(
                'click',
                resetClientFilters
            );
        }

        /* SORTING PRODUK */

        if (sortSelect) {

            sortSelect.addEventListener('change', function () {

                const cards = Array.from(
                    productGrid.querySelectorAll('.catalog-product-card')
                );

                const sort = sortSelect.value;

                cards.sort((a, b) => {

                    const priceA = Number(a.dataset.price || 0);
                    const priceB = Number(b.dataset.price || 0);

                    const dateA = Date.parse(a.dataset.created || '') || 0;
                    const dateB = Date.parse(b.dataset.created || '') || 0;

                    if (sort === 'cheapest') {
                        return priceA - priceB;
                    }

                    if (sort === 'expensive') {
                        return priceB - priceA;
                    }

                    return dateB - dateA;

                });

                cards.forEach(card => {
                    productGrid.appendChild(card);
                });

            });

        }

    }

});
</script>

<?php require __DIR__ . '/../../shared/footer.php'; ?>
