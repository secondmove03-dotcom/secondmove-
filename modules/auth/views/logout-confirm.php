
<?php
/**
 * SECONDMOVE - KONFIRMASI LOGOUT PENGGUNA
 *
 * Prompt AI:
 * Buat halaman konfirmasi logout pengguna dengan POST dan CSRF,
 * mempertahankan tampilan sederhana serta alur kembali ke Splash.
 */

$dashboardUrl = url('index.php?page=beranda');
$logoutUrl = url('index.php?page=logout');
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

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6fa;
        }

        .confirmation-card {
            width: 100%;
            max-width: 430px;
            padding: 35px 32px;
            border-radius: 16px;
            background: #ffffff;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.12);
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

        h2 {
            margin: 0 0 12px;
            color: #252525;
            font-size: 23px;
        }

        p {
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
            cursor: pointer;
        }

        .cancel-button {
            border: 1px solid #dddddd;
            background: #ffffff;
            color: #444444;
        }

        .confirm-button {
            border: 1px solid #e65343;
            background: #e65343;
            color: #ffffff;
        }

        .button-group form {
            margin: 0;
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

    <section
        class="confirmation-card"
        role="dialog"
        aria-modal="true"
        aria-labelledby="logoutTitle">

        <div class="logout-icon">⇥</div>

        <h2 id="logoutTitle">Keluar dari akun?</h2>

        <p>
            Apakah Anda yakin ingin keluar dari akun SecondMove?
        </p>

        <div class="button-group">
            <a
                class="cancel-button"
                href="<?= e($dashboardUrl) ?>">
                Batal
            </a>

            <form method="POST" action="<?= e($logoutUrl) ?>">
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

</body>
</html>
