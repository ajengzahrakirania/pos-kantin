<?php
// admin/transaksi.php - riwayat transaksi (JOIN 4 tabel) + pagination
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
require_once __DIR__ . "/../config/koneksi.php";
wajib_role('admin');

$per_halaman = 10;
$hal = max(1, (int)($_GET['hal'] ?? 1));

$total     = (int) ambil_satu(query_stmt($koneksi, "SELECT COUNT(*) AS total FROM detail_transaksi"))['total'];
$total_hal = max(1, (int) ceil($total / $per_halaman));
$hal       = min($hal, $total_hal);
$offset    = ($hal - 1) * $per_halaman;

$stmt = query_stmt($koneksi,
    "SELECT t.no_invoice, t.tanggal, u.nama_lengkap AS kasir, p.nama_produk,
            d.jumlah, d.harga_satuan, d.subtotal, t.metode_bayar
     FROM transaksi t
     JOIN users u            ON t.id_user = u.id_user
     JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
     JOIN produk p           ON d.id_produk = p.id_produk
     ORDER BY t.tanggal DESC, d.id_detail DESC
     LIMIT ? OFFSET ?",
    "ii", [$per_halaman, $offset]);
$rows = ambil_semua($stmt);

$judul = "Riwayat Transaksi";
require_once __DIR__ . "/../includes/header.php";
?>
<h1>Riwayat Transaksi</h1>
<a href="cetak_rekap.php" target="_blank" style="background: #28a745; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 10px;">
    🖨️ Cetak Rekap Penjualan
</a>
<table>
  <thead>
    <tr><th>Invoice</th><th>Tanggal</th><th>Kasir</th><th>Produk</th>
        <th class="right">Jumlah</th><th class="right">Harga</th><th class="right">Subtotal</th><th>Bayar</th></tr>
  </thead>
  <tbody>
  <?php if (!$rows): ?><tr><td colspan="8">Belum ada transaksi.</td></tr><?php endif; ?>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['no_invoice']) ?></td>
      <td><?= e($r['tanggal']) ?></td>
      <td><?= e($r['kasir']) ?></td>
      <td><?= e($r['nama_produk']) ?></td>
      <td class="right"><?= (int)$r['jumlah'] ?></td>
      <td class="right"><?= rupiah($r['harga_satuan']) ?></td>
      <td class="right"><?= rupiah($r['subtotal']) ?></td>
      <td><?= e(strtoupper($r['metode_bayar'])) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<div class="paging" style="margin-top:12px">
  <?php for ($i = 1; $i <= $total_hal; $i++): ?>
    <a class="<?= $i === $hal ? 'aktif' : '' ?>" href="?hal=<?= $i ?>"><?= $i ?></a>
  <?php endfor; ?>
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
