
<?php
/**
 * Prompt AI:
 * Perbaiki tampilan halaman Detail Pesanan SecondMove agar mengikuti referensi:
 * tipografi ringkas dan konsisten, layout dua kolom, detail produk/transaksi,
 * informasi COD, peta kecil sekitar Universitas Merdeka Malang, dan WhatsApp.
 */

if (!isset($order) || !is_array($order)) {
    http_response_code(404);
    exit('Data pesanan tidak ditemukan.');
}

$pageTitle = 'Detail Pesanan';

$money = static function ($value): string {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
};

$statusLabels = [
    'pending'   => 'Menunggu Ketemuan / COD',
    'approved'  => 'Pesanan Disetujui',
    'completed' => 'Transaksi Selesai',
    'cancelled' => 'Transaksi Dibatalkan',
];

$conditionLabels = [
    'new'      => 'Baru',
    'like_new' => 'Seperti Baru',
    'good'     => 'Baik',
    'fair'     => 'Ada Minus',
];

$orderDate = !empty($order['ordered_at']) ? strtotime($order['ordered_at']) : time();
$orderDate = $orderDate ?: time();
$orderId = (int) ($order['order_id'] ?? 0);
$invoice = 'INV-SM/' . date('Y', $orderDate) . '/' . str_pad((string) $orderId, 4, '0', STR_PAD_LEFT);

$otherName = $isBuyer
    ? ($order['seller_name'] ?? 'Penjual')
    : ($order['buyer_name'] ?? 'Pembeli');

$otherPhone = $isBuyer
    ? ($order['seller_whatsapp'] ?? '')
    : ($order['buyer_whatsapp'] ?? '');

$codLocation = trim((string) ($order['cod_location'] ?? ''));

if ($codLocation === '') {
    $codLocation = 'Titik COD kampus - sepakati dengan penjual';
}

$imagePath = trim((string) ($order['main_image'] ?? ''));
$imageUrl = '';

if ($imagePath !== '') {
    if (preg_match('~^https?://~i', $imagePath)) {
        $imageUrl = $imagePath;
    } else {
        $imagePath = ltrim(str_replace('\\', '/', $imagePath), '/');

        if (strpos($imagePath, 'public/') === 0) {
            $imagePath = substr($imagePath, 7);
        }

        if (strpos($imagePath, 'assets/') === 0) {
            $imageUrl = url($imagePath);
        } elseif (strpos($imagePath, 'uploads/') === 0) {
            $imageUrl = url('assets/' . $imagePath);
        } else {
            $imageUrl = url('assets/uploads/' . $imagePath);
        }
    }
}

$phoneDigits = preg_replace('/\D+/', '', (string) $otherPhone);

if ($phoneDigits !== '' && substr($phoneDigits, 0, 1) === '0') {
    $phoneDigits = '62' . substr($phoneDigits, 1);
}

$quantity = max(1, (int) ($order['quantity'] ?? 1));
$unitPrice = (float) ($order['unit_price'] ?? 0);
$total = $unitPrice * $quantity;
$productName = (string) ($order['product_name'] ?? 'Produk');

$message = 'Halo ' . $otherName . ', saya ingin mengonfirmasi pesanan ' .
    $productName . ' (' . $invoice . '). Apakah kita bisa bertemu untuk COD?';

$waUrl = $phoneDigits !== ''
    ? 'https://wa.me/' . $phoneDigits . '?text=' . rawurlencode($message)
    : '';

// Titik acuan peta default: Universitas Merdeka Malang.
$campusMapQuery = 'Universitas Merdeka Malang, Malang, Jawa Timur';

$mapEmbedUrl = 'https://maps.google.com/maps?q=' .
    rawurlencode($campusMapQuery) .
    '&z=15&output=embed';

$mapTarget = $codLocation === 'Titik COD kampus - sepakati dengan penjual'
    ? $campusMapQuery
    : $codLocation;

$mapUrl = 'https://www.google.com/maps/search/?api=1&query=' .
    rawurlencode($mapTarget);

$initial = strtoupper(substr(trim((string) $otherName), 0, 1));

if ($initial === '') {
    $initial = 'P';
}

require __DIR__ . '/../../shared/header.php';
?>

<style>
/* Prompt AI: Styling detail pesanan ringkas sesuai desain SecondMove. */

