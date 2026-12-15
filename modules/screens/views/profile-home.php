
<?php
/**
 * Prompt AI:
 * Buat halaman Kelola Akun & Profil Saya SecondMove berdasarkan referensi
 * Figma. Menampilkan identitas pengguna, alamat, statistik produk,
 * statistik transaksi, menu edit profil, produk saya, dan logout.
 * Menggunakan PHP Native, PDO, dan database MySQL yang sudah tersedia.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user']['user_id'])) {
    header('Location: ' . url('index.php?page=login'));
    exit;
}

$userId = (int) $_SESSION['user']['user_id'];

$pageTitle = 'Kelola Profil';

$profile = $_SESSION['user'];
$profileName = trim((string) ($profile['full_name'] ?? 'Pengguna'));
$profileEmail = (string) ($profile['email'] ?? '');
$profileWhatsapp = (string) ($profile['whatsapp_number'] ?? '');
$profileAddress = '';
$accountStatus = (string) ($profile['account_status'] ?? 'active');

$activeProducts = 0;
$soldProducts = 0;
$completedOrders = 0;
$cancelledOrders = 0;
$successRate = 0;

$initial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($profileName, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($profileName, 0, 1));

try {
    if (!isset($pdo) || !$pdo instanceof PDO) {
        throw new RuntimeException('Koneksi database tidak tersedia.');
    }

    // Ambil identitas terbaru pengguna.
    $userStmt = $pdo->prepare("
        SELECT full_name, email, whatsapp_number, account_status
        FROM users
        WHERE user_id = :user_id
        LIMIT 1
    ");

    $userStmt->execute([
        'user_id' => $userId
    ]);

    $userData = $userStmt->fetch(PDO::FETCH_ASSOC);

    if (!$userData) {
        http_response_code(404);
        exit('Data pengguna tidak ditemukan.');
    }

    $profileName = trim((string) $userData['full_name']);
    $profileEmail = (string) $userData['email'];
    $profileWhatsapp = (string) ($userData['whatsapp_number'] ?? '');
    $accountStatus = (string) $userData['account_status'];

    // Periksa apakah kolom address tersedia di tabel users.
    $addressColumn = $pdo->query("
        SHOW COLUMNS FROM users LIKE 'address'
    ")->fetch(PDO::FETCH_ASSOC);

    if ($addressColumn) {
        $addressStmt = $pdo->prepare("
            SELECT address
            FROM users
            WHERE user_id = :user_id
            LIMIT 1
        ");

        $addressStmt->execute([
            'user_id' => $userId
        ]);

        $profileAddress = trim((string) ($addressStmt->fetchColumn() ?: ''));
    }

    // Statistik produk milik pengguna.
    $productStmt = $pdo->prepare("
        SELECT
            SUM(CASE WHEN product_status = 'available' THEN 1 ELSE 0 END)
                AS active_products,
            SUM(CASE WHEN product_status = 'sold' THEN 1 ELSE 0 END)
                AS sold_products
        FROM products
        WHERE seller_id = :seller_id
    ");

    $productStmt->execute([
        'seller_id' => $userId
    ]);

    $productStats = $productStmt->fetch(PDO::FETCH_ASSOC);

    $activeProducts = (int) ($productStats['active_products'] ?? 0);
    $soldProducts = (int) ($productStats['sold_products'] ?? 0);

    // Statistik transaksi COD yang telah selesai atau dibatalkan.
    $orderStmt = $pdo->prepare("
        SELECT
            SUM(CASE WHEN order_status = 'completed' THEN 1 ELSE 0 END)
                AS completed_orders,
            SUM(CASE WHEN order_status = 'cancelled' THEN 1 ELSE 0 END)
                AS cancelled_orders
        FROM orders
        WHERE buyer_id = :buyer_id
           OR seller_id = :seller_id
    ");

    $orderStmt->execute([
        'buyer_id' => $userId,
        'seller_id' => $userId
    ]);

    $orderStats = $orderStmt->fetch(PDO::FETCH_ASSOC);

    $completedOrders = (int) ($orderStats['completed_orders'] ?? 0);
    $cancelledOrders = (int) ($orderStats['cancelled_orders'] ?? 0);

    $totalEvaluatedOrders = $completedOrders + $cancelledOrders;

    if ($totalEvaluatedOrders > 0) {
        $successRate = (int) round(
            ($completedOrders / $totalEvaluatedOrders) * 100
        );
    }

    // Sinkronkan identitas dengan session.
    $_SESSION['user']['full_name'] = $profileName;
    $_SESSION['user']['email'] = $profileEmail;
    $_SESSION['user']['whatsapp_number'] = $profileWhatsapp;

} catch (Throwable $exception) {
    error_log('Profile home error: ' . $exception->getMessage());
}

$flash = function_exists('get_flash') ? get_flash() : null;

require __DIR__ . '/../../shared/header.php';
?>

<style>
/* Prompt AI: Desain dashboard profil SecondMove sesuai referensi. */

