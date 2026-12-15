
<?php
// Prompt AI: Perbaiki tautan navigasi Admin pada halaman registrasi SecondMove agar menuju halaman login admin. Pertahankan seluruh struktur, tampilan, field form, validasi, dan fungsi yang sudah ada.

$flash = get_flash();

$old = $old ?? [];

$errors = $errors ?? [];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | SecondMove</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #26364b;
            background: #fff0ed;
        }

        .register-navbar {
            height: 74px;
            width: 100%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            border-bottom: 1px solid #f5dddd;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #c9472e;
            font-family: Georgia, serif;
            font-size: 27px;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar-brand img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-menu a {
            text-decoration: none;
            color: #34445b;
            border: 1px solid #e5e8ef;
            padding: 12px 23px;
            border-radius: 30px;
            font-size: 14px;
        }

        .navbar-menu .active {
            background: #ce492f;
            color: white;
            border-color: #ce492f;
            font-weight: bold;
        }

        .register-background {
            min-height: calc(100vh - 74px);
            background: linear-gradient(135deg, #fff1ee, #ffdfda);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border-radius: 25px;
            padding: 34px 32px;
            box-shadow: 0 12px 35px rgba(150, 75, 65, 0.10);
        }

        .register-logo {
            text-align: center;
            margin-bottom: 24px;
        }

        .register-logo img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            padding: 7px;
            border-radius: 50%;
            background: #fff3f1;
            border: 1px solid #ffded8;
        }

        .register-logo h1 {
            font-size: 21px;
            margin-top: 10px;
            color: #24344a;
        }

        .register-logo p {
            color: #8793a4;
            font-size: 12px;
            margin-top: 5px;
        }

        .register-tabs {
            display: flex;
            background: #f0f1f3;
            border-radius: 30px;
            padding: 4px;
            margin-bottom: 25px;
        }

        .register-tabs a {
            width: 50%;
            text-align: center;
            padding: 11px;
            text-decoration: none;
            color: #778397;
            border-radius: 25px;
            font-size: 13px;
        }

        .register-tabs .selected {
            background: #fff;
            color: #26364b;
            font-weight: bold;
            box-shadow: 0 2px 6px rgba(0,0,0,.08);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #405069;
            text-transform: uppercase;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .field-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #8c8583;
            font-size: 15px;
        }

        .form-group input {
            width: 100%;
            height: 43px;
            border: 1px solid #e8e8eb;
            border-radius: 10px;
            background: #f8f7f7;
            padding: 0 13px 0 38px;
            outline: none;
            font-size: 13px;
            color: #34445b;
        }

        .form-group input:focus {
            border-color: #ce492f;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(206,73,47,.08);
        }

        .form-group input::placeholder {
            color: #a9aeb8;
        }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin: 14px 0 17px;
            font-size: 10px;
            line-height: 1.5;
            color: #7d8490;
        }

        .terms input {
            margin-top: 2px;
            accent-color: #ce492f;
        }

        .terms a {
            color: #ce492f;
            text-decoration: none;
        }

        .register-button {
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 11px;
            background: #ce492f;
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 5px 12px rgba(206,73,47,.22);
        }

        .register-button:hover {
            background: #b93d27;
        }

        .register-footer {
            text-align: center;
            font-size: 12px;
            color: #8793a4;
            margin-top: 19px;
        }

        .register-footer a {
            color: #ce492f;
            text-decoration: none;
            font-weight: bold;
        }

        .alert {
            padding: 11px 13px;
            margin-bottom: 15px;
            border-radius: 9px;
            font-size: 12px;
            line-height: 1.5;
        }

        .alert.error {
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #ffd4d4;
        }

        .alert.success {
            background: #edf9f0;
            color: #24743b;
            border: 1px solid #ccebd3;
        }

        .alert p {
            margin: 3px 0;
        }

        @media (max-width: 500px) {
            .register-navbar {
                padding: 0 15px;
            }

            .navbar-brand {
                font-size: 21px;
            }

            .navbar-menu {
                gap: 5px;
            }

            .navbar-menu a {
                padding: 9px 12px;
                font-size: 12px;
            }

            .register-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

<header class="register-navbar">
    <a href="<?= e(url('index.php?page=login')) ?>" class="navbar-brand">
        <img src="<?= e(url('assets/images/logo-secondmove.png')) ?>"
             alt="Logo SecondMove">
        SecondMove
    </a>

    <nav class="navbar-menu">
        <a href="<?= e(url('index.php?page=admin-login')) ?>">♙ Admin</a>
        <a href="<?= e(url('index.php?page=login')) ?>">Masuk</a>
        <a href="<?= e(url('index.php?page=register')) ?>" class="active">Daftar</a>
    </nav>
</header>

<main class="register-background">

    <section class="register-card">

        <div class="register-logo">
            <img src="<?= e(url('assets/images/logo-secondmove.png')) ?>"
                 alt="Logo SecondMove">

            <h1>SecondMove</h1>
            <p>Beri Barang kesayanganmu rumah baru</p>
        </div>

        <div class="register-tabs">
            <a href="<?= e(url('index.php?page=login')) ?>">Masuk</a>
            <a href="<?= e(url('index.php?page=register')) ?>"
               class="selected">Daftar</a>
        </div>

        <?php if ($flash): ?>
            <div class="alert <?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST"
              action="<?= e(url('index.php?page=register')) ?>">

            <input type="hidden" name="_token"
                   value="<?= e(csrf_token()) ?>">

            <!-- Nama diperlukan oleh kolom full_name di database -->
            <div class="form-group">
                <label for="full_name">Nama Lengkap</label>
                <div class="input-wrap">
                    <span class="field-icon">♙</span>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        placeholder="Masukkan nama lengkap"
                        value="<?= e($old['full_name'] ?? '') ?>"
                        maxlength="100"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Aktif</label>
                <div class="input-wrap">
                    <span class="field-icon">✉</span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="cth. user@domain.com"
                        value="<?= e($old['email'] ?? '') ?>"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label for="whatsapp_number">Nomor WhatsApp</label>
                <div class="input-wrap">
                    <span class="field-icon">☎</span>
                    <input
                        type="tel"
                        id="whatsapp_number"
                        name="whatsapp_number"
                        required
                        placeholder="cth. 08123456789"
                        value="<?= e($old['whatsapp_number'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <div class="input-wrap">
                    <span class="field-icon">♙</span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Kata Sandi</label>
                <div class="input-wrap">
                    <span class="field-icon">⟳</span>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Ulangi kata sandi"
                        minlength="8"
                        required>
                </div>
            </div>

            <label class="terms">
                <input type="checkbox" name="agree_terms" value="1" required>
                <span>
                    Saya menyetujui
                    <a href="#">Syarat & Ketentuan</a>
                    serta
                    <a href="#">Kebijakan Privasi</a>
                    SecondMove.
                </span>
            </label>

            <button type="submit" class="register-button">
                Buat Akun Sekarang →
            </button>

        </form>

        <p class="register-footer">
            Sudah punya akun?
            <a href="<?= e(url('index.php?page=login')) ?>">Masuk</a>
        </p>

    </section>

</main>

</body>
</html>
