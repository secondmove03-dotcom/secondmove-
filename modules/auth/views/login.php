
<?php
// Prompt AI: Periksa dan selaraskan halaman login pengguna SecondMove dengan AuthController. Pastikan navigasi Admin menuju admin-login dan field login sesuai validasi backend. Pertahankan struktur, desain, dan fungsi yang sudah berjalan.

$flash = get_flash();
$errors = $errors ?? [];
$old = $old ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk | SecondMove</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, Helvetica, sans-serif;
    color: #243247;
    background: #fff0ed;
}

/* NAVBAR */
.navbar {
    height: 68px;
    width: 100%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 5%;
    border-bottom: 1px solid #f5dfdb;
}

.navbar-brand {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #bf4029;
    font-family: Georgia, serif;
    font-size: 23px;
    font-weight: bold;
    text-decoration: none;
}

.navbar-brand img {
    width: 34px;
    height: 34px;
    object-fit: contain;
}

.navbar-menu {
    display: flex;
    align-items: center;
    gap: 10px;
}

.navbar-menu a {
    text-decoration: none;
    color: #34445b;
    border: 1px solid #e4e8ef;
    padding: 10px 19px;
    border-radius: 30px;
    font-size: 13px;
}

.navbar-menu a.active {
    background: #ce492f;
    color: white;
    border-color: #ce492f;
    font-weight: bold;
}

/* BACKGROUND */
.login-background {
    min-height: calc(100vh - 68px);
    background: linear-gradient(
        120deg,
        #fff1ee,
        #ffe5e0 50%,
        #ffddd7
    );
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 25px 15px;
}

/* KARTU LOGIN */
.login-card {
    width: 100%;
    max-width: 430px;
    background: #ffffff;
    border-radius: 25px;
    padding: 30px 32px;
    margin: 0 auto;
    box-shadow: 0 10px 30px rgba(140,70,60,.09);
}

/* LOGO */
.login-logo {
    text-align: center;
    margin-bottom: 25px;
}

.login-logo img {
    width: 60px;
    height: 60px;
    object-fit: contain;
    padding: 6px;
    border-radius: 50%;
    background: #fff3f1;
    border: 1px solid #ffddd7;
}

.login-logo h1 {
    font-size: 22px;
    color: #25364d;
    margin-top: 9px;
}

.login-logo p {
    font-size: 13px;
    color: #8490a1;
    margin-top: 6px;
}

/* TAB */
.login-tabs {
    display: flex;
    align-items: center;
    background: #f0f1f3;
    padding: 4px;
    border-radius: 35px;
    margin-bottom: 25px;
}

.login-tabs a {
    width: 50%;
    padding: 11px;
    text-align: center;
    text-decoration: none;
    font-size: 14px;
    color: #718096;
    border-radius: 30px;
}

.login-tabs .selected {
    color: #243247;
    background: white;
    font-weight: bold;
    box-shadow: 0 2px 7px rgba(0,0,0,.08);
}

/* FORM */
.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 12px;
    font-weight: bold;
    color: #35465e;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.input-wrapper {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #91a0b5;
    font-size: 15px;
}

.form-group input {
    width: 100%;
    height: 48px;
    border: 1px solid #e0e6ef;
    border-radius: 10px;
    background: #fafbfc;
    padding: 0 12px 0 40px;
    font-size: 13px;
    color: #34445b;
    outline: none;
}

.form-group input:focus {
    border-color: #ce492f;
    background: white;
    box-shadow: 0 0 0 3px rgba(206,73,47,.08);
}

.form-group input::placeholder {
    color: #9aa8bb;
}

/* PASSWORD */
.password-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.forgot-password {
    color: #ce492f;
    font-size: 11px;
    text-decoration: none;
    margin-bottom: 8px;
}

/* BUTTON */
.login-button {
    width: 100%;
    height: 48px;
    border: none;
    border-radius: 10px;
    background: #ce492f;
    color: white;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 4px;
    box-shadow: 0 5px 12px rgba(206,73,47,.20);
    transition: .2s;
}

.login-button:hover {
    background: #b83d28;
    transform: translateY(-1px);
}

