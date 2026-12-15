
<?php
/**
 * Prompt AI:
 * Perbaiki halaman Daftar Pesanan & Transaksi SecondMove
 * mengikuti referensi desain Figma.
 * Gunakan tipografi kecil dan konsisten, kartu transaksi ringkas,
 * tab pembeli/penjual, pencarian, informasi COD, dan foto produk.
 * Pertahankan data database, autentikasi, invoice, serta navigasi detail.
 */

require __DIR__ . '/../../shared/header.php';

$role = ($role ?? 'buyer') === 'seller' ? 'seller' : 'buyer';
$orders = is_array($orders ?? null) ? $orders : [];
$keyword = (string) ($keyword ?? '');

$counts = $counts ?? ['total' => count($orders)];
$buyerCounts = $buyerCounts ?? ['total' => 0, 'active' => 0];
$sellerCounts = $sellerCounts ?? ['total' => 0, 'active' => 0, 'pending' => 0];

$conditionLabels = [
    'new' => 'Baru',
    'like_new' => 'Seperti Baru',
    'good' => 'Baik',
    'fair' => 'Ada Minus'
];

$statusLabels = [
    'pending' => 'Menunggu Konfirmasi',
    'approved' => 'Disetujui',
    'completed' => 'Selesai',
    'cancelled' => 'Dibatalkan'
];

function orderImageUrl(?string $path): string
{
    $path = trim((string) $path);

    if ($path === '') {
        return '';
    }

    if (filter_var($path, FILTER_VALIDATE_URL)) {
        $scheme = strtolower((string) parse_url($path, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true)
            ? $path
            : '';
    }

    $path = str_replace('\\', '/', ltrim($path, '/'));

    if (preg_match('~(^|/)\.\.(/|$)~', $path)) {
        return '';
    }

    $root = dirname(__DIR__, 3);
    $public = $root . '/public';

    $relativePaths = [];

    if (strpos($path, 'public/') === 0) {
        $relativePaths[] = substr($path, 7);
    } elseif (strpos($path, 'assets/') === 0) {
        $relativePaths[] = $path;
    } elseif (strpos($path, 'uploads/') === 0) {
        $relativePaths[] = 'assets/' . $path;
        $relativePaths[] = $path;
    } else {
        $relativePaths[] = $path;
        $relativePaths[] = 'assets/' . $path;
    }

    foreach ($relativePaths as $relative) {
        $file = $public . '/' .
            str_replace('/', DIRECTORY_SEPARATOR, $relative);

        if (is_file($file)) {
            return url($relative);
        }
    }

    return '';
}

function orderInvoice(array $order): string
{
    $date = !empty($order['ordered_at'])
        ? date('Y', strtotime($order['ordered_at']))
        : date('Y');

    return 'INV-SM/' . $date . '/' .
        str_pad((string) $order['order_id'], 4, '0', STR_PAD_LEFT);
}

function orderStatusClass(string $status): string
{
    return match ($status) {
        'approved' => 'approved',
        'completed' => 'completed',
        'cancelled' => 'cancelled',
        default => 'pending'
    };
}

function orderFormatPrice($price): string
{
    return 'Rp ' . number_format(
        (float) $price,
        0,
        ',',
        '.'
    );
}

function orderDescription(string $description): string
{
    $description = trim(strip_tags($description));
    $description = preg_replace('/\s+/', ' ', $description);

    if ($description === '') {
        return 'Barang pre-loved pilihan pengguna SecondMove';
    }

    return mb_strimwidth($description, 0, 95, '...', 'UTF-8');
}

$buyerActive = (int) ($buyerCounts['active'] ?? 0);
$sellerOffers = (int) ($sellerCounts['pending'] ?? 0);
$totalOrders = (int) ($counts['total'] ?? count($orders));

?>

<style>
/* =====================================================
   SECONDMOVE - HALAMAN PESANAN
===================================================== */

.sm-orders-page,
.sm-orders-page * {
    box-sizing: border-box;
}

.sm-orders-page {
    width: 100%;
    min-height: calc(100vh - 66px);
    padding: 20px 22px;
    background: #fff0ed;
    color: #302724;
    font-family: inherit;
    font-size: 12px;
}

.sm-orders-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px;
    border: 1px solid #f3e7e3;
    border-radius: 19px;
    background: #fff;
}

/* =====================================================
   HEADER HALAMAN
===================================================== */

