<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$current = basename($_SERVER['PHP_SELF']);
function active($file){ global $current; return $current === $file ? 'active' : ''; }
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title ?? 'Aplikasi Kasir') ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
<aside class="sidebar">
  <div class="brand">▣ <span>Aplikasi Kasir</span></div>
  <nav>
    <a class="<?=active('dashboard.php')?>" href="dashboard.php">⌂ Dashboard</a>
    <a class="<?=active('barang.php')?>" href="barang.php">▦ Data Barang</a>
    <a class="<?=active('transaksi.php')?>" href="transaksi.php">🛒 Transaksi Kasir</a>
    <a class="<?=active('riwayat.php')?>" href="riwayat.php">▤ Riwayat Transaksi</a>
    <a class="<?=active('laporan.php')?>" href="laporan.php">▥ Laporan Penjualan</a>
    <a class="<?=active('pengguna.php')?>" href="pengguna.php">♙ Pengguna</a>
    <a href="logout.php">↪ Logout</a>
  </nav>
</aside>
<main class="main">
<header class="topbar"><strong><?= htmlspecialchars($page_title ?? 'Dashboard') ?></strong><span>👤 <?= htmlspecialchars($_SESSION['user']['nama']) ?> (<?= htmlspecialchars($_SESSION['user']['role']) ?>)</span></header>
<div class="content">
<?php if (!empty($_SESSION['flash'])): ?><div class="alert"><?=htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']);?></div><?php endif; ?>
