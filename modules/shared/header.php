
<?php
/**
 * Prompt AI:
 * Perbaiki seluruh header SecondMove agar proporsional, responsif, dan
 * sesuai referensi desain. Dropdown profil mengambil identitas, alamat,
 * WhatsApp, dan jumlah produk aktif dari database. Pertahankan navigasi,
 * akses admin, serta tombol login dan registrasi.
 */

$pageTitle = $pageTitle ?? 'SecondMove';
$currentUser = $_SESSION['user'] ?? null;
$activePage = $_GET['page'] ?? 'beranda';

$isUser = is_array($currentUser) && ($currentUser['role'] ?? '') === 'user';
$isAdmin = is_array($currentUser) && ($currentUser['role'] ?? '') === 'admin';

$userId = (int)($currentUser['user_id'] ?? 0);

$profileName = trim((string)($currentUser['full_name'] ?? 'Pengguna'));
$profileEmail = (string)($currentUser['email'] ?? '');
$profileWhatsapp = (string)($currentUser['whatsapp_number'] ?? '');
$profileAddress = '';

if ($profileName === '') {
    $profileName = 'Pengguna';
}

$initial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($profileName, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($profileName, 0, 1));

$activeProductCount = 0;

/*
 * Ambil data profil terbaru dari database.
 * Tidak mengambil cod_location dari tabel products karena alamat profil
 * disimpan pada users.address.
 */