.sm-profile-home {
    min-height: calc(100vh - 78px);
    padding: 18px 16px 28px;
    background: #fff0ed;
    color: #292522;
    font-size: 11px;
}

.sm-profile-home * {
    box-sizing: border-box;
}

.sm-profile-home a {
    text-decoration: none;
}

.sm-profile-container {
    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
    padding: 20px;
    background: #fff;
    border: 1px solid #f0e5e1;
    border-radius: 13px;
    box-shadow: 0 5px 18px rgba(60, 40, 30, .04);
}

.sm-profile-breadcrumb {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 20px;
    color: #8c756c;
    font-size: 10px;
}

.sm-profile-breadcrumb a {
    color: #8c756c;
}

.sm-profile-breadcrumb a:hover {
    color: #cf472e;
}

.sm-profile-page-title {
    margin-bottom: 16px;
}

.sm-profile-page-title h1 {
    margin: 0 0 4px;
    color: #292522;
    font-size: 21px;
    font-weight: 800;
}

.sm-profile-page-title p {
    margin: 0;
    color: #8a7770;
    font-size: 10px;
}

.sm-profile-layout {
    display: grid;
    grid-template-columns: minmax(0, .86fr) minmax(0, 1.3fr);
    gap: 20px;
    align-items: start;
}

/* KARTU IDENTITAS */

.sm-profile-identity-card {
    padding: 16px;
    border: 1px solid #f0e9e6;
    border-radius: 12px;
    background: linear-gradient(145deg, #faf8f7, #fff);
    text-align: center;
}

.sm-profile-avatar-large {
    display: flex;
    width: 78px;
    height: 78px;
    margin: 0 auto 9px;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 3px solid #f4d7ce;
    border-radius: 50%;
    background: #f8dfd8;
    color: #c74630;
    font-size: 29px;
    font-weight: 850;
}

.sm-profile-avatar-large img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sm-profile-identity-card h2 {
    margin: 0 0 5px;
    font-size: 15px;
    font-weight: 800;
}

.sm-profile-student {
    display: inline-block;
    padding: 4px 9px;
    border-radius: 20px;
    background: #e3f3f7;
    color: #08758a;
    font-size: 9px;
    font-weight: 700;
}

.sm-profile-address {
    margin-top: 13px;
    padding: 10px;
    border: 1px solid #f0e9e6;
    border-radius: 8px;
    background: #fff;
    text-align: left;
}

.sm-profile-address strong {
    display: block;
    margin-bottom: 3px;
    font-size: 10px;
}

.sm-profile-address p {
    margin: 0;
    color: #8a7770;
    font-size: 9px;
    line-height: 1.5;
}

/* STATISTIK */

.sm-profile-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 7px;
    margin-top: 10px;
}

.sm-profile-stat {
    min-height: 82px;
    padding: 10px 5px;
    border-radius: 9px;
    background: #f7f4f3;
    text-align: center;
}

.sm-profile-stat strong {
    display: block;
    margin-bottom: 4px;
    color: #bd432e;
    font-size: 21px;
    line-height: 1;
    font-weight: 850;
}

.sm-profile-stat:nth-child(2) strong {
    color: #07849c;
}

.sm-profile-stat:nth-child(3) strong {
    color: #292522;
}

.sm-profile-stat span {
    display: block;
    color: #74635c;
    font-size: 9px;
}

.sm-profile-stat small {
    display: inline-block;
    margin-top: 6px;
    padding: 3px 6px;
    border-radius: 5px;
    background: #ffe2d9;
    color: #bc452f;
    font-size: 8px;
}

/* BANNER */