.sm-orders-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 19px;
}

.sm-orders-heading-left {
    min-width: 0;
}

.sm-orders-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 9px;
    margin-bottom: 7px;
    border-radius: 20px;
    background: #f9eeeb;
    color: #a24b39;
    font-size: 9px;
    font-weight: 750;
    letter-spacing: .25px;
    text-transform: uppercase;
}

.sm-orders-eyebrow-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #ce472f;
}

.sm-orders-title {
    margin: 0;
    color: #302724;
    font-size: 21px;
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: -.35px;
}

.sm-orders-subtitle {
    margin: 5px 0 0;
    color: #92796f;
    font-size: 11px;
    line-height: 1.5;
}

/* =====================================================
   TAB PEMBELI DAN PENJUAL
===================================================== */

.sm-orders-role-tabs {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    padding: 4px;
    border: 1px solid #eee5e2;
    border-radius: 30px;
    background: #f6f3f2;
    flex-shrink: 0;
}

.sm-orders-role-tabs a {
    display: inline-flex;
    min-height: 32px;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 7px 12px;
    border-radius: 22px;
    color: #78675f !important;
    font-size: 10px;
    font-weight: 650;
    text-decoration: none !important;
    white-space: nowrap;
    transition: .2s;
}

.sm-orders-role-tabs a:hover {
    color: #c74630 !important;
}

.sm-orders-role-tabs a.active {
    background: #ce472f;
    color: #fff !important;
    box-shadow: 0 2px 5px rgba(180, 58, 37, .13);
}

.sm-role-count {
    padding: 2px 5px;
    border-radius: 10px;
    background: rgba(255,255,255,.25);
    font-size: 8px;
}

.sm-orders-role-tabs a:not(.active) .sm-role-count {
    background: #ebe5e2;
    color: #76645d;
}

/* =====================================================
   FILTER DAN PENCARIAN
===================================================== */

.sm-orders-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin: 20px 0 12px;
}

.sm-orders-filter {
    display: flex;
    align-items: center;
    gap: 6px;
}

.sm-orders-filter a {
    display: inline-flex;
    min-height: 30px;
    align-items: center;
    justify-content: center;
    padding: 6px 13px;
    border: 1px solid #eee5e2;
    border-radius: 20px;
    background: #fff;
    color: #78675f !important;
    font-size: 10px;
    font-weight: 650;
    text-decoration: none !important;
}

.sm-orders-filter a.active {
    border-color: #262626;
    background: #262626;
    color: #fff !important;
}

.sm-orders-search {
    display: flex;
    width: min(340px, 100%);
    gap: 7px;
}

.sm-orders-search input {
    width: 100%;
    min-width: 0;
    height: 34px;
    padding: 0 12px;
    border: 1px solid #eee3df;
    border-radius: 22px;
    outline: none;
    background: #faf8f7;
    color: #443832;
    font-family: inherit;
    font-size: 11px;
}

.sm-orders-search input:focus {
    border-color: #ce715f;
    box-shadow: 0 0 0 2px #fceae6;
}

.sm-orders-search button {
    min-width: 61px;
    height: 34px;
    padding: 0 13px;
    border: 0;
    border-radius: 22px;
    background: #ce472f;
    color: #fff;
    font-family: inherit;
    font-size: 10px;
    font-weight: 750;
    cursor: pointer;
}

.sm-orders-search button:hover {
    background: #b83b27;
}

/* =====================================================
   RINGKASAN TRANSAKSI
===================================================== */

.sm-orders-summary {
    margin: 0 0 13px;
    color: #94796f;
    font-size: 11px;
}

.sm-orders-summary strong {
    color: #51413b;
    font-weight: 750;
}

/* =====================================================
   FLASH MESSAGE
===================================================== */

.sm-orders-flash {
    padding: 10px 12px;
    margin-bottom: 13px;
    border: 1px solid #d7eadf;
    border-radius: 9px;
    background: #eef8f1;
    color: #276b42;
    font-size: 11px;
}

/* =====================================================
   KARTU PESANAN
===================================================== */

.sm-order-card {
    padding: 17px 18px 13px;
    margin-bottom: 13px;
    border: 1px solid #f0e5e1;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 5px 17px rgba(67, 40, 29, .035);
    transition: box-shadow .2s ease;
}

.sm-order-card:hover {
    box-shadow: 0 7px 19px rgba(67, 40, 29, .07);
}

/* META PESANAN */

