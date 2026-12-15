
<?php
/**
 * SECONDMOVE - PRODUK SAYA
 *
 * Prompt AI:
 * Buat halaman Produk Saya sesuai prototype SecondMove.
 * Menampilkan produk milik pengguna yang sedang login,
 * statistik produk aktif dan terjual, foto, kategori,
 * kondisi, harga, tombol edit, hapus, dan arsip transaksi.
 * Gunakan PHP Native dan data MySQL melalui CatalogController.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pageTitle = 'Produk Saya - SecondMove';

$items = isset($items) && is_array($items) ? $items : [];
$currentUser = $_SESSION['user'] ?? [];

$totalCount = count($items);
$activeCount = (int) ($activeCount ?? 0);
$soldCount = (int) ($soldCount ?? 0);

$formatRupiah = static function ($price): string {
    return 'Rp ' . number_format((float) $price, 0, ',', '.');
};

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$conditionLabels = [
    'new' => 'Baru',
    'like_new' => 'Seperti Baru',
    'good' => 'Baik',
    'fair' => 'Ada Minus'
];

$statusLabels = [
    'available' => 'Aktif • Siap COD',
    'sold' => 'Sudah Terjual',
    'hidden' => 'Disembunyikan'
];

$productImageUrl = static function (array $product): string {
    $path = trim((string) (
        $product['image_path']
        ?? $product['main_image']
        ?? $product['primary_image']
        ?? ''
    ));

    if ($path === '' || str_contains($path, '..')) {
        return '';
    }

    $path = str_replace('\\', '/', ltrim($path, '/'));

    if (filter_var($path, FILTER_VALIDATE_URL)) {
        $scheme = strtolower((string) parse_url($path, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) ? $path : '';
    }

    if (strpos($path, 'uploads/') === 0) {
        $path = 'assets/' . $path;
    }

    return url($path);
};

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

require __DIR__ . '/../../shared/header.php';
?>

<style>
.sm-mine,
.sm-mine * {
    box-sizing: border-box;
}

.sm-mine {
    min-height: calc(100vh - 60px);
    padding: 25px 0 35px;
    background: #fde9e6;
    color: #302a27;
    font-family: Arial, Helvetica, sans-serif;
}

.sm-mine-container {
    width: calc(100% - 48px);
    max-width: 1450px;
    margin: auto;
    padding: 28px;
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 5px 20px rgba(80, 35, 25, .05);
}

/* KEMBALI */

.sm-mine-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 25px;
    color: #806e67;
    text-decoration: none;
    font-size: 12px;
}

.sm-mine-back:hover {
    color: #ce472d;
}

/* LAYOUT */

.sm-mine-layout {
    display: grid;
    grid-template-columns: 285px minmax(0, 1fr);
    gap: 22px;
    align-items: start;
}

/* SIDEBAR */

.sm-mine-sidebar {
    padding: 20px;
    border-radius: 13px;
    background: #f7f4f3;
}

.sm-mine-label {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    background: #ffe4df;
    color: #c7442c;
    font-size: 10px;
    font-weight: 700;
}

.sm-mine-sidebar h2 {
    margin: 13px 0 7px;
    font-size: 17px;
    line-height: 1.35;
}

.sm-mine-sidebar > p {
    margin: 0;
    color: #887873;
    font-size: 11px;
    line-height: 1.6;
}

.sm-mine-stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
    margin-top: 17px;
}

.sm-mine-stat {
    padding: 12px;
    border-radius: 10px;
    background: #fff;
}

.sm-mine-stat strong {
    display: block;
    margin-bottom: 5px;
    color: #302a27;
    font-size: 22px;
    font-weight: 800;
}

.sm-mine-stat span {
    display: block;
    color: #756660;
    font-size: 10px;
}

.sm-mine-stat small {
    display: inline-block;
    margin-top: 7px;
    padding: 4px 7px;
    border-radius: 5px;
    background: #fff0eb;
    color: #c74630;
    font-size: 9px;
}

.sm-mine-stat.sold small {
    background: #e4f4fa;
    color: #147b9a;
}

.sm-mine-tips {
    margin-top: 16px;
    padding: 13px;
    border-radius: 10px;
    background: #fff0ed;
}

.sm-mine-tips strong {
    display: block;
    margin-bottom: 6px;
    color: #b63d28;
    font-size: 11px;
}