.sm-detail-page {
    min-height: 100vh;
    padding: 22px 16px 36px;
    background: #fff0ed;
    color: #302925;
    font-size: 12px;
}

.sm-detail-page * {
    box-sizing: border-box;
}

.sm-detail-wrap {
    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
    padding: 24px;
    background: #fff;
    border: 1px solid #f0e5e1;
    border-radius: 18px;
    box-shadow: 0 8px 28px rgba(83, 48, 38, .06);
}

.sm-detail-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
    color: #8b6d63;
    text-decoration: none;
    font-size: 11px;
}

.sm-detail-back:hover {
    color: #c74630;
}

.sm-detail-heading {
    margin-bottom: 18px;
}

.sm-detail-heading h1 {
    margin: 0 0 5px;
    color: #302925;
    font-size: 22px;
    line-height: 1.25;
    font-weight: 800;
}

.sm-detail-heading p {
    margin: 0;
    color: #8b7770;
    font-size: 11px;
}

.sm-detail-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.7fr) minmax(260px, .85fr);
    gap: 16px;
    align-items: start;
}

.sm-detail-main,
.sm-detail-side {
    display: flex;
    flex-direction: column;
    gap: 13px;
    min-width: 0;
}

.sm-detail-card {
    min-width: 0;
    padding: 15px;
    border: 1px solid #f1eae7;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 4px 15px rgba(60, 40, 30, .035);
}

.sm-detail-status {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 14px;
    border-radius: 12px;
    background: linear-gradient(110deg, #fbefec, #f6dfda);
}

.sm-detail-status-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.sm-detail-status-icon {
    display: flex;
    width: 36px;
    height: 36px;
    flex: 0 0 36px;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #b63d27;
    color: #fff;
    font-size: 17px;
}

.sm-detail-status strong {
    display: block;
    font-size: 12px;
    line-height: 1.4;
}

.sm-detail-status small {
    display: block;
    margin-top: 3px;
    color: #8d7770;
    font-size: 10px;
}

.sm-detail-status-pill {
    flex: 0 0 auto;
    padding: 7px 10px;
    border-radius: 20px;
    background: #c74630;
    color: #fff;
    font-size: 9px;
    font-weight: 750;
    text-align: center;
}

.sm-detail-section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin: 0 0 11px;
    color: #302925;
    font-size: 13px;
    font-weight: 800;
}

.sm-detail-section-title small {
    color: #8d7770;
    font-size: 9px;
    font-weight: 500;
}

.sm-detail-product {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 11px;
    border-radius: 10px;
    background: #faf8f7;
}

.sm-detail-product-image {
    width: 118px;
    height: 108px;
    flex: 0 0 118px;
    overflow: hidden;
    border-radius: 9px;
    background: #f1eae7;
}

.sm-detail-product-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sm-detail-no-image {
    display: flex;
    width: 100%;
    height: 100%;
    align-items: center;
    justify-content: center;
    padding: 10px;
    color: #9a847c;
    font-size: 10px;
    text-align: center;
}

.sm-detail-tags {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
    margin-bottom: 6px;
}

.sm-detail-tag {
    padding: 4px 7px;
    border-radius: 6px;
    background: #eee8e5;
    color: #78665f;
    font-size: 9px;
}

.sm-detail-product h2 {
    margin: 0 0 5px;
    font-size: 14px;
    line-height: 1.4;
    font-weight: 800;
}

.sm-detail-product p {
    margin: 0 0 6px;
    color: #8a7770;
    font-size: 10px;
}

.sm-detail-price {
    color: #c74630;
    font-size: 20px;
    line-height: 1.3;
    font-weight: 850;
}

