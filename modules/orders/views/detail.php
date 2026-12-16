
<?php
/**
 * SECONDMOVE - DETAIL PESANAN
 *
 * Prompt AI:
 * Perbarui halaman detail pesanan agar mendukung banyak produk
 * dalam satu transaksi. Pertahankan desain, informasi pengguna,
 * lokasi COD, peta, dan WhatsApp yang sudah tersedia.
 */

if (!isset($order) || !is_array($order)) {
    http_response_code(404);
    exit('Data pesanan tidak ditemukan.');
}

$pageTitle = 'Detail Pesanan';

$money = static function ($value): string {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
};

$isBuyer = (bool) ($isBuyer ?? false);

$buyerName = (string) ($order['buyer_name'] ?? 'Pembeli');
$sellerName = (string) ($order['seller_name'] ?? 'Penjual');

$buyerPhone = (string) ($order['buyer_whatsapp'] ?? '');
$sellerPhone = (string) ($order['seller_whatsapp'] ?? '');

$otherName = $isBuyer ? $sellerName : $buyerName;
$otherPhone = $isBuyer ? $sellerPhone : $buyerPhone;
$otherRole = $isBuyer ? 'Penjual' : 'Pembeli';

$conditionLabels = [
    'new' => 'Baru',
    'like_new' => 'Seperti Baru',
    'good' => 'Baik',
    'fair' => 'Ada Minus',
];

/**
 * Prompt AI:
 * Gunakan seluruh item dari OrderModel.
 * Jika data lama belum memiliki array items, gunakan
 * data produk tunggal sebagai fallback.
 */
$items = isset($order['items']) && is_array($order['items'])
    ? $order['items']
    : [];

if (!$items) {
    $items = [[
        'product_id' => $order['product_id'] ?? 0,
        'product_name' => $order['product_name'] ?? 'Produk',
        'description' => $order['description'] ?? '',
        'category_name' => $order['category_name'] ?? 'Produk',
        'item_condition' => $order['item_condition'] ?? 'good',
        'quantity' => $order['quantity'] ?? 1,
        'unit_price' => $order['unit_price'] ?? 0,
        'main_image' => $order['main_image'] ?? '',
    ]];
}

$total = 0;

foreach ($items as &$item) {
    $item['quantity'] = max(1, (int) ($item['quantity'] ?? 1));
    $item['unit_price'] = (float) ($item['unit_price'] ?? 0);
    $item['subtotal'] = $item['quantity'] * $item['unit_price'];

    $total += $item['subtotal'];

    $imagePath = trim((string) ($item['main_image'] ?? ''));
    $item['image_url'] = '';

    if ($imagePath !== '') {
        if (preg_match('~^https?://~i', $imagePath)) {
            $item['image_url'] = $imagePath;
        } else {
            $imagePath = ltrim(str_replace('\\', '/', $imagePath), '/');

            if (strpos($imagePath, 'public/') === 0) {
                $imagePath = substr($imagePath, 7);
            }

            if (strpos($imagePath, 'assets/') === 0) {
                $item['image_url'] = url($imagePath);
            } elseif (strpos($imagePath, 'uploads/') === 0) {
                $item['image_url'] = url('assets/' . $imagePath);
            } else {
                $item['image_url'] = url('assets/uploads/' . $imagePath);
            }
        }
    }

    $item['condition_label'] = $conditionLabels[
        $item['item_condition'] ?? 'good'
    ] ?? 'Baik';
}
unset($item);

$itemCount = count($items);

$orderDate = !empty($order['ordered_at'])
    ? date('d M Y, H:i', strtotime($order['ordered_at'])) . ' WIB'
    : '-';

$codLocation = trim((string) ($order['cod_location'] ?? ''));

if ($codLocation === '') {
    $codLocation = 'Titik COD kampus - sepakati dengan penjual';
}

$phoneDigits = preg_replace('/\D+/', '', $otherPhone);

if ($phoneDigits !== '' && substr($phoneDigits, 0, 1) === '0') {
    $phoneDigits = '62' . substr($phoneDigits, 1);
}

$productNames = implode(
    ', ',
    array_map(
        static fn(array $item): string =>
            (string) ($item['product_name'] ?? 'Produk'),
        $items
    )
);

$message = 'Halo ' . $otherName .
    ', saya ingin menghubungi Anda mengenai pesanan ' .
    $productNames . ' di SecondMove. Mari kita sepakati lokasi COD.';

$waUrl = $phoneDigits !== ''
    ? 'https://wa.me/' . $phoneDigits . '?text=' . rawurlencode($message)
    : '';

