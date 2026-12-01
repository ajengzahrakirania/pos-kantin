<?php
// admin/dashboard.php - ringkasan penjualan & stok menipis
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
require_once __DIR__ . "/../config/koneksi.php";
wajib_role('admin');

$hari_ini = ambil_satu(query_stmt($koneksi,
    "SELECT COUNT(*) AS jml, COALESCE(SUM(total_harga), 0) AS omzet
     FROM transaksi WHERE DATE(tanggal) = CURDATE()"));
$jml_produk = ambil_satu(query_stmt($koneksi, "SELECT COUNT(*) AS jml FROM produk"))['jml'];
$menipis = ambil_semua(query_stmt($koneksi,
    "SELECT p.nama_produk, p.stok, p.stok_minimum, p.satuan, k.nama_kategori
     FROM produk p JOIN kategori k ON p.id_kategori = k.id_kategori
     WHERE p.stok <= p.stok_minimum ORDER BY p.stok ASC"));

$judul = "Dashboard";
require_once __DIR__ . "/../includes/header.php";
?>
<h1>Dashboard Admin</h1>
<p>Halo, <?= e($_SESSION['nama']) ?>!</p>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
  <div class="card"><small>Transaksi hari ini</small><h2><?= (int)$hari_ini['jml'] ?></h2></div>
  <div class="card"><small>Omzet hari ini</small><h2><?= rupiah($hari_ini['omzet']) ?></h2></div>
  <div class="card"><small>Total produk</small><h2><?= (int)$jml_produk ?></h2></div>
</div>

<h2>Stok Menipis</h2>
<table>
  <thead><tr><th>Produk</th><th>Kategori</th><th class="right">Stok</th><th class="right">Minimum</th></tr></thead>
  <tbody>
  <?php if (!$menipis): ?><tr><td colspan="4">Semua stok aman.</td></tr><?php endif; ?>
  <?php foreach ($menipis as $m): ?>
    <tr><td><?= e($m['nama_produk']) ?></td><td><?= e($m['nama_kategori']) ?></td>
        <td class="right"><?= (int)$m['stok'] ?> <?= e($m['satuan']) ?></td>
        <td class="right"><?= (int)$m['stok_minimum'] ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