.sm-detail-person {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.sm-detail-avatar {
    display: flex;
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #f8ded7;
    color: #bd422d;
    font-weight: 800;
    font-size: 14px;
}

.sm-detail-person strong {
    display: block;
    font-size: 12px;
}

.sm-detail-person small {
    display: block;
    margin-top: 3px;
    color: #89766f;
    font-size: 10px;
}

.sm-detail-person a {
    margin-left: auto;
    color: #927e76;
    text-decoration: none;
    font-size: 10px;
}

.sm-detail-location-label {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    margin: 13px 0 6px;
    color: #bd432f;
    font-size: 10px;
    font-weight: 800;
}

.sm-detail-location {
    padding: 10px;
    border-radius: 9px;
    background: #faf7f6;
}

.sm-detail-location strong {
    display: block;
    font-size: 11px;
}

.sm-detail-location p {
    margin: 4px 0 0;
    color: #8a7770;
    font-size: 10px;
    line-height: 1.5;
}

/* Peta dibuat kecil agar proporsional dengan kartu detail COD. */
.sm-detail-map-frame {
    display: block;
    width: 100%;
    height: 180px;
    margin-top: 10px;
    border: 0;
    border-radius: 8px;
    background: #edf3ef;
}

.sm-detail-map {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 34px;
    margin-top: 8px;
    border-radius: 8px;
    background: #e8f3ee;
    color: #25734f;
    text-decoration: none;
    font-size: 10px;
    font-weight: 750;
}

.sm-detail-map:hover {
    background: #dceee5;
    color: #1e6243;
}

.sm-detail-side h3 {
    margin: 0 0 12px;
    font-size: 12px;
    font-weight: 800;
}

.sm-detail-price-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin: 9px 0;
    color: #79675f;
    font-size: 10px;
}

.sm-detail-price-row strong {
    color: #342d29;
    font-size: 10px;
    text-align: right;
}

.sm-detail-total {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #eee5e1;
}

.sm-detail-total strong {
    color: #c74630;
    font-size: 19px;
}

.sm-detail-total small {
    color: #8b7770;
    font-size: 9px;
}

.sm-detail-tip {
    background: #fbf2ef;
}

.sm-detail-tip p {
    margin: 0;
    color: #806e66;
    font-size: 10px;
    line-height: 1.6;
}

.sm-detail-wa {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    border-radius: 22px;
    background: #20c968;
    color: #fff;
    text-decoration: none;
    font-size: 10px;
    font-weight: 800;
}

.sm-detail-wa:hover {
    background: #18b65a;
    color: #fff;
}

.sm-detail-community {
    display: flex;
    align-items: center;
    gap: 9px;
}

.sm-detail-community-icon {
    display: flex;
    width: 33px;
    height: 33px;
    flex: 0 0 33px;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #e1f2f5;
    color: #08758a;
    font-size: 10px;
    font-weight: 800;
}

.sm-detail-community strong {
    display: block;
    font-size: 10px;
}

.sm-detail-community small {
    display: block;
    margin-top: 3px;
    color: #89766f;
    font-size: 9px;
}

.sm-detail-draft p {
    margin: 0 0 9px;
    color: #89766f;
    font-size: 10px;
    line-height: 1.5;
}

