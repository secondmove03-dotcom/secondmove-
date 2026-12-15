<?php
$flash = $flash ?? get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin | SecondMove</title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:Arial,sans-serif;background:#fff1ee;color:#243247}
header{height:68px;background:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 5%}
.brand{font-family:Georgia,serif;color:#bd4029;font-weight:bold;font-size:22px}
a{color:#bd4029;text-decoration:none}.wrap{max-width:850px;margin:50px auto;padding:0 18px}
.card{background:#fff;padding:32px;border-radius:18px;box-shadow:0 10px 30px #8c46300f}
.btn{display:inline-block;background:#ce492f;color:white;padding:12px 18px;border-radius:9px;margin:8px 8px 0 0}
p{color:#758196;line-height:1.6}
</style></head><body>
<header><span class="brand">SecondMove Admin</span><a href="<?= e(url('index.php?page=logout')) ?>">Logout</a></header>
<main class="wrap"><section class="card">
<?php if($flash): ?><p><?= e($flash['message']) ?></p><?php endif; ?>
<h1>Selamat datang, <?= e($user['full_name'] ?? 'Admin') ?>!</h1>
<p>Anda berhasil masuk menggunakan akun dengan hak akses Admin. Halaman ini menjadi titik awal dashboard administrasi untuk modul berikutnya.</p>
<a class="btn" href="<?= e(url('index.php?page=profile')) ?>">Kelola Profil</a>
<a class="btn" href="<?= e(url('index.php?page=logout')) ?>">Logout</a>
</section></main></body></html>