.sm-order-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 15px;
}

.sm-order-meta-left,
.sm-order-meta-right {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
}

.sm-order-date {
    color: #54453f;
    font-size: 11px;
    font-weight: 750;
}

.sm-order-dot {
    color: #ce472f;
    font-size: 11px;
}

.sm-order-separator {
    color: #a38b81;
    font-size: 10px;
}

.sm-order-status {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.sm-order-status.pending {
    background: #fff0d8;
    color: #9b5c0c;
}

.sm-order-status.approved {
    background: #e4f5ec;
    color: #167747;
}

.sm-order-status.completed {
    background: #e4f3f8;
    color: #176d8b;
}

.sm-order-status.cancelled {
    background: #fce9e6;
    color: #bd3827;
}

.sm-order-invoice {
    color: #92766d;
    font-size: 10px;
}

.sm-order-payment {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border-radius: 20px;
    background: #f9e9e6;
    color: #b93e2c;
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

/* =====================================================
   KONTEN KARTU
===================================================== */

.sm-order-content {
    display: grid;
    grid-template-columns: minmax(0, 1.08fr) minmax(0, .92fr);
    align-items: center;
    gap: 19px;
}

.sm-order-product {
    display: flex;
    min-width: 0;
    align-items: center;
    gap: 13px;
}

.sm-order-image,
.sm-order-image-empty {
    display: flex;
    width: 106px;
    height: 106px;
    flex: 0 0 106px;
    overflow: hidden;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: #f5f0ee;
    object-fit: cover;
}

.sm-order-image-empty {
    padding: 8px;
    color: #a58a80;
    font-size: 10px;
    text-align: center;
}

.sm-order-product-info {
    min-width: 0;
}

.sm-order-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 7px;
}

.sm-order-tag {
    padding: 4px 8px;
    border-radius: 7px;
    background: #f4eeeb;
    color: #80695f;
    font-size: 9px;
}

.sm-order-product-info h3 {
    margin: 0 0 5px;
    color: #302724;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.sm-order-description {
    margin: 0 0 6px;
    color: #967d73;
    font-size: 10px;
    line-height: 1.5;
}

.sm-order-quantity {
    margin: 0 0 7px;
    color: #98796e;
    font-size: 10px;
}

.sm-order-price {
    color: #ce472f;
    font-size: 20px;
    font-weight: 850;
    line-height: 1.2;
}

/* =====================================================
   INFORMASI PENJUAL / PEMBELI
===================================================== */

.sm-order-person {
    min-width: 0;
    padding: 15px;
    border-radius: 15px;
    background: #f7f5f4;
}

.sm-order-person-top {
    display: flex;
    align-items: center;
    gap: 10px;
}

.sm-order-avatar {
    display: flex;
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #f9ded8;
    color: #bd432e;
    font-size: 13px;
    font-weight: 800;
}

.sm-order-person-name {
    color: #302724;
    font-size: 12px;
    font-weight: 800;
    line-height: 1.4;
}

.sm-order-person-role {
    margin-top: 2px;
    color: #92766d;
    font-size: 10px;
}

.sm-order-cod {
    margin-top: 11px;
    color: #8b6e64;
    font-size: 10px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.sm-order-schedule {
    padding: 9px 11px;
    margin-top: 9px;
    border-radius: 10px;
    background: #dff1f7;
    color: #28627b;
    font-size: 10px;
    line-height: 1.5;
}

/* =====================================================
   TOMBOL DETAIL
===================================================== */

.sm-order-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid #f0e7e3;
}

.sm-order-detail-button {
    display: inline-flex;
    min-height: 35px;
    align-items: center;
    justify-content: center;
    padding: 8px 14px;
    border-radius: 11px;
    background: #f3efed;
    color: #392e29 !important;
    font-size: 10px;
    font-weight: 750;
    text-decoration: none !important;
    transition: .2s;
}

.sm-order-detail-button:hover {
    background: #eae1dd;
}

/* =====================================================
   KOSONG
===================================================== */

.sm-orders-empty {
    padding: 40px 20px;
    border-radius: 15px;
    background: #faf6f5;
    color: #98796e;
    text-align: center;
}

.sm-orders-empty h3 {
    margin: 0 0 6px;
    color: #51413b;
    font-size: 15px;
}

.sm-orders-empty p {
    margin: 0;
    font-size: 11px;
}

/* =====================================================
   PANDUAN COD
===================================================== */

.sm-cod-guide {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 15px;
    margin-top: 17px;
    border: 1px solid #fce2dc;
    border-radius: 13px;
    background: #fff4f1;
}

.sm-cod-guide-icon {
    display: flex;
    width: 34px;
    height: 34px;
    flex: 0 0 34px;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #ce472f;
    color: #fff;
    font-size: 15px;
}

.sm-cod-guide-content {
    min-width: 0;
}

.sm-cod-guide-content strong {
    display: block;
    margin-bottom: 3px;
    color: #b83b27;
    font-size: 11px;
    font-weight: 800;
}

.sm-cod-guide-content p {
    margin: 0;
    color: #856e65;
    font-size: 9px;
    line-height: 1.6;
}

/* =====================================================
   FOOTER
===================================================== */

.sm-orders-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 13px;
    margin-top: 13px;
    color: #927b72;
    font-size: 9px;
}