if ($isUser && $userId > 0 && isset($pdo) && $pdo instanceof PDO) {
    try {
        $profileStmt = $pdo->prepare("
            SELECT
                full_name,
                email,
                whatsapp_number,
                address
            FROM users
            WHERE user_id = :user_id
            LIMIT 1
        ");

        $profileStmt->execute([
            'user_id' => $userId
        ]);

        $profileData = $profileStmt->fetch(PDO::FETCH_ASSOC);

        if ($profileData) {
            $profileName = trim((string)($profileData['full_name'] ?? $profileName));
            $profileEmail = (string)($profileData['email'] ?? $profileEmail);
            $profileWhatsapp = trim((string)($profileData['whatsapp_number'] ?? ''));
            $profileAddress = trim((string)($profileData['address'] ?? ''));

            if ($profileName === '') {
                $profileName = 'Pengguna';
            }

            $initial = function_exists('mb_substr')
                ? mb_strtoupper(mb_substr($profileName, 0, 1, 'UTF-8'), 'UTF-8')
                : strtoupper(substr($profileName, 0, 1));
        }

        $countStmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM products
            WHERE seller_id = :seller_id
              AND product_status = 'available'
        ");

        $countStmt->execute([
            'seller_id' => $userId
        ]);

        $activeProductCount = (int)$countStmt->fetchColumn();

    } catch (Throwable $exception) {
        error_log(
            'SecondMove header profile error: ' . $exception->getMessage()
        );
    }
}

$isHomeActive = $activePage === 'beranda';

$isSearchActive = in_array($activePage, [
    'catalog',
    'search',
    'pencarian',
    'category-all',
    'category-buku',
    'category-electronics',
    'electronics',
    'sort-cheapest',
    'area',
    'fashion'
], true);

$isProductActive = in_array($activePage, [
    'products',
    'product-create',
    'product-edit',
    'my-products',
    'product-detail'
], true);

$isOrderActive = in_array($activePage, [
    'orders',
    'pesanan',
    'order-detail'
], true);

$isChatActive = in_array($activePage, [
    'chat',
    'chat-inbox',
    'chat-seller'
], true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | SecondMove</title>

    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/catalog.css')) ?>">

    <style>
        /* =====================================================
           HEADER UTAMA
        ===================================================== */

        .sm-header,
        .sm-header * {
            box-sizing: border-box;
        }

        .sm-header {
            position: relative;
            z-index: 1000;
            width: 100%;
            min-height: 66px;
            background: #ffffff;
            border-bottom: 1px solid #f0e7e4;
        }

        .sm-header-inner {
            width: 100%;
            max-width: 1600px;
            min-height: 66px;
            margin: 0 auto;
            padding: 0 32px;

            display: grid;
            grid-template-columns: minmax(190px, 1fr) auto minmax(170px, 1fr);
            align-items: center;
            gap: 18px;
        }

        /* =====================================================
           LOGO
        ===================================================== */

        .sm-logo {
            display: inline-flex;
            align-items: center;
            justify-self: start;
            gap: 9px;
            min-width: 0;
            text-decoration: none !important;
        }

        .sm-logo img {
            display: block;
            width: 36px;
            height: 36px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .sm-logo-name {
            color: #cf472e;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.7px;
            white-space: nowrap;
            line-height: 1;
        }

        /* =====================================================
           NAVIGASI
        ===================================================== */

        .sm-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            min-width: 0;
            white-space: nowrap;
        }

        .sm-nav a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            min-height: 44px;
            padding: 8px 16px;

            border-radius: 25px;
            color: #51413d;

            font-size: 14px;
            font-weight: 500;
            text-decoration: none !important;

            transition: background .2s ease, color .2s ease;
        }

        .sm-nav a span {
            font-size: 17px;
            line-height: 1;
        }

        .sm-nav a:hover,
        .sm-nav a.active {
            color: #ffffff;
            background: #cf472e;
        }

        /* =====================================================
           AKUN DAN TOMBOL PROFIL
        ===================================================== */

        .sm-account {
            position: relative;
            display: flex;
            align-items: center;
            justify-self: end;
            min-width: 0;
        }

        .sm-profile-trigger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            min-height: 48px;
            max-width: 220px;
            padding: 5px 13px 5px 6px;

            border: 1px solid #efcfc7;
            border-radius: 30px;
            background: #fff8f6;

            cursor: pointer;
            font: inherit;

            transition: .2s ease;
        }

        .sm-profile-trigger:hover,
        .sm-profile-trigger[aria-expanded="true"] {
            border-color: #df9d8f;
            background: #fff1ed;
        }

        .sm-profile-avatar {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;
            background: #f8ded7;
            color: #bd422d;

            font-size: 16px;
            font-weight: 800;
        }

        .sm-profile-trigger-name {
            max-width: 110px;
            overflow: hidden;

            color: #443936;
            font-size: 14px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sm-profile-chevron {
            color: #887873;
            font-size: 11px;
        }

        /* =====================================================
           DROPDOWN PROFIL
        ===================================================== */

        .sm-profile-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            z-index: 1200;

            width: 430px;
            max-width: calc(100vw - 24px);

            padding: 23px 22px 18px;

            border: 1px solid #f0e4e0;
            border-radius: 22px;
            background: #ffffff;

            box-shadow: 0 16px 42px rgba(55, 32, 25, .15);
        }

        .sm-profile-dropdown[hidden] {
            display: none !important;
        }

        /* Identitas */

        .sm-profile-top {
            display: flex;
            align-items: center;
            gap: 14px;

            padding-bottom: 17px;
            border-bottom: 1px solid #eee7e4;
        }

        .sm-profile-photo {
            position: relative;

            width: 68px;
            height: 68px;
            flex: 0 0 68px;

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;
            border-radius: 50%;

            background: #f8ded7;
            color: #bd422d;

            font-size: 26px;
            font-weight: 800;
        }

        .sm-profile-identity {
            min-width: 0;
            flex: 1;
        }

        .sm-profile-identity h3 {
            margin: 0 0 4px;

            color: #242424;
            font-size: 21px;
            line-height: 1.25;
            font-weight: 750;

            overflow-wrap: anywhere;
        }

        .sm-profile-identity p {
            margin: 0;

            color: #756b68;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .sm-profile-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            margin-top: 7px;
            padding: 6px 11px;

            border-radius: 20px;
            background: #e8f7f1;
            color: #26805f;

            font-size: 12px;
            font-weight: 700;
        }

        /* =====================================================
           INFORMASI PROFIL
        ===================================================== */

        .sm-profile-info {
            display: grid;
            gap: 9px;
            padding: 15px 0;
        }

        .sm-profile-info-row {
            min-height: 60px;

            display: flex;
            align-items: center;
            gap: 11px;

            padding: 10px 12px;

            border-radius: 15px;
            background: #faf8f7;
        }

        .sm-profile-info-icon {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 11px;
            background: #fff0ec;
            color: #bd422d;

            font-size: 19px;
        }

        .sm-profile-info-content {
            min-width: 0;
            flex: 1;
        }

        .sm-profile-info-label {
            display: block;
            margin-bottom: 3px;

            color: #82736e;
            font-size: 12px;
        }

        .sm-profile-info-value {
            display: block;

            color: #262323;
            font-size: 14px;
            font-weight: 650;
            line-height: 1.4;

            overflow-wrap: anywhere;
        }

        .sm-profile-product-row {
            justify-content: space-between;
        }

        .sm-profile-product-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .sm-profile-product-left .sm-profile-info-value {
            font-size: 14px;
        }

        .sm-profile-product-count {
            flex: 0 0 auto;

            padding: 7px 11px;

            border-radius: 20px;
            background: #f6e3df;
            color: #342c29;

            font-size: 12px;
            font-weight: 750;
            white-space: nowrap;
        }

        /* =====================================================
           TOMBOL PROFIL DAN LOGOUT
        ===================================================== */

        .sm-profile-manage {
            width: 100%;
            min-height: 49px;

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;

            margin-top: 3px;

            border-radius: 14px;
            background: #cf472e;
            color: #ffffff !important;

            font-size: 15px;
            font-weight: 700;
            text-decoration: none !important;

            transition: background .2s ease;
        }

        .sm-profile-manage:hover {
            background: #b93824;
        }

        .sm-profile-logout {
            display: flex;
            align-items: center;
            justify-content: center;

            min-height: 43px;
            margin-top: 7px;

            border-radius: 13px;
            color: #cf3828 !important;

            font-size: 14px;
            font-weight: 650;
            text-decoration: none !important;
        }

        .sm-profile-logout:hover {
            background: #fff2ef;
        }

        /* =====================================================
           ADMIN DAN TAMU
        ===================================================== */

        .sm-account-link {
            color: #c9432d;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .sm-account-button {
            padding: 9px 15px;

            border-radius: 24px;
            background: #cf472e;
            color: #ffffff !important;

            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .sm-account-button:hover {
            background: #b73823;
        }

        .sm-admin-links {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        /* =====================================================
           TABLET
        ===================================================== */

        @media (max-width: 1100px) {
            .sm-header-inner {
                padding: 0 20px;
                grid-template-columns: minmax(155px, 1fr) auto minmax(110px, 1fr);
                gap: 8px;
            }

            .sm-logo-name {
                font-size: 20px;
            }

            .sm-logo img {
                width: 33px;
                height: 33px;
            }

            .sm-nav {
                gap: 2px;
            }

            .sm-nav a {
                min-height: 41px;
                padding: 8px 10px;
                font-size: 12px;
                gap: 5px;
            }

            .sm-profile-trigger {
                min-height: 44px;
            }
        }

        /* =====================================================
           MOBILE
        ===================================================== */

        @media (max-width: 760px) {
            .sm-header-inner {
                min-height: 60px;
                padding: 8px 14px;

                grid-template-columns: 1fr auto;
                row-gap: 8px;
            }

            .sm-logo img {
                width: 32px;
                height: 32px;
            }

            .sm-logo-name {
                font-size: 19px;
            }

            .sm-nav {
                grid-column: 1 / -1;
                grid-row: 2;

                justify-content: flex-start;
                width: 100%;

                overflow-x: auto;
                padding-bottom: 3px;
            }

            .sm-nav a {
                min-height: 38px;
                flex-shrink: 0;
                padding: 7px 12px;
                font-size: 12px;
            }

            .sm-profile-trigger {
                min-height: 40px;
                padding: 3px;
            }

            .sm-profile-avatar {
                width: 33px;
                height: 33px;
                flex-basis: 33px;
                font-size: 14px;
            }

            .sm-profile-trigger-name,
            .sm-profile-chevron {
                display: none;
            }

            .sm-profile-dropdown {
                position: fixed;
                top: 115px;
                left: 12px;
                right: 12px;

                width: auto;
                max-width: none;

                max-height: calc(100vh - 130px);
                overflow-y: auto;

                padding: 19px 16px 14px;
                border-radius: 19px;
            }

            .sm-profile-photo {
                width: 59px;
                height: 59px;
                flex-basis: 59px;
                font-size: 23px;
            }

            .sm-profile-identity h3 {
                font-size: 18px;
            }

            .sm-profile-info-value {
                font-size: 13px;
            }

            .sm-profile-manage {
                min-height: 46px;
                font-size: 14px;
            }

            .sm-admin-links {
                gap: 8px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }
        }

        @media (max-width: 380px) {
            .sm-header-inner {
                padding-left: 10px;
                padding-right: 10px;
            }

            .sm-logo-name {
                font-size: 17px;
            }

            .sm-profile-dropdown {
                left: 8px;
                right: 8px;
                padding: 16px 12px;
            }

            .sm-profile-info-row {
                padding: 9px;
            }

            .sm-profile-product-count {
                padding: 6px 8px;
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

<header class="sm-header">
    <div class="sm-header-inner">

        <!-- LOGO -->
        <a
            class="sm-logo"
            href="<?= e(url('index.php?page=beranda')) ?>"
            aria-label="SecondMove Beranda"
        >
            <img
                src="<?= e(url('assets/images/logo-secondmove.png')) ?>"
                alt="Logo SecondMove"
                onerror="this.style.display='none'"
            >

            <span class="sm-logo-name">SecondMove</span>
        </a>

        <!-- NAVIGASI -->
        <?php if (!$isAdmin): ?>
            <nav class="sm-nav" aria-label="Navigasi utama">

                <a
                    class="<?= $isHomeActive ? 'active' : '' ?>"
                    href="<?= e(url('index.php?page=beranda')) ?>"
                >
                    <span aria-hidden="true">⌂</span>
                    Beranda
                </a>

                <a
                    class="<?= $isSearchActive ? 'active' : '' ?>"
                    href="<?= e(url('index.php?page=catalog')) ?>"
                >
                    <span aria-hidden="true">⌕</span>
                    Pencarian
                </a>

                <?php if ($isUser): ?>

                    <a
                        class="<?= $isProductActive ? 'active' : '' ?>"
                        href="<?= e(url('index.php?page=my-products')) ?>"
                    >
                        <span aria-hidden="true">⊕</span>
                        Produk
                    </a>

                    <a
                        class="<?= $isOrderActive ? 'active' : '' ?>"
                        href="<?= e(url('index.php?page=orders')) ?>"
                    >
                        <span aria-hidden="true">▣</span>
                        Pesanan
                    </a>

                <?php endif; ?>

            </nav>
        <?php endif; ?>

        <!-- AREA AKUN -->
        <div class="sm-account">

            <?php if ($isUser): ?>

                <button
                    type="button"
                    class="sm-profile-trigger"
                    id="smProfileTrigger"
                    aria-expanded="false"
                    aria-controls="smProfileDropdown"
                    aria-label="Buka menu profil"
                >
                    <span class="sm-profile-avatar">
                        <?= e($initial) ?>
                    </span>

                    <span class="sm-profile-trigger-name">
                        <?= e($profileName) ?>
                    </span>

                    <span class="sm-profile-chevron" aria-hidden="true">
                        ▼
                    </span>
                </button>

                <!-- DROPDOWN PROFIL -->
                <section
                    class="sm-profile-dropdown"
                    id="smProfileDropdown"
                    aria-label="Informasi profil pengguna"
                    hidden
                >

                    <!-- IDENTITAS -->
                    <div class="sm-profile-top">

                        <div class="sm-profile-photo">
                            <?= e($initial) ?>
                        </div>

                        <div class="sm-profile-identity">

                            <h3><?= e($profileName) ?></h3>

                            <p><?= e($profileEmail) ?></p>

                            <span class="sm-profile-badge">
                                ● Pengguna SecondMove
                            </span>

                        </div>

                    </div>

                    <!-- INFORMASI PENGGUNA -->
                    <div class="sm-profile-info">

                        <!-- ALAMAT -->
                        <div class="sm-profile-info-row">

                            <span
                                class="sm-profile-info-icon"
                                aria-hidden="true"
                            >
                                📍
                            </span>

                            <div class="sm-profile-info-content">

                                <span class="sm-profile-info-label">
                                    Alamat Kos & Lokasi COD
                                </span>

                                <strong class="sm-profile-info-value">
                                    <?= e(
                                        $profileAddress !== ''
                                            ? $profileAddress
                                            : 'Alamat belum ditambahkan'
                                    ) ?>
                                </strong>

                            </div>

                        </div>

                        <!-- WHATSAPP -->
                        <div class="sm-profile-info-row">

                            <span
                                class="sm-profile-info-icon"
                                aria-hidden="true"
                            >
                                ☎
                            </span>

                            <div class="sm-profile-info-content">

                                <span class="sm-profile-info-label">
                                    Nomor WhatsApp
                                </span>

                                <strong class="sm-profile-info-value">
                                    <?= e(
                                        $profileWhatsapp !== ''
                                            ? $profileWhatsapp
                                            : 'Belum diisi'
                                    ) ?>
                                </strong>

                            </div>

                        </div>

                        <!-- JUMLAH PRODUK -->
                        <div class="sm-profile-info-row sm-profile-product-row">

                            <div class="sm-profile-product-left">

                                <span
                                    class="sm-profile-info-icon"
                                    aria-hidden="true"
                                >
                                    ▣
                                </span>

                                <strong class="sm-profile-info-value">
                                    Produk Saya
                                </strong>

                            </div>

                            <span class="sm-profile-product-count">
                                <?= (int)$activeProductCount ?> Barang Aktif
                            </span>

                        </div>

                    </div>

                    <!-- KELOLA PROFIL -->
                    <a
                        class="sm-profile-manage"
                        href="<?= e(url('index.php?page=profile')) ?>"
                    >
                        <span aria-hidden="true">⚙</span>
                        Kelola Profil
                    </a>

                    <!-- KELUAR -->
                    <a
                        class="sm-profile-logout"
                        href="<?= e(url('index.php?page=logout')) ?>"
                    >
                        ⇥ Keluar
                    </a>

                </section>

            <?php elseif ($isAdmin): ?>

                <div class="sm-admin-links">

                    <strong><?= e($profileName) ?></strong>

                    <a
                        href="<?= e(url('index.php?page=admin-dashboard')) ?>"
                        class="sm-account-link"
                    >
                        Dashboard
                    </a>

                    <a
                        href="<?= e(url('index.php?page=admin-products')) ?>"
                        class="sm-account-link"
                    >
                        Produk
                    </a>

                    <a
                        href="<?= e(url('index.php?page=admin-users')) ?>"
                        class="sm-account-link"
                    >
                        Pengguna
                    </a>

                    <a
                        href="<?= e(url('index.php?page=admin-reports')) ?>"
                        class="sm-account-link"
                    >
                        Laporan
                    </a>

                    <a
                        href="<?= e(url('index.php?page=admin-logout-confirm')) ?>"
                        class="sm-account-link"
                    >
                        Keluar
                    </a>

                </div>

            <?php else: ?>

                <a
                    href="<?= e(url('index.php?page=login')) ?>"
                    class="sm-account-link"
                >
                    Masuk
                </a>

                <a
                    href="<?= e(url('index.php?page=register')) ?>"
                    class="sm-account-button"
                >
                    Daftar
                </a>

                <a
                    href="<?= e(url('index.php?page=admin-login')) ?>"
                    class="sm-account-link"
                >
                    Admin
                </a>

            <?php endif; ?>

        </div>

    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const trigger = document.getElementById('smProfileTrigger');
    const dropdown = document.getElementById('smProfileDropdown');

    if (!trigger || !dropdown) {
        return;
    }

    function setOpen(open) {
        dropdown.hidden = !open;
        trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    trigger.addEventListener('click', function (event) {
        event.stopPropagation();
        setOpen(dropdown.hidden);
    });

    dropdown.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    document.addEventListener('click', function () {
        setOpen(false);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !dropdown.hidden) {
            setOpen(false);
            trigger.focus();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 760 && !dropdown.hidden) {
            dropdown.style.removeProperty('left');
            dropdown.style.removeProperty('right');
        }
    });
});
</script>
</body>
</html>
