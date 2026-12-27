<?php
require_once __DIR__ . '/bootstrap.php';
require_login();
$page_title = $page_title ?? 'Dashboard';
$flash = get_flash();
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?> | <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= e(url('pages/dashboard.php')) ?>">
        <span class="brand-mark">I</span><span><?= e(APP_NAME) ?><small>Inventory Management</small></span>
    </a>
    <div class="nav-caption">MENU UTAMA</div>
    <nav class="nav">
        <a class="<?= $current === 'dashboard.php' ? 'active' : '' ?>" href="<?= e(url('pages/dashboard.php')) ?>"><span>▦</span> Dashboard</a>
        <a class="<?= in_array($current, ['barang.php','barang_form.php'], true) ? 'active' : '' ?>" href="<?= e(url('pages/barang.php')) ?>"><span>▣</span> Data Barang</a>
        <a class="<?= $current === 'kategori.php' ? 'active' : '' ?>" href="<?= e(url('pages/kategori.php')) ?>"><span>◫</span> Kategori</a>
        <a class="<?= $current === 'stok.php' ? 'active' : '' ?>" href="<?= e(url('pages/stok.php')) ?>"><span>⇅</span> Transaksi Stok</a>
        <a class="<?= $current === 'riwayat.php' ? 'active' : '' ?>" href="<?= e(url('pages/riwayat.php')) ?>"><span>◷</span> Riwayat Stok</a>
        <a class="<?= $current === 'profil.php' ? 'active' : '' ?>" href="<?= e(url('pages/profil.php')) ?>"><span>♙</span> Profil & Akun</a>
    </nav>
    <div class="sidebar-bottom">
        <div class="sidebar-note"><strong>Kelola inventaris lebih mudah.</strong><p>Pantau barang dan stok dalam satu tempat.</p></div>
        <a class="nav logout-link" href="<?= e(url('auth/logout.php')) ?>"><span>↪</span> Keluar</a>
    </div>
</aside>
<main class="main-area">
    <header class="topbar">
        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
        <div><div class="eyebrow">SISTEM INFORMASI INVENTARIS</div><h1><?= e($page_title) ?></h1></div>
        <a class="profile profile-link" href="<?= e(url('pages/profil.php')) ?>"><div class="avatar"><?= e(strtoupper(substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></div><div><strong><?= e($_SESSION['nama'] ?? 'Administrator') ?></strong><small>Profil & pengaturan akun</small></div></a>
    </header>
    <section class="content">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