$campusMapQuery = 'Universitas Merdeka Malang, Malang, Jawa Timur';
$mapUrl = 'https://www.google.com/maps?q=' .
    rawurlencode($campusMapQuery) . '&output=embed';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | SecondMove</title>

    <style>
        :root {
            --primary: #bd4029;
            --primary-dark: #96311f;
            --ink: #263449;
            --muted: #718096;
            --line: #e8eaf0;
            --surface: #ffffff;
            --background: #f7f8fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--ink);
            font-family: Arial, Helvetica, sans-serif;
        }

        a {
            text-decoration: none;
        }

        .detail-topbar {
            height: 68px;
            padding: 0 max(22px, calc((100% - 1100px) / 2));
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--surface);
            border-bottom: 1px solid var(--line);
        }

        .detail-brand {
            color: var(--primary);
            font-family: Georgia, serif;
            font-size: 23px;
            font-weight: bold;
        }

        .back-link {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .detail-container {
            width: min(1100px, calc(100% - 32px));
            margin: 32px auto 48px;
        }

        .detail-heading {
            margin-bottom: 22px;
        }

        .detail-heading h1 {
            margin: 0 0 7px;
            font-size: 27px;
        }

        .detail-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(280px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .panel {
            padding: 22px;
            margin-bottom: 18px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(35, 48, 70, .035);
        }

        .panel-title {
            margin: 0 0 18px;
            font-size: 17px;
        }

        .product {
            display: flex;
            gap: 17px;
            align-items: flex-start;
        }

        .product + .product {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
        }

        .product-image {
            width: 145px;
            height: 145px;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 11px;
            background: #f0f1f4;
        }

        .product-image-empty {
            width: 145px;
            height: 145px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #f0f1f4;
            color: var(--muted);
            font-size: 12px;
        }

        .product-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 10px;
        }

        .product-tag {
            padding: 5px 9px;
            border-radius: 20px;
            background: #f7eee9;
            color: var(--primary);
            font-size: 11px;
            font-weight: 700;
        }

        .product-info h3 {
            margin: 0 0 8px;
            font-size: 18px;
            line-height: 1.4;
        }

        .product-description {
            margin: 0 0 10px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
            white-space: pre-line;
        }

        .product-price {
            color: var(--primary);
            font-size: 19px;
            font-weight: 700;
        }

        .product-quantity {
            margin-top: 9px;
            color: var(--muted);
            font-size: 12px;
        }

        .person-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 0;
            border-bottom: 1px solid var(--line);
        }

        .person-item:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .person-avatar {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #f7eee9;
            color: var(--primary);
            font-weight: 700;
        }

        .person-name {
            font-size: 14px;
            font-weight: 700;
        }

        .person-role {
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
        }

        .transaction-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            border-bottom: 1px solid var(--line);
            font-size: 13px;
        }

        .transaction-row:last-child {
            border-bottom: 0;
        }

        .transaction-label {
            color: var(--muted);
        }

        .transaction-value {
            text-align: right;
            font-weight: 600;
        }

        .transaction-total {
            margin-top: 8px;
            padding-top: 15px;
            border-top: 1px dashed #d9dce4;
        }

        .transaction-total .transaction-value {
            color: var(--primary);
            font-size: 19px;
        }

        .cod-location {
            padding: 13px;
            border-radius: 9px;
            background: #fff8f4;
            color: var(--ink);
            font-size: 13px;
            line-height: 1.6;
        }

        .map-frame {
            width: 100%;
            height: 220px;
            margin-top: 14px;
            border: 0;
            border-radius: 10px;
        }

        .map-caption {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
        }

        .whatsapp-button {
            width: 100%;
            min-height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 15px;
            padding: 12px 16px;
            border-radius: 9px;
            background: #168b53;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            transition: background .2s;
        }

        .whatsapp-button:hover {
            background: #107444;
            color: #fff;
        }

        .whatsapp-disabled {
            background: #aab2bd;
            cursor: not-allowed;
        }

        .detail-date {
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 760px) {
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-topbar {
                padding: 0 16px;
            }

            .detail-heading h1 {
                font-size: 23px;
            }
        }

        @media (max-width: 480px) {
            .product {
                flex-direction: column;
            }

            .product-image,
            .product-image-empty {
                width: 100%;
                height: 210px;
            }

            .panel {
                padding: 17px;
            }

            .back-link {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

<header class="detail-topbar">
    <a class="detail-brand" href="<?= e(url('index.php?page=beranda')) ?>">
        SecondMove
    </a>

    <a class="back-link" href="<?= e(url('index.php?page=orders')) ?>">
        ← Kembali ke Pesanan
    </a>
</header>

<main class="detail-container">

    <div class="detail-heading">
        <h1>Detail Pesanan</h1>
        <p>Informasi produk dan kesepakatan transaksi COD.</p>
    </div>

    <div class="detail-grid">

        <div>

            <section class="panel">
                <h2 class="panel-title">
                    Informasi Produk (<?= $itemCount ?>)
                </h2>

                <?php foreach ($items as $item): ?>

                    <div class="product">

                        <?php if ($item['image_url'] !== ''): ?>
                            <img
                                class="product-image"
                                src="<?= e($item['image_url']) ?>"
                                alt="<?= e($item['product_name'] ?? 'Produk') ?>"
                                onerror="this.style.display='none';"
                            >
                        <?php else: ?>
                            <div class="product-image-empty">
                                Foto tidak tersedia
                            </div>
                        <?php endif; ?>

                        <div class="product-info">

                            <div class="product-tags">
                                <span class="product-tag">
                                    <?= e($item['condition_label']) ?>
                                </span>

                                <span class="product-tag">
                                    <?= e($item['category_name'] ?? 'Produk') ?>
                                </span>
                            </div>

                            <h3>
                                <?= e($item['product_name'] ?? 'Produk') ?>
                            </h3>

                            <?php if (!empty($item['description'])): ?>
                                <p class="product-description">
                                    <?= e($item['description']) ?>
                                </p>
                            <?php endif; ?>

                            <div class="product-price">
                                <?= e($money($item['unit_price'])) ?>
                            </div>

                            <div class="product-quantity">
                                Jumlah: <?= (int) $item['quantity'] ?> barang
                            </div>

                            <div class="product-quantity">
                                Subtotal: <?= e($money($item['subtotal'])) ?>
                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>

            </section>

            <section class="panel">
                <h2 class="panel-title">Informasi Transaksi</h2>

                <div class="transaction-row">
                    <span class="transaction-label">Tanggal pesanan</span>
                    <span class="transaction-value">
                        <?= e($orderDate) ?>
                    </span>
                </div>

                <div class="transaction-row">
                    <span class="transaction-label">Jumlah jenis produk</span>
                    <span class="transaction-value">
                        <?= $itemCount ?> produk
                    </span>
                </div>

                <div class="transaction-row">
                    <span class="transaction-label">Total barang</span>
                    <span class="transaction-value">
                        <?= array_sum(array_column($items, 'quantity')) ?> barang
                    </span>
                </div>

                <div class="transaction-row transaction-total">
                    <span class="transaction-label">Total transaksi</span>
                    <span class="transaction-value">
                        <?= e($money($total)) ?>
                    </span>
                </div>
            </section>

            <section class="panel">
                <h2 class="panel-title">Informasi Pengguna</h2>

                <div class="person-item">
                    <div class="person-avatar">
                        <?= e(strtoupper(substr($buyerName, 0, 1))) ?>
                    </div>

                    <div>
                        <div class="person-name">
                            <?= e($buyerName) ?>
                        </div>
                        <div class="person-role">Pembeli</div>
                    </div>
                </div>

                <div class="person-item">
                    <div class="person-avatar">
                        <?= e(strtoupper(substr($sellerName, 0, 1))) ?>
                    </div>

                    <div>
                        <div class="person-name">
                            <?= e($sellerName) ?>
                        </div>
                        <div class="person-role">Penjual</div>
                    </div>
                </div>
            </section>

        </div>

        <aside>

            <section class="panel">
                <h2 class="panel-title">Lokasi COD</h2>

                <div class="cod-location">
                    <strong>Lokasi kesepakatan:</strong><br>
                    <?= e($codLocation) ?>
                </div>

                <iframe
                    class="map-frame"
                    src="<?= e($mapUrl) ?>"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Peta Universitas Merdeka Malang"
                ></iframe>

                <p class="map-caption">
                    Peta menunjukkan area Universitas Merdeka Malang
                    sebagai titik acuan. Lokasi pertemuan tetap disepakati
                    langsung oleh pembeli dan penjual.
                </p>
            </section>

            <section class="panel">
                <h2 class="panel-title">
                    Hubungi <?= e($otherRole) ?>
                </h2>

                <div class="person-item">
                    <div class="person-avatar">
                        <?= e(strtoupper(substr($otherName, 0, 1))) ?>
                    </div>

                    <div>
                        <div class="person-name">
                            <?= e($otherName) ?>
                        </div>

                        <div class="person-role">
                            <?= e($otherRole) ?> SecondMove
                        </div>
                    </div>
                </div>

                <?php if ($waUrl !== ''): ?>
                    <a
                        class="whatsapp-button"
                        href="<?= e($waUrl) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Hubungi melalui WhatsApp
                    </a>
                <?php else: ?>
                    <div class="whatsapp-button whatsapp-disabled">
                        Nomor WhatsApp belum tersedia
                    </div>
                <?php endif; ?>

            </section>

        </aside>

    </div>

</main>

</body>
</html>
