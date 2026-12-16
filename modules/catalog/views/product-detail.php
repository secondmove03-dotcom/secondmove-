
<?php
/**
 * Prompt AI:
 * Buat tampilan detail produk SecondMove menggunakan data ProductModel.
 * Tampilkan foto, nama, harga, kategori, ukuran, kondisi,
 * lokasi, deskripsi, dan informasi penjual.
 */

$productName = (string) ($product['product_name'] ?? 'Produk SecondMove');
$categoryName = (string) ($product['category_name'] ?? 'Lainnya');
$sellerName = (string) ($product['seller_name'] ?? 'Penjual SecondMove');

$price = (float) ($product['price'] ?? 0);
$description = (string) ($product['description'] ?? '');
$location = (string) ($product['cod_location'] ?? '-');

$sizeChoice = (string) ($product['size_choice'] ?? '');
$sizeDetail = (string) ($product['size_detail'] ?? '');

$conditionLabels = [
    'new' => 'Baru',
    'like_new' => 'Seperti Baru',
    'good' => 'Baik',
    'fair' => 'Cukup Baik'
];

$condition = $conditionLabels[$product['item_condition'] ?? ''] ?? 'Tidak diketahui';

$images = $product['images'] ?? [];

$mainImage = !empty($images)
    ? $images[0]['image_path']
    : null;

$formatPrice = 'Rp ' . number_format($price, 0, ',', '.');
?>

<div class="container py-4">

    <a
        href="<?= e(url('index.php?page=catalog')) ?>"
        class="text-decoration-none text-secondary d-inline-flex align-items-center mb-4"
    >
        &larr; Kembali ke katalog
    </a>

    <div class="row g-4">

        <div class="col-lg-6">

            <div class="bg-light rounded-4 overflow-hidden mb-3">
                <?php if ($mainImage): ?>
                    <img
                        src="<?= e(url($mainImage)) ?>"
                        alt="<?= e($productName) ?>"
                        class="w-100"
                        style="height: 450px; object-fit: contain;"
                    >
                <?php else: ?>
                    <div
                        class="d-flex align-items-center justify-content-center text-secondary"
                        style="height: 450px;"
                    >
                        Foto produk tidak tersedia
                    </div>
                <?php endif; ?>
            </div>

            <?php if (count($images) > 1): ?>
                <div class="row g-2">
                    <?php foreach ($images as $image): ?>
                        <div class="col-3">
                            <img
                                src="<?= e(url($image['image_path'])) ?>"
                                alt="<?= e($productName) ?>"
                                class="w-100 rounded-3 border"
                                style="height: 100px; object-fit: cover;"
                            >
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>

        <div class="col-lg-6">

            <span class="badge bg-light text-dark border mb-3">
                <?= e($categoryName) ?>
            </span>

            <h2 class="fw-bold mb-3">
                <?= e($productName) ?>
            </h2>

            <h3 class="fw-bold mb-4" style="color: #198754;">
                <?= e($formatPrice) ?>
            </h3>

            <hr>

            <div class="mb-3">
                <div class="text-secondary small mb-1">Kondisi barang</div>
                <div class="fw-semibold">
                    <?= e($condition) ?>
                </div>
            </div>

            <div class="mb-3">
                <div class="text-secondary small mb-1">Ukuran</div>
                <div class="fw-semibold">
                    <?php if ($sizeChoice !== '' || $sizeDetail !== ''): ?>
                        <?= e(trim($sizeChoice . ' ' . $sizeDetail)) ?>
                    <?php else: ?>
                        Tidak dicantumkan
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-3">
                <div class="text-secondary small mb-1">Lokasi COD</div>
                <div class="fw-semibold">
                    <?= e($location) ?>
                </div>
            </div>

            <div class="mb-4">
                <div class="text-secondary small mb-1">Penjual</div>
                <div class="fw-semibold">
                    <?= e($sellerName) ?>
                </div>
            </div>

            <hr>

            <h5 class="fw-bold mb-3">Deskripsi Produk</h5>

            <p class="text-secondary" style="white-space: pre-line;">
                <?= e($description !== '' ? $description : 'Tidak ada deskripsi produk.') ?>
            </p>

            <div class="d-grid gap-2 mt-4">
                <a
                    href="<?= e(url('index.php?page=catalog')) ?>"
                    class="btn btn-outline-secondary rounded-pill py-2"
                >
                    Kembali Belanja
                </a>
            </div>

        </div>
    </div>
</div>
