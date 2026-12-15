
<?php
$errors = $errors ?? [];
$old = $old ?? ['email' => ''];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | SecondMove</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #253247;
            background: #fff0ed;
        }

        /* NAVBAR */
        .auth-navbar {
            height: 76px;
            padding: 0 5%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #bd3f29;
            text-decoration: none;
            font-size: 23px;
            font-weight: 700;
        }

        .navbar-brand img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }

        .auth-navbar nav {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .auth-navbar nav a {
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 30px;
            border: 1px solid #e5e7eb;
            color: #344054;
            font-size: 14px;
        }

        .auth-navbar nav .nav-admin {
            background: #ca482f;
            color: white;
            border-color: #ca482f;
        }

        /* BACKGROUND */
        .admin-auth-page {
            min-height: calc(100vh - 76px);
            padding: 40px 20px;
            background: linear-gradient(120deg, #fff0ed, #ffe0dc);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* LOGIN CARD */
        .admin-auth-card {
            width: 100%;
            max-width: 1100px;
            min-height: 520px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(120, 60, 50, .10);
        }

        /* LEFT SIDE */
        .admin-auth-brand {
            background: linear-gradient(145deg, #fff8f6, #ffebe7);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 45px 35px;
            text-align: center;
        }

        .admin-auth-brand img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            padding: 8px;
            border-radius: 50%;
            background: white;
        }

        .admin-auth-brand h2 {
            margin: 15px 0 5px;
            color: #172033;
            font-size: 24px;
        }

        .admin-auth-brand p {
            max-width: 280px;
            color: #718096;
            line-height: 1.6;
            font-size: 14px;
        }

        /* CSS LOCK ILLUSTRATION */
        .admin-illustration {
            position: relative;
            width: 190px;
            height: 170px;
            margin-top: 48px;
        }

        .lock-shackle {
            position: absolute;
            width: 76px;
            height: 65px;
            top: 5px;
            left: 57px;
            border: 8px solid #ce492f;
            border-bottom: none;
            border-radius: 45px 45px 0 0;
        }

        .lock-body {
            position: absolute;
            width: 112px;
            height: 88px;
            left: 39px;
            top: 52px;
            border-radius: 19px;
            background: #ce492f;
            box-shadow: 0 9px 0 #b83d28;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .lock-keyhole {
            width: 27px;
            height: 35px;
            border-radius: 50% 50% 45% 45%;
            background: #fff;
            position: relative;
        }

        .lock-keyhole::after {
            content: "";
            position: absolute;
            width: 8px;
            height: 17px;
            left: 10px;
            top: 13px;
            background: #ce492f;
            border-radius: 5px;
        }

        .lock-box {
            position: absolute;
            width: 55px;
            height: 55px;
            right: 0;
            bottom: 12px;
            border-radius: 9px;
            background: #fff0ed;
            border: 2px solid #f5b6a8;
        }

        .lock-box::before,
        .lock-box::after {
            content: "";
            position: absolute;
            background: #f5a18f;
        }

        .lock-box::before {
            width: 100%;
            height: 8px;
            top: 19px;
        }

        .lock-box::after {
            height: 100%;
            width: 8px;
            left: 19px;
        }

        .lock-shadow {
            position: absolute;
            width: 160px;
            height: 15px;
            left: 15px;
            bottom: 0;
            border-radius: 50%;
            background: rgba(190, 90, 70, .12);
        }

        /* RIGHT SIDE */
        .admin-auth-form {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .admin-label {
            display: inline-block;
            width: fit-content;
            background: #fff0ed;
            color: #c84730;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 12px;
        }

        .admin-label span {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #ca482f;
            border-radius: 50%;
            margin-right: 5px;
        }

        .admin-auth-form h1 {
            color: #172033;
            font-size: 27px;
            margin: 18px 0 7px;
        }

        .admin-description {
            color: #718096;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .error {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            color: #b42318;
            background: #fff0f0;
            font-size: 13px;
        }

        .admin-auth-form label {
            display: block;
            margin: 18px 0 9px;
            font-size: 12px;
            font-weight: 700;
            color: #344054;
        }

        .admin-auth-form input {
            width: 100%;
            height: 48px;
            border: 1px solid #e0e5ed;
            border-radius: 11px;
            padding: 0 15px;
            font-size: 14px;
            background: #fbfcfe;
            outline: none;
        }

        .admin-auth-form input:focus {
            border-color: #ca482f;
            box-shadow: 0 0 0 3px rgba(202, 72, 47, .08);
        }

        .admin-auth-form .btn-primary {
            width: 100%;
            height: 50px;
            margin-top: 25px;
            border: 0;
            border-radius: 10px;
            background: #ca482f;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .admin-auth-form .btn-primary:hover {
            background: #b83d28;
        }

        .back-link {
            display: block;
            margin-top: 25px;
            text-align: center;
            color: #ca482f;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }

        @media (max-width: 750px) {
            .auth-navbar {
                padding: 0 18px;
            }

            .navbar-brand {
                font-size: 18px;
            }

            .auth-navbar nav {
                gap: 5px;
            }

            .auth-navbar nav a {
                padding: 9px 11px;
                font-size: 12px;
            }

            .admin-auth-card {
                max-width: 480px;
                grid-template-columns: 1fr;
            }

            .admin-auth-brand {
                padding: 30px 20px;
            }

            .admin-illustration {
                margin-top: 25px;
            }

            .admin-auth-form {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<header class="auth-navbar">

    <a href="<?= e(url('index.php?page=login')) ?>" class="navbar-brand">
        <img
            src="<?= e(url('assets/images/logo-secondmove.png')) ?>"
            alt="Logo SecondMove">
        SecondMove
    </a>

    <nav>
        <a href="<?= e(url('index.php?page=admin-login')) ?>"
           class="nav-admin">♙ Admin</a>

        <a href="<?= e(url('index.php?page=login')) ?>">Masuk</a>

        <a href="<?= e(url('index.php?page=register')) ?>">Daftar</a>
    </nav>

</header>

<main class="admin-auth-page">

    <section class="admin-auth-card">

        <div class="admin-auth-brand">

            <img
                src="<?= e(url('assets/images/logo-secondmove.png')) ?>"
                alt="Logo SecondMove">

            <h2>SecondMove</h2>

            <p>
                Jual Beli Barang Bekas Lebih Mudah,
                Lebih Berdampak
            </p>

            <div class="admin-illustration">
                <div class="lock-shackle"></div>
                <div class="lock-body">
                    <div class="lock-keyhole"></div>
                </div>
                <div class="lock-box"></div>
                <div class="lock-shadow"></div>
            </div>

        </div>

        <div class="admin-auth-form">

            <span class="admin-label">
                <span></span>Akses Khusus Admin
            </span>

            <h1>Masuk ke Akun Admin</h1>

            <p class="admin-description">
                Kelola platform SecondMove dengan aman
            </p>

            <?php if (!empty($errors)): ?>
                <div class="error">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form
                method="POST"
                action="<?= e(url('index.php?page=admin-login')) ?>">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrf_token()) ?>">

                <label for="email">EMAIL ADMIN</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="admin@secondmove.id"
                    value="<?= e($old['email'] ?? '') ?>"
                    autocomplete="username"
                    required>

                <label for="password">PASSWORD</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan kata sandi admin"
                    autocomplete="current-password"
                    required>

                <button type="submit" class="btn-primary">
                    Masuk →
                </button>

            </form>

            <a
                href="<?= e(url('index.php?page=login')) ?>"
                class="back-link">
                ← Kembali ke Login Pengguna
            </a>

        </div>

    </section>

</main>

</body>
</html>
