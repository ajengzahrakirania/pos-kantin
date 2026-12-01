<?php
// admin/produk.php - CRUD 1: daftar produk (JOIN kategori) + pencarian + pagination
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
require_once __DIR__ . "/../config/koneksi.php";
wajib_role('admin');

$per_halaman = 5;
$cari  = trim($_GET['cari'] ?? '');
$like  = "%" . $cari . "%";
$hal   = max(1, (int)($_GET['hal'] ?? 1));

// 1) Hitung total data (untuk jumlah halaman)
$stmt  = query_stmt($koneksi,
    "SELECT COUNT(*) AS total FROM produk WHERE nama_produk LIKE ? OR kode_produk LIKE ?",
    "ss", [$like, $like]);
$total      = (int) ambil_satu($stmt)['total'];
$total_hal  = max(1, (int) ceil($total / $per_halaman));
$hal        = min($hal, $total_hal);
$offset     = ($hal - 1) * $per_halaman;

// 2) Ambil data 1 halaman, JOIN ke tabel kategori
$stmt = query_stmt($koneksi,
    "SELECT p.id_produk, p.kode_produk, p.nama_produk, p.harga_beli, p.harga_jual,
            p.stok, p.stok_minimum, p.satuan, k.nama_kategori
     FROM produk p
     JOIN kategori k ON p.id_kategori = k.id_kategori
     WHERE p.nama_produk LIKE ? OR p.kode_produk LIKE ?
     ORDER BY p.id_produk DESC
     LIMIT ? OFFSET ?",
    "ssii", [$like, $like, $per_halaman, $offset]);
$produk = ambil_semua($stmt);

$judul = "Data Produk";
require_once __DIR__ . "/../includes/header.php";
?>
<h1>Data Produk &amp; Stok</h1>

<div class="card">
  <form method="get" class="baris-form">
    <input type="text" name="cari" placeholder="Cari nama / kode produk..." value="<?= e($cari) ?>">
    <button class="btn" type="submit">Cari</button>
    <a class="btn hijau" href="produk_form.php">+ Tambah Produk</a>
  </form>
</div>

<table>
  <thead>
    <tr><th>Kode</th><th>Nama</th><th>Kategori</th><th class="right">Harga Jual</th>
        <th class="right">Stok</th><th>Aksi</th></tr>
  </thead>
  <tbody>
  <?php if (!$produk): ?>
    <tr><td colspan="6">Data produk tidak ditemukan.</td></tr>
  <?php endif; ?>
  <?php foreach ($produk as $p): ?>
    <tr>
      <td><?= e($p['kode_produk']) ?></td>
      <td><?= e($p['nama_produk']) ?></td>
      <td><?= e($p['nama_kategori']) ?></td>
      <td class="right"><?= rupiah($p['harga_jual']) ?></td>
      <td class="right">
        <?= (int)$p['stok'] ?> <?= e($p['satuan']) ?>
        <?php if ($p['stok'] <= $p['stok_minimum']): ?><span class="badge habis">Menipis</span><?php endif; ?>
      </td>
      <td>
        <div class="baris-form">
          <a class="btn kecil" href="produk_form.php?id=<?= (int)$p['id_produk'] ?>">Edit</a>
          <form method="post" action="produk_hapus.php"
                onsubmit="return confirm('Hapus produk ini?');">
            <input type="hidden" name="id_produk" value="<?= (int)$p['id_produk'] ?>">
            <button class="btn kecil merah" type="submit">Hapus</button>
          </form>
        </div>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<div class="paging" style="margin-top:12px">
  <?php for ($i = 1; $i <= $total_hal; $i++): ?>
    <a class="<?= $i === $hal ? 'aktif' : '' ?>"
       href="?hal=<?= $i ?>&cari=<?= urlencode($cari) ?>"><?= $i ?></a>
  <?php endfor; ?>
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
