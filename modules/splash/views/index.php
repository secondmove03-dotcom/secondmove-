
<?php
/**
 * SECONDMOVE
 * Splash Screen - Final Prototype Layout
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SecondMove - Welcome</title>

    <meta name="description" content="SecondMove - Barang Menumpuk? Tinggal Upload, Sat-Set Langsung Sold Out!">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --coral: #cc4932;
            --coral-dark: #b83c28;
            --text: #273344;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);

            background:
                radial-gradient(
                    ellipse at center,
                    #fffaf8 0%,
                    #fff0ed 55%,
                    #fbe2df 100%
                );
        }

        a {
            text-decoration: none;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            width: 94%;
            max-width: 1450px;
            height: 58px;
            margin: 5px auto 0;
            padding: 0 30px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            background: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;

            color: #bd3f2c;
            font-family: Georgia, serif;
            font-size: 27px;
            font-weight: bold;
        }

        .brand-logo {
            width: 35px;
            height: 35px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-link {
            padding: 11px 19px;

            border: 1px solid #eee9e8;
            border-radius: 25px;

            background: #ffffff;
            color: #344054;

            font-size: 14px;
            transition: 0.2s;
        }

        .nav-link:hover {
            color: var(--coral);
            border-color: #e9b2a8;
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .main {
            min-height: calc(100vh - 63px);
            padding: 25px 20px;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* CARD PUTIH DIPERKECIL */

        .splash-card {
            width: 100%;
            max-width: 410px;
            min-height: 420px;
            padding: 40px 35px 32px;

            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;

            background: rgba(255, 255, 255, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 28px;

            box-shadow:
                0 12px 35px rgba(185, 91, 75, 0.07);

            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        /* =========================
           LOGO ASLI
        ========================= */

        .main-logo {
            width: 76px;
            height: 76px;
            margin-bottom: 18px;

            object-fit: contain;

            filter: drop-shadow(
                0 8px 12px rgba(204, 73, 50, 0.12)
            );
        }

        .splash-title {
            margin-bottom: 8px;

            color: #263344;
            font-size: 16px;
            font-weight: 500;
        }

        .splash-description {
            max-width: 300px;
            margin-bottom: 20px;

            color: #344054;
            font-size: 12px;
            line-height: 1.7;
        }

        /* =========================
           BADGES
        ========================= */

        .badges {
            max-width: 310px;
            margin-bottom: 27px;

            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
        }

        .badge-item {
            min-height: 30px;
            padding: 8px 13px;

            display: inline-flex;
            align-items: center;
            gap: 5px;

            border-radius: 25px;
            background: #ffffff;
            color: #344054;

            font-size: 11px;
            white-space: nowrap;
        }

        .badge-item span {
            color: var(--coral);
            font-size: 12px;
        }

        /* =========================
           BUTTON
        ========================= */

        .btn-start {
            width: 100%;
            max-width: 270px;
            min-height: 37px;
            margin-bottom: 20px;

            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;

            border: none;
            border-radius: 30px;

            background: var(--coral);
            color: #ffffff;

            font-size: 12px;
            font-weight: bold;

            box-shadow:
                0 7px 15px rgba(204, 73, 50, 0.20);

            transition: 0.2s;
        }

        .btn-start:hover {
            background: var(--coral-dark);
            transform: translateY(-2px);
        }

        .btn-arrow {
            font-size: 17px;
        }

        /* =========================
           TERMS
        ========================= */

        .terms {
            color: #344054;
            font-size: 11px;
            line-height: 1.6;
        }

        .terms a {
            color: var(--coral);
        }

        .terms a:hover {
            text-decoration: underline;
        }

        /* =========================
           RESPONSIVE MOBILE
        ========================= */

        @media (max-width: 600px) {

            .navbar {
                width: 96%;
                padding: 0 12px;
            }

            .brand {
                font-size: 18px;
                gap: 7px;
            }

            .brand-logo {
                width: 29px;
                height: 29px;
            }

            .nav-actions {
                gap: 5px;
            }

            .nav-link {
                padding: 8px 10px;
                font-size: 11px;
            }

            .main {
                padding: 25px 15px;
            }

            .splash-card {
                max-width: 410px;
                min-height: 400px;
                padding: 38px 22px 30px;
                border-radius: 28px;
            }

            .main-logo {
                width: 76px;
                height: 76px;
            }

            .splash-description {
                font-size: 12px;
            }

            .terms {
                font-size: 11px;
            }
        }

        @media (max-height: 600px) {
            .main {
                align-items: flex-start;
            }

            .splash-card {
                margin-top: 10px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <header class="navbar">

        <a href="<?= e(url('index.php')) ?>" class="brand">

            <img
                src="<?= e(url('assets/images/logo-secondmove.png')) ?>"
                alt="Logo SecondMove"
                class="brand-logo"
            >

            <span>SecondMove</span>

        </a>

        <nav class="nav-actions">

            <a
                href="<?= e(url('index.php?page=admin-login')) ?>"
                class="nav-link"
            >
                ♢ Admin
            </a>

            <a
                href="<?= e(url('index.php?page=login')) ?>"
                class="nav-link"
            >
                Masuk
            </a>

            <a
                href="<?= e(url('index.php?page=register')) ?>"
                class="nav-link"
            >
                Daftar
            </a>

        </nav>

    </header>


    <!-- SPLASH CONTENT -->

    <main class="main">

        <section class="splash-card">

            <!-- LOGO SECONDMOVE -->

            <img
                src="<?= e(url('assets/images/logo-secondmove.png')) ?>"
                alt="Logo SecondMove"
                class="main-logo"
            >

            <h1 class="splash-title">
                SecondMove
            </h1>

            <p class="splash-description">
                Barang Menumpuk? Tinggal Upload, Sat-Set Langsung Sold Out!
            </p>


            <!-- FITUR -->

            <div class="badges">

                <div class="badge-item">
                    <span>⬟</span>
                    100% Aman
                </div>

                <div class="badge-item">
                    <span>⚡</span>
                    Sat-Set Cepat
                </div>

                <div class="badge-item">
                    <span>♻</span>
                    Eco-Friendly
                </div>

            </div>


            <!-- TOMBOL MULAI -->

            <a
                href="<?= e(url('index.php?page=login')) ?>"
                class="btn-start"
            >
                Mulai Sekarang
                <span class="btn-arrow">→</span>
            </a>


            <!-- SYARAT DAN KETENTUAN -->

            <p class="terms">
                Dengan masuk, kamu menyetujui
                <a href="#terms">Syarat &amp; Ketentuan</a>
                kami.
            </p>

        </section>

    </main>

</body>
</html>
