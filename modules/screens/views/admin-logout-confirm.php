
<?php
/**
 * SECONDMOVE - KONFIRMASI LOGOUT ADMIN
 *
 * Prompt AI:
 * Buat konfirmasi logout admin dengan latar dashboard yang diburamkan,
 * tombol Batal untuk kembali ke dashboard, dan tombol Ya, Logout
 * untuk mengakhiri sesi admin.
 */

$dashboardUrl = url('index.php?page=admin-dashboard');
$logoutUrl = url('index.php?page=admin-logout-confirm');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Logout - SecondMove</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            overflow: hidden;
            background: #f5f6fa;
        }

        .background-page {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
            filter: blur(4px);
            transform: scale(1.015);
            pointer-events: none;
        }

        .overlay {
            position: fixed;
            inset: 0;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(20, 25, 35, 0.48);
        }

        .confirmation-card {
            width: 100%;
            max-width: 430px;
            padding: 35px 32px;
            border-radius: 16px;
            background: #ffffff;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.2);
        }

        .logout-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 66px;
            height: 66px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #fff0ed;
            color: #e65343;
            font-size: 32px;
        }

        .confirmation-card h2 {
            margin: 0 0 12px;
            color: #252525;
            font-size: 23px;
            font-weight: 700;
        }

        .confirmation-card p {
            margin: 0 0 28px;
            color: #777777;
            font-size: 14px;
            line-height: 1.7;
        }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .button-group a,
        .button-group button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s ease;
            cursor: pointer;
        }

        .button-group form {
            margin: 0;
        }

        .cancel-button {
            border: 1px solid #dddddd;
            background: #ffffff;
            color: #444444;
        }

        .cancel-button:hover {
            background: #f3f3f3;
        }

        .confirm-button {
            border: 1px solid #e65343;
            background: #e65343;
            color: #ffffff;
        }

        .confirm-button:hover {
            background: #cf4032;
        }

        @media (max-width: 480px) {
            .confirmation-card {
                padding: 28px 20px;
            }

            .button-group {
                flex-direction: column;
            }

            .button-group a,
            .button-group button {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <iframe
        class="background-page"
        src="<?= htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8') ?>"
        title="Dashboard Admin SecondMove"
        aria-hidden="true">
    </iframe>

    <div class="overlay">
        <section
            class="confirmation-card"
            role="dialog"
            aria-modal="true"
            aria-labelledby="logoutTitle">

            <div class="logout-icon">⇥</div>

            <h2 id="logoutTitle">Keluar dari akun?</h2>

            <p>
                Apakah Anda yakin ingin logout dari sistem admin SecondMove?
            </p>

            <div class="button-group">
                <a
                    class="cancel-button"
                    href="<?= htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8') ?>">
                    Batal
                </a>

                <form method="POST" action="<?= htmlspecialchars($logoutUrl, ENT_QUOTES, 'UTF-8') ?>">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrf_token()) ?>">

                    <button class="confirm-button" type="submit">
                        ⇥ &nbsp; Ya, Logout
                    </button>
                </form>
            </div>
        </section>
    </div>

</body>
</html>