.sm-profile-banner {
    position: relative;
    margin-top: 11px;
    padding: 15px;
    overflow: hidden;
    border-radius: 9px;
    background: linear-gradient(125deg, #08748a, #07566c);
    color: #fff;
}

.sm-profile-banner h3 {
    margin: 0 0 6px;
    font-size: 11px;
    font-weight: 800;
}

.sm-profile-banner p {
    max-width: 260px;
    margin: 0;
    color: #e4f3f5;
    font-size: 9px;
    line-height: 1.6;
}

/* MENU KANAN */

.sm-profile-menu-title {
    margin: 0 0 12px;
    color: #292522;
    font-size: 18px;
    font-weight: 800;
}

.sm-profile-menu-subtitle {
    margin: 0 0 13px;
    color: #8b7770;
    font-size: 10px;
}

.sm-profile-menu-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.sm-profile-menu-item {
    display: flex;
    min-height: 62px;
    align-items: center;
    gap: 11px;
    padding: 10px 12px;
    border: 1px solid #f0e9e6;
    border-radius: 9px;
    background: #f8f6f5;
    color: #302925;
    transition: .2s ease;
}

.sm-profile-menu-item:hover {
    border-color: #f2c5b9;
    background: #fff3ef;
    transform: translateY(-1px);
}

.sm-profile-menu-icon {
    display: flex;
    width: 36px;
    height: 36px;
    flex: 0 0 36px;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #ffded5;
    color: #c74630;
    font-size: 15px;
}

.sm-profile-menu-content {
    flex: 1;
    min-width: 0;
}

.sm-profile-menu-content strong {
    display: block;
    margin-bottom: 4px;
    font-size: 11px;
    font-weight: 800;
}

.sm-profile-menu-content small {
    display: block;
    color: #8b7770;
    font-size: 9px;
}

.sm-profile-menu-arrow {
    display: flex;
    width: 25px;
    height: 25px;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fff;
    color: #8d7770;
    font-size: 12px;
}

.sm-profile-product-count {
    padding: 5px 9px;
    border-radius: 20px;
    background: #f6e3df;
    color: #b94430;
    font-size: 9px;
    font-weight: 750;
}

.sm-profile-logout-item {
    background: #fff0ed;
    border-color: #f6dcd5;
}

.sm-profile-logout-item .sm-profile-menu-icon {
    background: #fff;
}

/* FLASH */

.sm-profile-alert {
    margin-bottom: 12px;
    padding: 10px 12px;
    border-radius: 7px;
    background: #e7f6ed;
    color: #187444;
    font-size: 10px;
}

.sm-profile-alert.error {
    background: #fff0ed;
    color: #c74630;
}

/* FOOTER */

.sm-profile-home-footer {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-top: 20px;
    padding-top: 13px;
    border-top: 1px solid #f0e5e1;
    color: #8b7770;
    font-size: 9px;
}

@media (max-width: 760px) {
    .sm-profile-layout {
        grid-template-columns: 1fr;
    }

    .sm-profile-menu-title {
        font-size: 17px;
    }
}

@media (max-width: 480px) {
    .sm-profile-home {
        padding: 12px 8px 20px;
    }

    .sm-profile-container {
        padding: 13px;
    }

    .sm-profile-page-title h1 {
        font-size: 19px;
    }

    .sm-profile-stats {
        gap: 5px;
    }

    .sm-profile-stat {
        min-height: 75px;
        padding: 9px 3px;
    }

    .sm-profile-stat strong {
        font-size: 18px;
    }

    .sm-profile-home-footer {
        flex-direction: column;
    }
}
</style>

<div class="sm-profile-home">

    <main class="sm-profile-container">

        <div class="sm-profile-breadcrumb">
            <a href="<?= e(url('index.php?page=beranda')) ?>">
                ← Kembali ke Beranda
            </a>
            <span>•</span>
            <strong>Kelola Profil</strong>
        </div>

        <?php if (!empty($flash)): ?>
            <div class="sm-profile-alert">
                <?= e(is_array($flash) ? ($flash['message'] ?? '') : $flash) ?>
            </div>
        <?php endif; ?>

        <div class="sm-profile-layout">

            <!-- KOLOM KIRI -->
            <section>

                <div class="sm-profile-identity-card">

                    <div class="sm-profile-avatar-large">
                        <?= e($initial) ?>
                    </div>

                    <h2><?= e($profileName) ?></h2>

                    <span class="sm-profile-student">
                        ● Pengguna SecondMove
                    </span>

                    <div class="sm-profile-address">

                        <strong>⌖ <?= e(
                            $profileAddress !== ''
                                ? $profileAddress
                                : 'Alamat belum ditambahkan'
                        ) ?></strong>

                        <p>
                            <?= $profileAddress !== ''
                                ? 'Alamat domisili pengguna SecondMove.'
                                : 'Tambahkan alamat kos melalui menu Edit Profil.' ?>
                        </p>

                    </div>

                </div>

                <div class="sm-profile-stats">

                    <div class="sm-profile-stat">
                        <strong><?= $activeProducts ?></strong>
                        <span>Barang Aktif</span>
                        <small>Siap COD</small>
                    </div>

                    <div class="sm-profile-stat">
                        <strong><?= $soldProducts ?></strong>
                        <span>Barang Terjual</span>
                        <small>Pre-loved</small>
                    </div>

                    <div class="sm-profile-stat">
                        <strong>
                            <?= $completedOrders + $cancelledOrders > 0
                                ? $successRate . '%'
                                : '-' ?>
                        </strong>
                        <span>Sukses COD</span>
                        <small>Anti Tipu</small>
                    </div>

                </div>

                <div class="sm-profile-banner">

                    <h3>♧ Kurangi Sampah & Barang Jadi Uang!</h3>

                    <p>
                        Barang bekasmu adalah harta karun adik tingkat
                        kosan berikutnya.

                        <br>

                        Transaksi sirkular lebih hemat dan bersahabat.
                        ✨
                    </p>

                </div>

            </section>

            <!-- KOLOM KANAN -->
            <section>

                <h1 class="sm-profile-menu-title">
                    Kelola Akun & Profil Saya
                </h1>

                <p class="sm-profile-menu-subtitle">
                    Atur informasi akun dan kelola aktivitas SecondMove.
                </p>

                <div class="sm-profile-menu-list">

                    <!-- EDIT PROFIL -->
                    <a
                        href="<?= e(url('index.php?page=profile-edit')) ?>"
                        class="sm-profile-menu-item"
                    >

                        <span class="sm-profile-menu-icon">
                            ♧
                        </span>

                        <span class="sm-profile-menu-content">
                            <strong>Edit Profil</strong>
                            <small>
                                Ubah Nama, No WhatsApp, & Alamat Kos
                            </small>
                        </span>

                        <span class="sm-profile-menu-arrow">
                            ›
                        </span>

                    </a>

                    <!-- PRODUK SAYA -->
                    <a
                        href="<?= e(url('index.php?page=my-products')) ?>"
                        class="sm-profile-menu-item"
                    >

                        <span class="sm-profile-menu-icon">
                            ▣
                        </span>

                        <span class="sm-profile-menu-content">
                            <strong>
                                Produk Saya
                                <span style="color:#c74630;">
                                    <?= $activeProducts ?>
                                </span>
                            </strong>

                            <small>
                                <?= $activeProducts ?> barang aktif
                                • Kelola, Edit, & Hapus
                            </small>
                        </span>

                        <span class="sm-profile-menu-arrow">
                            ›
                        </span>

                    </a>

                    <!-- LOGOUT -->
                    <a
                        href="<?= e(url('index.php?page=logout')) ?>"
                        class="sm-profile-menu-item sm-profile-logout-item"
                        onclick="return confirm('Apakah Anda yakin ingin keluar dari akun?')"
                    >

                        <span class="sm-profile-menu-icon">
                            ⇥
                        </span>

                        <span class="sm-profile-menu-content">
                            <strong>Keluar</strong>
                            <small>
                                Keluar dari akun <?= e($profileName) ?>
                                di perangkat ini
                            </small>
                        </span>

                        <span class="sm-profile-menu-arrow">
                            ›
                        </span>

                    </a>

                </div>

            </section>

        </div>

        <footer class="sm-profile-home-footer">

            <span>
                ♧ Transaksi Terproteksi &amp; COD Aman Kampus
            </span>

            <span>
                ● 100% Bebas Biaya Admin Penjual
            </span>

        </footer>

    </main>

</div>

<?php require __DIR__ . '/../../shared/footer.php'; ?>
