<?php
// kasir/struk.php - tampilan struk (JOIN users dan produk)
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
require_once __DIR__ . "/../config/koneksi.php";
wajib_login();

$id = (int)($_GET['id'] ?? 0);

$t = ambil_satu(query_stmt($koneksi,
    "SELECT t.no_invoice, t.tanggal, t.total_harga, t.bayar, t.kembalian, t.metode_bayar,
            u.nama_lengkap AS kasir
     FROM transaksi t
     JOIN users u ON t.id_user = u.id_user
     WHERE t.id_transaksi = ?", "i", [$id]));
if (!$t) { set_flash('error', 'Transaksi tidak ditemukan.'); header("Location: pos.php"); exit; }

$detail = ambil_semua(query_stmt($koneksi,
    "SELECT p.nama_produk, d.jumlah, d.harga_satuan, d.subtotal
     FROM detail_transaksi d
     JOIN produk p ON d.id_produk = p.id_produk
     WHERE d.id_transaksi = ?", "i", [$id]));

$judul = "Struk";
require_once __DIR__ . "/../includes/header.php";
?>
<div class="card" style="max-width:420px;margin:auto">
  <h2 style="text-align:center">STRUK PEMBELIAN</h2>
  <p>No: <?= e($t['no_invoice']) ?><br>Tanggal: <?= e($t['tanggal']) ?><br>Kasir: <?= e($t['kasir']) ?></p>
  <table>
    <?php foreach ($detail as $d): ?>
      <tr><td><?= e($d['nama_produk']) ?><br><small><?= (int)$d['jumlah'] ?> x <?= rupiah($d['harga_satuan']) ?></small></td>
          <td class="right"><?= rupiah($d['subtotal']) ?></td></tr>
    <?php endforeach; ?>
    <tr><th>Total</th><th class="right"><?= rupiah($t['total_harga']) ?></th></tr>
    <tr><td>Bayar (<?= e(strtoupper($t['metode_bayar'])) ?>)</td><td class="right"><?= rupiah($t['bayar']) ?></td></tr>
    <tr><td>Kembalian</td><td class="right"><?= rupiah($t['kembalian']) ?></td></tr>
  </table>
  <p style="text-align:center">
    <button class="btn" onclick="window.print()">Cetak</button>
    <a class="btn hijau" href="pos.php">Transaksi Baru</a>
  </p>
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
