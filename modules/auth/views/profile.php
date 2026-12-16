
<?php
$user = $user ?? [];
$flash = $flash ?? get_flash();
$errors = $errors ?? [];
$isAdmin = (($user['role'] ?? '') === 'admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil | SecondMove</title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:Arial,sans-serif;background:#fff1ee;color:#243247}
.nav{height:68px;background:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 5%;border-bottom:1px solid #f3ded9}
.brand{font-family:Georgia,serif;font-weight:bold;font-size:22px;color:#bd4029;text-decoration:none}
.navlinks{display:flex;gap:10px;align-items:center}.navlinks a{padding:10px 16px;border:1px solid #e5e8ef;border-radius:24px;text-decoration:none;color:#34445b;font-size:13px}
.wrap{max-width:760px;margin:45px auto;padding:0 16px}.card{background:#fff;padding:32px;border-radius:20px;box-shadow:0 10px 30px #8c46300f}
h1{margin:0 0 8px;font-size:25px}.muted{color:#8490a1;font-size:13px;margin:0 0 24px}
.group{margin:17px 0}.group label{display:block;font-size:12px;font-weight:bold;margin-bottom:8px}
.group input{width:100%;height:46px;border:1px solid #dfe5ed;border-radius:9px;padding:0 13px;font-size:14px}
.group input:focus{outline:2px solid #f4c4b9;border-color:#ce492f}
.btn{display:inline-block;border:0;border-radius:9px;background:#ce492f;color:#fff;padding:13px 20px;font-weight:bold;cursor:pointer;text-decoration:none}
.alert{padding:12px;border-radius:9px;margin:14px 0;font-size:13px}.success{background:#edf9f0;color:#24743b}.error{background:#fff0f0;color:#b42318}
.actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}.secondary{background:#f3f4f6;color:#34445b}
.meta{font-size:12px;color:#8a94a4;margin-top:18px}
@media(max-width:560px){.nav{padding:0 12px}.navlinks a{padding:8px 10px;font-size:11px}.card{padding:22px}.wrap{margin:25px auto}}
</style>
</head>
<body>
<header class="nav">
<a class="brand" href="<?= e(url('index.php?page=profile')) ?>">SecondMove</a>
<nav class="navlinks">
<a href="<?= e(url('index.php?page=profile')) ?>">Profil</a>
<a href="<?= e(url('index.php?page=logout')) ?>">Logout</a>
</nav>
</header>
<main class="wrap">
<section class="card">
<h1>Profil Saya</h1>
<p class="muted">Kelola informasi akun SecondMove Anda.</p>
<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<?php if ($errors): ?><div class="alert error"><?php foreach($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="POST" action="<?= e(url('index.php?page=profile')) ?>">
<input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
<div class="group"><label for="full_name">Nama lengkap</label><input id="full_name" name="full_name" maxlength="100" required value="<?= e($user['full_name'] ?? '') ?>"></div>
<div class="group"><label for="email">Email</label><input id="email" type="email" name="email" maxlength="150" required value="<?= e($user['email'] ?? '') ?>"></div>
<div class="group"><label for="whatsapp_number">Nomor WhatsApp (wajib)</label><input id="whatsapp_number" type="tel" name="whatsapp_number" maxlength="20" required value="<?= e($user['whatsapp_number'] ?? '') ?>"></div>
<div class="meta">Peran akun: <strong><?= e(strtoupper($user['role'] ?? 'user')) ?></strong></div>
<div class="actions"><button class="btn" type="submit">Simpan Perubahan</button><a class="btn secondary" href="<?= e(url('index.php?page=logout')) ?>">Keluar</a></div>
</form>
</section>
</main>
</body>
</html>