.sm-mine-tips p {
    margin: 0;
    color: #806c65;
    font-size: 10px;
    line-height: 1.6;
}

/* DAFTAR PRODUK */

.sm-mine-content {
    min-width: 0;
}

.sm-mine-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 15px;
    margin-bottom: 15px;
    border: 1px solid #f0e9e6;
    border-radius: 10px;
    background: #faf8f7;
}

.sm-mine-toolbar a {
    color: #c74630;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
}

.sm-mine-toolbar span {
    color: #8c7c76;
    font-size: 10px;
}

/* GRID */

.sm-mine-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

/* CARD PRODUK */

.sm-mine-card {
    display: flex;
    min-width: 0;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid #f1e9e6;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 4px 13px rgba(70, 40, 30, .045);
}

.sm-mine-photo {
    position: relative;
    height: 175px;
    margin: 9px 9px 0;
    overflow: hidden;
    border-radius: 10px;
    background: #f3efed;
}

.sm-mine-photo img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
}

.sm-mine-photo-empty {
    display: flex;
    height: 100%;
    align-items: center;
    justify-content: center;
    color: #a18e87;
    font-size: 11px;
}

.sm-mine-card-body {
    display: flex;
    flex: 1;
    flex-direction: column;
    padding: 10px;
}

.sm-mine-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 8px;
}

.sm-mine-category,
.sm-mine-condition {
    display: inline-flex;
    padding: 5px 8px;
    border-radius: 20px;
    background: #f1edeb;
    color: #6f5b53;
    font-size: 9px;
}

.sm-mine-status {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    width: fit-content;
    margin-bottom: 8px;
    padding: 5px 8px;
    border-radius: 20px;
    background: #fff0eb;
    color: #c74630;
    font-size: 9px;
    font-weight: 700;
}

.sm-mine-status.sold {
    background: #e9f5f8;
    color: #16809a;
}

.sm-mine-status.hidden {
    background: #f0eeee;
    color: #777;
}

.sm-mine-product-name {
    display: -webkit-box;
    min-height: 34px;
    margin: 0 0 5px;
    overflow: hidden;
    color: #302a27;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.4;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.sm-mine-description {
    display: -webkit-box;
    margin: 0 0 9px;
    overflow: hidden;
    color: #92817a;
    font-size: 10px;
    line-height: 1.5;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.sm-mine-price-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 5px;
    margin-top: auto;
}

.sm-mine-price {
    color: #c9442c;
    font-size: 18px;
    font-weight: 800;
}

.sm-mine-card.sold .sm-mine-price {
    color: #887d79;
}

.sm-mine-price-note {
    color: #998a84;
    font-size: 9px;
}

/* ACTION */

.sm-mine-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 7px;
    margin-top: 10px;
}