.sm-orders-footer-left,
.sm-orders-footer-right {
    display: flex;
    align-items: center;
    gap: 6px;
}

.sm-orders-footer-right span:first-child {
    color: #168da0;
}

/* =====================================================
   TABLET
===================================================== */

@media (max-width: 900px) {

    .sm-orders-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .sm-orders-role-tabs {
        max-width: 100%;
    }

    .sm-order-content {
        grid-template-columns: 1fr;
        gap: 13px;
    }
}

/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 600px) {

    .sm-orders-page {
        padding: 10px;
    }

    .sm-orders-container {
        padding: 15px 12px;
        border-radius: 14px;
    }

    .sm-orders-title {
        font-size: 18px;
    }

    .sm-orders-subtitle {
        font-size: 10px;
    }

    .sm-orders-role-tabs {
        width: 100%;
    }

    .sm-orders-role-tabs a {
        flex: 1;
        padding: 7px 6px;
        font-size: 9px;
    }

    .sm-orders-toolbar {
        align-items: stretch;
        flex-direction: column;
    }

    .sm-orders-search {
        width: 100%;
    }

    .sm-orders-filter {
        flex-wrap: wrap;
    }

    .sm-order-card {
        padding: 13px 11px;
        border-radius: 14px;
    }

    .sm-order-meta {
        align-items: flex-start;
        flex-direction: column;
        gap: 8px;
    }

    .sm-order-meta-right {
        width: 100%;
        justify-content: space-between;
    }

    .sm-order-product {
        align-items: flex-start;
        gap: 10px;
    }

    .sm-order-image,
    .sm-order-image-empty {
        width: 88px;
        height: 88px;
        flex-basis: 88px;
        border-radius: 11px;
    }

    .sm-order-product-info h3 {
        font-size: 12px;
    }

    .sm-order-price {
        font-size: 17px;
    }

    .sm-order-person {
        padding: 12px;
    }

    .sm-order-actions {
        justify-content: stretch;
    }

    .sm-order-detail-button {
        width: 100%;
    }

    .sm-cod-guide {
        align-items: flex-start;
        padding: 11px;
    }

    .sm-orders-footer {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 360px) {

    .sm-orders-role-tabs a {
        font-size: 8px;
    }

    .sm-order-image,
    .sm-order-image-empty {
        width: 75px;
        height: 75px;
        flex-basis: 75px;
    }

    .sm-order-product-info h3 {
        font-size: 11px;
    }
}
</style>

<main class="sm-orders-page">

    <div class="sm-orders-container">

        <!-- HEADER HALAMAN -->
        <header class="sm-orders-heading">

            <div class="sm-orders-heading-left">

                <span class="sm-orders-eyebrow">
                    <span class="sm-orders-eyebrow-dot"></span>
                    Aktivitas Transaksi
                </span>

                <h1 class="sm-orders-title">
                    Daftar Pesanan &amp; Transaksi
                </h1>

                <p class="sm-orders-subtitle">
                    Pantau janji temu COD &amp; status barang pre-loved kamu secara aman.
                </p>

            </div>

            <!-- TAB PEMBELI / PENJUAL -->
            <nav class="sm-orders-role-tabs">

                <a
                    href="<?= e(url('index.php?page=orders&role=buyer')) ?>"
                    class="<?= $role === 'buyer' ? 'active' : '' ?>"
                >
                    Sebagai Pembeli

                    <span class="sm-role-count">
                        <?= $buyerActive ?> Aktif
                    </span>
                </a>

                <a
                    href="<?= e(url('index.php?page=orders&role=seller')) ?>"
                    class="<?= $role === 'seller' ? 'active' : '' ?>"
                >
                    Sebagai Penjual

                    <span class="sm-role-count">
                        <?= $sellerOffers ?> Tawaran
                    </span>
                </a>

            </nav>

        </header>

        <!-- FILTER DAN PENCARIAN -->
        <div class="sm-orders-toolbar">

            <nav class="sm-orders-filter">

                <a
                    href="<?= e(url(
                        'index.php?page=orders&role=' . $role
                    )) ?>"
                    class="active"
                >
                    Semua (<?= $totalOrders ?>)
                </a>

            </nav>

            <form
                class="sm-orders-search"
                method="GET"
                action="<?= e(url('index.php')) ?>"
            >

                <input
                    type="hidden"
                    name="page"
                    value="orders"
                >

                <input
                    type="hidden"
                    name="role"
                    value="<?= e($role) ?>"
                >

                <input
                    type="search"
                    name="q"
                    maxlength="80"
                    value="<?= e($keyword) ?>"
                    placeholder="⌕  Cari invoice atau nama..."
                >

                <button type="submit">
                    Cari
                </button>

            </form>

        </div>

        <!-- RINGKASAN -->
        <p class="sm-orders-summary">

            Menampilkan
            <strong><?= count($orders) ?> transaksi</strong>.

        </p>

        <!-- FLASH MESSAGE -->
        <?php if (!empty($flash)): ?>

            <div class="sm-orders-flash">
                <?= e(is_array($flash) ? ($flash['message'] ?? '') : $flash) ?>
            </div>

        <?php endif; ?>

        <!-- DAFTAR PESANAN -->
        <?php if (empty($orders)): ?>

            <div class="sm-orders-empty">

                <h3>Belum ada transaksi</h3>

                <p>
                    Transaksi kamu akan muncul di halaman ini.
                </p>

            </div>

        <?php else: ?>

            <?php foreach ($orders as $order): ?>

                <?php

                /*
                 * Model mengembalikan main_image.
                 * image_path tetap didukung sebagai fallback.
                 */
                $image = orderImageUrl(
                    $order['main_image']
                    ?? $order['image_path']
                    ?? ''
                );

                $otherPerson = $role === 'seller'
                    ? ($order['buyer_name'] ?? 'Pembeli')
                    : ($order['seller_name'] ?? 'Penjual');

                $otherRole = $role === 'seller'
                    ? 'Pembeli'
                    : 'Penjual';

                $status = (string) (
                    $order['order_status'] ?? 'pending'
                );

                $statusLabel = $statusLabels[$status]
                    ?? 'Menunggu Konfirmasi';

                $condition = $conditionLabels[
                    $order['item_condition'] ?? ''
                ] ?? 'Baik';

                $orderDate = !empty($order['ordered_at'])
                    ? date(
                        'd M, H:i',
                        strtotime($order['ordered_at'])
                    ) . ' WIB'
                    : '-';

                $paymentLabel = ($order['payment_method'] ?? '') === 'non_cash'
                    ? 'Non Tunai'
                    : 'Bayar di Tempat';

                $schedule = !empty($order['cod_datetime'])
                    ? date(
                        'd M Y, H:i',
                        strtotime($order['cod_datetime'])
                    ) . ' WIB'
                    : 'Menunggu kesepakatan COD';

                $codLocation = trim(
                    (string) ($order['cod_location'] ?? '')
                );

                if ($codLocation === '') {
                    $codLocation = 'Titik COD kampus - sepakati dengan penjual';
                }

                $avatarInitial = function_exists('mb_substr')
                    ? mb_strtoupper(
                        mb_substr($otherPerson, 0, 1, 'UTF-8'),
                        'UTF-8'
                    )
                    : strtoupper(substr($otherPerson, 0, 1));

                $quantity = max(
                    1,
                    (int) ($order['quantity'] ?? 1)
                );

                $totalPrice = (float) ($order['unit_price'] ?? 0)
                    * $quantity;

                ?>

                <article class="sm-order-card">

                    <!-- META TRANSAKSI -->
                    <div class="sm-order-meta">

                        <div class="sm-order-meta-left">

                            <span class="sm-order-dot">●</span>

                            <span class="sm-order-date">
                                <?= e($orderDate) ?>
                            </span>

                            <span class="sm-order-separator">•</span>

                            <span class="sm-order-status <?= e(
                                orderStatusClass($status)
                            ) ?>">
                                <?= e($statusLabel) ?>
                            </span>

                        </div>

                        <div class="sm-order-meta-right">

                            <span class="sm-order-invoice">
                                <?= e(orderInvoice($order)) ?>
                            </span>

                            <span class="sm-order-payment">
                                <?= e($paymentLabel) ?>
                            </span>

                        </div>

                    </div>

                    <!-- INFORMASI PRODUK DAN PENGGUNA -->
                    <div class="sm-order-content">

                        <!-- PRODUK -->
                        <div class="sm-order-product">

                            <?php if ($image !== ''): ?>

                                <img
                                    class="sm-order-image"
                                    src="<?= e($image) ?>"
                                    alt="<?= e(
                                        $order['product_name'] ?? 'Foto produk'
                                    ) ?>"
                                    loading="lazy"
                                    onerror="
                                        this.style.display='none';
                                        this.nextElementSibling.style.display='flex';
                                    "
                                >

                                <div
                                    class="sm-order-image-empty"
                                    style="display:none;"
                                >
                                    Foto tidak tersedia
                                </div>

                            <?php else: ?>

                                <div class="sm-order-image-empty">
                                    Foto tidak tersedia
                                </div>

                            <?php endif; ?>

                            <div class="sm-order-product-info">

                                <div class="sm-order-tags">

                                    <span class="sm-order-tag">
                                        <?= e($condition) ?>
                                    </span>

                                    <span class="sm-order-tag">
                                        <?= e(
                                            $order['category_name'] ?? 'Produk'
                                        ) ?>
                                    </span>

                                </div>

                                <h3>
                                    <?= e(
                                        $order['product_name'] ?? 'Produk'
                                    ) ?>
                                </h3>

                                <p class="sm-order-description">
                                    <?= e(orderDescription(
                                        (string) ($order['description'] ?? '')
                                    )) ?>
                                </p>

                                <p class="sm-order-quantity">
                                    Jumlah: <?= $quantity ?> barang
                                </p>

                                <div class="sm-order-price">
                                    <?= e(orderFormatPrice($totalPrice)) ?>
                                </div>

                            </div>

                        </div>

                        <!-- PENJUAL / PEMBELI -->
                        <div class="sm-order-person">

                            <div class="sm-order-person-top">

                                <div class="sm-order-avatar">
                                    <?= e($avatarInitial) ?>
                                </div>

                                <div>

                                    <div class="sm-order-person-name">
                                        <?= e($otherPerson) ?>
                                    </div>

                                    <div class="sm-order-person-role">
                                        <?= e($otherRole) ?> · Pengguna SecondMove
                                    </div>

                                </div>

                            </div>

                            <div class="sm-order-cod">

                                ⌖ Lokasi COD:
                                <?= e($codLocation) ?>

                            </div>

                            <div class="sm-order-schedule">

                                ◷ Janji Temu:
                                <?= e($schedule) ?>

                            </div>

                        </div>

                    </div>

                    <!-- DETAIL PESANAN -->
                    <div class="sm-order-actions">

                        <a
                            class="sm-order-detail-button"
                            href="<?= e(url(
                                'index.php?page=order-detail&id=' .
                                (int) $order['order_id']
                            )) ?>"
                        >
                            Detail Pesanan →
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

        <!-- PANDUAN COD -->
        <section class="sm-cod-guide">

            <div class="sm-cod-guide-icon">
                ◆
            </div>

            <div class="sm-cod-guide-content">

                <strong>
                    Panduan COD Aman SecondMove
                    <span style="font-size:9px;">Wajib Dibaca</span>
                </strong>

                <p>
                    Selalu janjian di tempat terang &amp; ramai
                    (gerbang kampus, kantin, minimarket).
                    Cek kondisi barang sepuasnya sebelum bayar tunai!
                </p>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="sm-orders-footer">

            <div class="sm-orders-footer-left">
                <span>♧</span>
                <span>
                    Transaksi Terproteksi &amp; COD Aman Kampus
                </span>
            </div>

            <div class="sm-orders-footer-right">
                <span>●</span>
                <span>
                    100% Bebas Biaya Admin Penjual
                </span>
            </div>

        </footer>

    </div>

</main>

<?php require __DIR__ . '/../../shared/footer.php'; ?>
