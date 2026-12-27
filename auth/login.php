<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (is_logged_in()) redirect('pages/dashboard.php');
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
$error = isset($_GET['error']);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | <?= e(APP_NAME) ?></title><link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>"></head>
<body class="login-page"><div class="login-card">
<div class="login-brand"><div class="brand-mark">I</div><h1>Selamat datang</h1><p>Masuk ke <?= e(APP_NAME) ?> untuk mengelola data inventaris dengan lebih mudah.</p></div>
<?php if ($error): ?><div class="alert alert-danger">Email atau password tidak sesuai.</div><?php endif; ?>
<?php $flash = get_flash(); if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<form method="post" action="proses_login.php">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label for="email">Alamat email</label><input id="email" type="email" name="email" placeholder="nama@email.com" autocomplete="username" required></div>
<div class="field"><label for="password">Password</label><input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required></div>
<button class="btn" type="submit">Masuk ke Dashboard →</button>
</form><p class="login-foot">Belum punya akun? <a href="register.php">Daftar sekarang</a></p><div class="login-foot">Sistem Informasi Manajemen Inventaris · <?= date('Y') ?></div>
</div></body></html>