.sm-mine-btn {
    display: inline-flex;
    min-height: 31px;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 7px;
    border: 0;
    border-radius: 20px;
    background: #f2f0ef;
    color: #4e4642;
    font-size: 10px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.sm-mine-btn:hover {
    background: #e9e4e1;
    color: #302a27;
}

.sm-mine-btn.delete {
    background: #fff0ef;
    color: #c74630;
}

.sm-mine-btn.delete:hover {
    background: #ffe0dc;
}

.sm-mine-btn.archive {
    grid-column: 1 / -1;
    background: #f1efee;
    color: #6f625d;
}

/* KOSONG */

.sm-mine-empty {
    padding: 55px 20px;
    border: 1px dashed #e8d6d0;
    border-radius: 14px;
    background: #fffafa;
    text-align: center;
}

.sm-mine-empty-icon {
    margin-bottom: 12px;
    color: #ce472d;
    font-size: 30px;
}

.sm-mine-empty h3 {
    margin: 0 0 8px;
    font-size: 16px;
}

.sm-mine-empty p {
    margin: 0 0 17px;
    color: #897973;
    font-size: 11px;
}

.sm-mine-add {
    display: inline-flex;
    padding: 10px 17px;
    border-radius: 9px;
    background: #ce472d;
    color: white;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
}

/* FLASH */

.sm-mine-alert {
    padding: 11px 14px;
    margin-bottom: 15px;
    border-radius: 9px;
    font-size: 11px;
}

.sm-mine-alert.success {
    background: #e9f8ef;
    color: #21834e;
}

.sm-mine-alert.error {
    background: #fff0ed;
    color: #c0392b;
}

/* FOOTER */

.sm-mine-footer {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 17px 0 0;
    margin-top: 25px;
    border-top: 1px solid #f0e8e5;
    color: #87766f;
    font-size: 10px;
}

.sm-mine-footer strong {
    color: #168ba0;
}

/* RESPONSIVE */

@media (max-width: 850px) {
    .sm-mine-layout {
        grid-template-columns: 230px minmax(0, 1fr);
    }

    .sm-mine-photo {
        height: 145px;
    }
}

@media (max-width: 650px) {
    .sm-mine-container {
        width: calc(100% - 20px);
        padding: 15px;
    }

    .sm-mine-layout {
        grid-template-columns: 1fr;
    }

    .sm-mine-sidebar {
        padding: 15px;
    }

    .sm-mine-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .sm-mine-photo {
        height: 130px;
        margin: 6px 6px 0;
    }

    .sm-mine-card-body {
        padding: 8px;
    }

    .sm-mine-product-name {
        font-size: 11px;
    }

    .sm-mine-price {
        font-size: 15px;
    }

    .sm-mine-footer {
        flex-direction: column;
    }
}

@media (max-width: 380px) {
    .sm-mine-grid {
        grid-template-columns: 1fr;
    }

    .sm-mine-photo {
        height: 190px;
    }
}
</style>

<main class="sm-mine">

    <div class="sm-mine-container">

        <!-- KEMBALI KE PROFIL -->

        <a
            href="<?= $escape(url('index.php?page=profile')) ?>"
            class="sm-mine-back"
        >
            ← Kembali ke Kelola Profil
        </a>

        <!-- FLASH MESSAGE -->

        <?php if (!empty($flash)): ?>
            <?php
            $flashType = is_array($flash)
                ? ($flash['type'] ?? 'success')
                : 'success';

            $flashMessage = is_array($flash)
                ? ($flash['message'] ?? '')
                : $flash;
            ?>

            <div class="sm-mine-alert <?= $flashType === 'error' ? 'error' : 'success' ?>">
                <?= $escape($flashMessage) ?>
            </div>
        <?php endif; ?>

        <!-- LAYOUT UTAMA -->

        <div class="sm-mine-layout">

            <!-- SIDEBAR KIRI -->

            <aside class="sm-mine-sidebar">

                <span class="sm-mine-label">
                    ● Katalog Penjual
                </span>

                <h2>
                    Total <?= $totalCount ?> Barang Dipasang
                </h2>

                <p>
                    Pantau performa penjualan dan status ketersediaan
                    barang pre-loved kamu.
                </p>

                <div class="sm-mine-stats">

                    <div class="sm-mine-stat">
                        <strong><?= $totalCount ?></strong>
                        <span>Aktif Dipasang</span>
                        <small>Siap COD Kampus</small>
                    </div>

                    <div class="sm-mine-stat sold">
                        <strong><?= $soldCount ?></strong>
                        <span>Terjual</span>
                        <small>Sudah laku</small>
                    </div>

                </div>

                <div class="sm-mine-tips">
                    <strong>♧ Tips Kos &amp; Kampus</strong>

                    <p>
                        Deskripsikan kondisi barang dan titik temu COD
                        favorit biar barang kamu lebih cepat laku!
                    </p>
                </div>

            </aside>

            <!-- KONTEN PRODUK -->

            <section class="sm-mine-content">

                <div class="sm-mine-toolbar">

                    <a href="<?= $escape(url('index.php?page=product-create')) ?>">
                        ＋ Tambah Barang
                    </a>

                    <span>
                        Menampilkan <?= $totalCount ?> dari <?= $totalCount ?> produk
                    </span>

                </div>

                <?php if (empty($items)): ?>

                    <div class="sm-mine-empty">

                        <div class="sm-mine-empty-icon">▧</div>

                        <h3>Belum Ada Produk</h3>

                        <p>
                            Kamu belum memasang barang bekas di SecondMove.
                            Mulai jual barang yang sudah tidak digunakan!
                        </p>

                        <a
                            href="<?= $escape(url('index.php?page=product-create')) ?>"
                            class="sm-mine-add"
                        >
                            ＋ Tambah Produk Sekarang
                        </a>

                    </div>

                <?php else: ?>

                    <div class="sm-mine-grid">

                        <?php foreach ($items as $product): ?>

                            <?php
                            $productId = (int) ($product['product_id'] ?? 0);

                            $productName = $product['product_name']
                                ?? 'Produk SecondMove';

                            $categoryName = $product['category_name']
                                ?? 'Lainnya';

                            $condition = $conditionLabels[
                                $product['item_condition'] ?? 'good'
                            ] ?? 'Baik';

                            $status = $product['product_status']
                                ?? 'available';

                            $statusLabel = $statusLabels[$status]
                                ?? 'Status tidak diketahui';

                            $imageUrl = $productImageUrl($product);

                            $description = $product['description'] ?? '';

                            $views = $product['view_count']
                                ?? $product['views']
                                ?? null;
                            ?>

                            <article class="sm-mine-card <?= $status === 'sold' ? 'sold' : '' ?>">

                                <!-- FOTO -->

                                <div class="sm-mine-photo">

                                    <?php if ($imageUrl !== ''): ?>

                                        <img
                                            src="<?= $escape($imageUrl) ?>"
                                            alt="<?= $escape($productName) ?>"
                                            loading="lazy"
                                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                        >

                                        <div
                                            class="sm-mine-photo-empty"
                                            style="display:none;"
                                        >
                                            Foto tidak tersedia
                                        </div>

                                    <?php else: ?>

                                        <div class="sm-mine-photo-empty">
                                            Foto tidak tersedia
                                        </div>

                                    <?php endif; ?>

                                </div>

                                <!-- INFORMASI PRODUK -->

                                <div class="sm-mine-card-body">

                                    <div class="sm-mine-meta">

                                        <span class="sm-mine-category">
                                            <?= $escape($categoryName) ?>
                                        </span>

                                        <span class="sm-mine-condition">
                                            <?= $escape($condition) ?>
                                        </span>

                                    </div>

                                    <span class="sm-mine-status <?= $status === 'sold' ? 'sold' : ($status === 'hidden' ? 'hidden' : '') ?>">
                                        <?= $status === 'sold' ? '✓' : '●' ?>
                                        <?= $escape($statusLabel) ?>
                                    </span>

                                    <h3 class="sm-mine-product-name">
                                        <?= $escape($productName) ?>
                                    </h3>

                                    <?php if ($description !== ''): ?>
                                        <p class="sm-mine-description">
                                            <?= $escape($description) ?>
                                        </p>
                                    <?php endif; ?>

                                    <div class="sm-mine-price-row">

                                        <span class="sm-mine-price">
                                            <?= $escape($formatRupiah($product['price'] ?? 0)) ?>
                                        </span>

                                        <?php if ($views !== null): ?>
                                            <span class="sm-mine-price-note">
                                                ◉ <?= number_format((int) $views) ?> dilihat
                                            </span>
                                        <?php endif; ?>

                                    </div>

                                    <!-- TOMBOL AKSI -->

                                    <?php if ($status === 'sold'): ?>

                                        <div class="sm-mine-actions">

                                            <a
                                                href="<?= $escape(url('index.php?page=orders')) ?>"
                                                class="sm-mine-btn archive"
                                            >
                                                ▤ Lihat Arsip Transaksi
                                            </a>

                                        </div>

                                    <?php else: ?>

                                        <div class="sm-mine-actions">

                                            <a
                                                href="<?= $escape(url('index.php?page=product-edit&id=' . $productId)) ?>"
                                                class="sm-mine-btn"
                                            >
                                                ✎ Edit
                                            </a>

                                            <form
                                                action="<?= $escape(url('index.php?page=product-delete&id=' . $productId)) ?>"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus produk ini?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="_token"
                                                    value="<?= $escape($csrfToken) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="product_id"
                                                    value="<?= $productId ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="sm-mine-btn delete"
                                                    style="width:100%;"
                                                >
                                                    ▫ Hapus
                                                </button>

                                            </form>

                                        </div>

                                    <?php endif; ?>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </section>

        </div>

        <!-- FOOTER -->

        <footer class="sm-mine-footer">

            <span>
                ♧ Transaksi Terproteksi &amp; COD Aman Kampus
            </span>

            <span>
                <strong>●</strong>
                100% Bebas Biaya Admin Penjual
            </span>

        </footer>

    </div>

</main>

<?php require __DIR__ . '/../../shared/footer.php'; ?>
