<?php
// includes/header.php - kerangka atas halaman + navbar sesuai role
require_once __DIR__ . "/fungsi.php";
$BASE = "/pos-kantin-lengkap/pos-kantin";
$judul = $judul ?? "POS Kantin";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?> - POS Kantin</title>
  <link rel="stylesheet" href="<?= $BASE ?>/assets/style.css">
</head>
<body>
<nav class="navbar">
  <span class="brand">POS Kantin Digital</span>
 <div class="menu">
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <a href="<?= $BASE ?>/admin/dashboard.php">🌸 Dashboard</a>
            <a href="<?= $BASE ?>/admin/produk.php">🍓 Produk</a>
            <a href="<?= $BASE ?>/admin/transaksi.php">🛍️ Transaksi</a>
        <?php elseif (($_SESSION['role'] ?? '') === 'kasir'): ?>
            <a href="<?= $BASE ?>/kasir/pos.php">🛒 Kasir (POS)</a>
        <?php endif; ?>
        <a href="<?= $BASE ?>/logout.php" class="logout">🚪 Logout (<?= e($_SESSION['nama'] ?? '') ?>)</a>
    </div>
</nav>
<main class="wrap">
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="alert <?= e($_SESSION['flash']['tipe']) ?>"><?= e($_SESSION['flash']['pesan']) ?></div>
  <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