/* FOOTER */
.login-footer {
    text-align: center;
    margin-top: 23px;
    color: #8490a1;
    font-size: 13px;
}

.login-footer a {
    color: #c84b36;
    font-weight: bold;
    text-decoration: none;
}

/* ALERT */
.alert {
    padding: 10px 12px;
    border-radius: 9px;
    margin-bottom: 15px;
    font-size: 12px;
    line-height: 1.5;
}

.alert.error {
    color: #b42318;
    background: #fff0f0;
    border: 1px solid #ffd4d4;
}

.alert.success {
    color: #24743b;
    background: #edf9f0;
    border: 1px solid #ccebd3;
}

.alert p {
    margin: 3px 0;
}

/* RESPONSIVE */
@media (max-width: 600px) {
    .navbar {
        padding: 0 10px;
        height: 60px;
    }

    .navbar-brand {
        font-size: 17px;
    }

    .navbar-brand img {
        width: 28px;
        height: 28px;
    }

    .navbar-menu {
        gap: 4px;
    }

    .navbar-menu a {
        padding: 8px 9px;
        font-size: 10px;
    }

    .login-background {
        padding: 20px 12px;
    }

    .login-card {
        width: 100%;
        max-width: 430px;
        padding: 27px 21px;
        border-radius: 20px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">

    <a href="<?= e(url('index.php?page=login')) ?>" class="navbar-brand">
        <img
            src="<?= e(url('assets/images/logo-secondmove.png')) ?>"
            alt="Logo SecondMove">
        SecondMove
    </a>

    <nav class="navbar-menu">
        <a href="<?= e(url('index.php?page=admin-login')) ?>">
            ♙ Admin
        </a>

        <a href="<?= e(url('index.php?page=login')) ?>" class="active">
            Masuk
        </a>

        <a href="<?= e(url('index.php?page=register')) ?>">
            Daftar
        </a>
    </nav>

</header>

<!-- LOGIN -->
<main class="login-background">

    <section class="login-card">

        <!-- LOGO DAN JUDUL -->
        <div class="login-logo">

            <img
                src="<?= e(url('assets/images/logo-secondmove.png')) ?>"
                alt="Logo SecondMove">

            <h1>SecondMove</h1>

            <p>Beri Barang kesayanganmu rumah baru</p>

        </div>

        <!-- TAB MASUK DAN DAFTAR -->
        <div class="login-tabs">

            <a href="<?= e(url('index.php?page=login')) ?>"
               class="selected">
                Masuk
            </a>

            <a href="<?= e(url('index.php?page=register')) ?>">
                Daftar
            </a>

        </div>

        <!-- NOTIFIKASI -->
        <?php if ($flash): ?>
            <div class="alert <?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success']) && $_GET['success'] === 'login'): ?>
            <div class="alert success">
                Login berhasil. Selamat datang di SecondMove!
            </div>
        <?php endif; ?>

        <!-- ERROR -->
        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- FORM LOGIN -->
        <form method="POST" action="<?= e(url('index.php?page=login')) ?>">

            <input
                type="hidden"
                name="_token"
                value="<?= e(csrf_token()) ?>">

            <div class="form-group">

                <label for="email">
                    Email Aktif
                </label>

                <div class="input-wrapper">

                    <span class="input-icon">✉</span>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="cth. user@domain.com"
                        value="<?= e($old['email'] ?? '') ?>"
                        autocomplete="username"
                        required>

                </div>

            </div>

            <div class="form-group">

                <div class="password-heading">

                    <label for="password">
                        Kata Sandi / Password
                    </label>

                    <a href="#" class="forgot-password"
                       onclick="return false;">
                        Lupa Kata Sandi?
                    </a>

                </div>

                <div class="input-wrapper">

                    <span class="input-icon">♙</span>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required>

                </div>

            </div>

            <button type="submit" class="login-button">
                Masuk →
            </button>

        </form>

        <!-- LINK REGISTRASI -->
        <p class="login-footer">
            Belum punya akun?
            <a href="<?= e(url('index.php?page=register')) ?>">
                Daftar sekarang
            </a>
        </p>

    </section>

</main>

</body>
</html>