.sm-detail-message {
    padding: 11px;
    border-radius: 9px;
    background: #f7f5f4;
    color: #655650;
    font-size: 10px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.sm-detail-copy {
    margin-top: 8px;
    padding: 7px 11px;
    border: 0;
    border-radius: 16px;
    background: #e9e6e4;
    color: #554943;
    font-size: 10px;
    cursor: pointer;
}

.sm-detail-copy:hover {
    background: #ded9d6;
}

.sm-detail-footer {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-top: 18px;
    padding-top: 13px;
    border-top: 1px solid #f0e5e1;
    color: #8b7770;
    font-size: 9px;
}

.sm-detail-alert {
    padding: 11px;
    border-radius: 9px;
    background: #fff4e5;
    color: #865d22;
    font-size: 10px;
}

@media (max-width: 780px) {
    .sm-detail-wrap {
        padding: 18px 13px;
    }

    .sm-detail-grid {
        grid-template-columns: 1fr;
    }

    .sm-detail-status {
        align-items: flex-start;
        flex-direction: column;
    }

    .sm-detail-status-pill {
        align-self: flex-start;
    }
}

@media (max-width: 520px) {
    .sm-detail-page {
        padding: 12px 8px 24px;
    }

    .sm-detail-wrap {
        padding: 15px 11px;
        border-radius: 13px;
    }

    .sm-detail-heading h1 {
        font-size: 19px;
    }

    .sm-detail-product {
        align-items: flex-start;
        flex-direction: column;
    }

    .sm-detail-product-image {
        width: 100%;
        height: 180px;
        flex-basis: auto;
    }

    .sm-detail-person {
        flex-wrap: wrap;
    }

    .sm-detail-person a {
        width: 100%;
        margin-left: 48px;
    }

    .sm-detail-map-frame {
        height: 155px;
    }

    .sm-detail-footer {
        flex-direction: column;
        gap: 7px;
    }
}
</style>

<div class="sm-detail-page">
    <main class="sm-detail-wrap">

        <a
            class="sm-detail-back"
            href="<?= e(url('index.php?page=orders&role=' . ($isBuyer ? 'buyer' : 'seller'))) ?>"
        >
            ← Kembali ke Daftar Pesanan
            <span>•</span>
            SECONDMOVE / Detail Pesanan
        </a>

        <header class="sm-detail-heading">
            <h1>Detail Pesanan</h1>
            <p>
                Pantau jadwal ketemuan COD dan koordinasi langsung
                dengan <?= $isBuyer ? 'penjual' : 'pembeli' ?>.
            </p>
        </header>

        <div class="sm-detail-grid">

            <div class="sm-detail-main">

                <!-- STATUS PESANAN -->
                <section class="sm-detail-status">

                    <div class="sm-detail-status-left">
                        <div class="sm-detail-status-icon">◇</div>

                        <div>
                            <strong>
                                <?= e($statusLabels[$order['order_status']] ?? 'Status Pesanan') ?>
                            </strong>

                            <small>
                                <?= e($invoice) ?>
                                •
                                <?= e(date('d M Y, H:i', $orderDate)) ?> WIB
                            </small>
                        </div>
                    </div>

                    <span class="sm-detail-status-pill">
                        ◷
                        <?php if (!empty($order['cod_datetime'])): ?>
                            Janji temu:
                            <?= e(date('d M H:i', strtotime($order['cod_datetime']))) ?>
                            WIB
                        <?php else: ?>
                            Jadwal temu: Menunggu kesepakatan
                        <?php endif; ?>
                    </span>

                </section>

                <!-- BARANG YANG DIPESAN -->
                <section class="sm-detail-card">

                    <h2 class="sm-detail-section-title">
                        Barang yang Dipesan
                        <small><?= $quantity ?> Barang</small>
                    </h2>

                    <div class="sm-detail-product">

                        <div class="sm-detail-product-image">

                            <?php if ($imageUrl !== ''): ?>

                                <img
                                    src="<?= e($imageUrl) ?>"
                                    alt="<?= e($productName) ?>"
                                    onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                >

                                <div
                                    class="sm-detail-no-image"
                                    style="display:none;"
                                >
                                    Foto produk tidak tersedia
                                </div>

                            <?php else: ?>

                                <div class="sm-detail-no-image">
                                    Foto produk tidak tersedia
                                </div>

                            <?php endif; ?>

                        </div>

                        <div>

                            <div class="sm-detail-tags">
                                <span class="sm-detail-tag">
                                    Kondisi:
                                    <?= e($conditionLabels[$order['item_condition']] ?? 'Baik') ?>
                                </span>

                                <span class="sm-detail-tag">
                                    <?= e($order['category_name'] ?? 'Lainnya') ?>
                                </span>
                            </div>

                            <h2><?= e($productName) ?></h2>

                            <p>
                                Jumlah:
                                <?= $quantity ?> barang
                            </p>

                            <div class="sm-detail-price">
                                <?= e($money($total)) ?>
                            </div>

                        </div>

                    </div>

                </section>

                <!-- PENJUAL / PEMBELI DAN LOKASI COD -->
                <section class="sm-detail-card">

                    <div class="sm-detail-person">

                        <div class="sm-detail-avatar">
                            <?= e($initial) ?>
                        </div>

                        <div>
                            <strong><?= e($otherName) ?></strong>

                            <small>
                                <?= $isBuyer ? 'Penjual' : 'Pembeli' ?>
                                • Pengguna SecondMove
                            </small>
                        </div>

                        <?php if ($otherPhone !== ''): ?>
                            <a href="tel:<?= e($otherPhone) ?>">
                                Kontak: <?= e($otherPhone) ?>
                            </a>
                        <?php endif; ?>

                    </div>

                    <div class="sm-detail-location-label">
                        <span>♧ LOKASI KETEMUAN (COD)</span>
                        <span>△ Sesuai kesepakatan</span>
                    </div>

                    <div class="sm-detail-location">

                        <strong><?= e($codLocation) ?></strong>

                        <p>
                            Lokasi pertemuan COD. Pastikan bertemu di tempat
                            umum yang aman dan ramai.
                        </p>

                        <iframe
                            class="sm-detail-map-frame"
                            src="<?= e($mapEmbedUrl) ?>"
                            title="Peta sekitar Universitas Merdeka Malang"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>

                        <a
                            class="sm-detail-map"
                            href="<?= e($mapUrl) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            ↗ Buka Google Maps
                        </a>

                    </div>

                </section>

                <!-- DRAFT PESAN WHATSAPP -->
                <section class="sm-detail-card sm-detail-draft">

                    <h2 class="sm-detail-section-title">
                        ▣ Draft Pesan Otomatis WhatsApp
                        <small>Siap Dikirim</small>
                    </h2>

                    <p>
                        Pesan ini disiapkan agar komunikasi COD lebih praktis
                        dan jelas tanpa perlu mengetik ulang.
                    </p>

                    <div
                        class="sm-detail-message"
                        id="smOrderMessage"
                    >
                        <?= e($message) ?>
                    </div>

                    <button
                        type="button"
                        class="sm-detail-copy"
                        onclick="copyOrderMessage()"
                    >
                        ▣ Salin Pesan
                    </button>

                </section>

            </div>

            <!-- SIDEBAR RINCIAN TRANSAKSI -->
            <aside class="sm-detail-side">

                <section class="sm-detail-card">

                    <h3>Rincian Transaksi</h3>

                    <div class="sm-detail-price-row">
                        <span>Harga Barang</span>
                        <strong><?= e($money($total)) ?></strong>
                    </div>

                    <div class="sm-detail-price-row">
                        <span>Biaya Layanan Admin</span>
                        <strong>Rp 0</strong>
                    </div>

                    <div class="sm-detail-price-row">
                        <span>Metode Transaksi</span>
                        <strong>
                            <?= e(
                                ($order['payment_method'] ?? 'cash') === 'non_cash'
                                    ? 'Non-Tunai'
                                    : 'Bayar di Tempat (COD)'
                            ) ?>
                        </strong>
                    </div>

                    <div class="sm-detail-price-row sm-detail-total">
                        <span>
                            Total Pembayaran
                            <br>
                            <small>Bayar saat pertemuan</small>
                        </span>

                        <strong><?= e($money($total)) ?></strong>
                    </div>

                </section>

                <section class="sm-detail-card sm-detail-tip">

                    <h3>⬟ Tips Aman</h3>

                    <p>
                        Cek fisik barang dan kondisi barang sebelum membayar.
                        Hindari transfer uang muka (DP) sebelum bertemu
                        langsung dengan penjual.
                    </p>

                </section>

                <?php if ($waUrl !== ''): ?>

                    <a
                        class="sm-detail-wa"
                        href="<?= e($waUrl) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        ▣ Hubungi via WhatsApp
                    </a>

                <?php else: ?>

                    <div class="sm-detail-alert">
                        Nomor WhatsApp pihak transaksi belum tersedia.
                    </div>

                <?php endif; ?>

                <section class="sm-detail-card">

                    <div class="sm-detail-community">

                        <div class="sm-detail-community-icon">
                            SM
                        </div>

                        <div>
                            <strong>Komunitas Mahasiswa SecondMove</strong>

                            <small>
                                Transaksi aman sesama pengguna
                            </small>
                        </div>

                    </div>

                </section>

            </aside>

        </div>

        <footer class="sm-detail-footer">
            <span>♧ Transaksi Terproteksi &amp; COD Aman Kampus</span>
            <span>● 100% Bebas Biaya Admin Penjual</span>
        </footer>

    </main>
</div>

<script>
function copyOrderMessage() {
    const messageElement = document.getElementById('smOrderMessage');

    if (!messageElement) {
        alert('Pesan tidak ditemukan.');
        return;
    }

    const text = messageElement.innerText.trim();

    if (!text) {
        alert('Pesan masih kosong.');
        return;
    }

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text)
            .then(function () {
                alert('Pesan berhasil disalin.');
            })
            .catch(function () {
                fallbackCopyOrderMessage(text);
            });

        return;
    }

    fallbackCopyOrderMessage(text);
}

function fallbackCopyOrderMessage(text) {
    const textarea = document.createElement('textarea');

    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';

    document.body.appendChild(textarea);
    textarea.select();

    try {
        document.execCommand('copy');
        alert('Pesan berhasil disalin.');
    } catch (error) {
        alert('Gagal menyalin pesan. Silakan salin secara manual.');
    }

    textarea.remove();
}
</script>

<?php require __DIR__ . '/../../shared/footer.php'; ?>
