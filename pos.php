<?php
// kasir/pos.php - halaman kasir: daftar produk (kiri) + keranjang (kanan)
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
require_once __DIR__ . "/../config/koneksi.php";
wajib_role('kasir');

// Daftar produk (JOIN kategori) + pencarian
$cari = trim($_GET['cari'] ?? '');
$like = "%" . $cari . "%";
$produk = ambil_semua(query_stmt($koneksi,
    "SELECT p.id_produk, p.kode_produk, p.nama_produk, p.harga_jual, p.stok, p.satuan, k.nama_kategori
     FROM produk p
     JOIN kategori k ON p.id_kategori = k.id_kategori
     WHERE p.nama_produk LIKE ? OR p.kode_produk LIKE ?
     ORDER BY p.nama_produk",
    "ss", [$like, $like]));

// Isi keranjang: ambil data terbaru produk dari database
$item = [];
$total = 0;
foreach (($_SESSION['keranjang'] ?? []) as $id => $qty) {
    $p = ambil_satu(query_stmt($koneksi,
        "SELECT id_produk, nama_produk, harga_jual FROM produk WHERE id_produk = ?", "i", [$id]));
    if ($p) {
        $p['qty'] = $qty;
        $p['subtotal'] = $p['harga_jual'] * $qty;
        $total += $p['subtotal'];
        $item[] = $p;
    }
}

$judul = "Kasir";
require_once __DIR__ . "/../includes/header.php";
?>
<h1>Kasir (POS)</h1>
<div class="pos">

  <!-- KIRI: daftar produk -->
  <div>
    <div class="card">
      <form method="get" class="baris-form">
        <input type="text" name="cari" placeholder="Cari produk..." value="<?= e($cari) ?>">
        <button class="btn" type="submit">Cari</button>
      </form>
    </div>
    <table>
      <thead><tr><th>Produk</th><th class="right">Harga</th><th>Stok</th><th>Tambah</th></tr></thead>
      <tbody>
      <?php foreach ($produk as $p): ?>
        <tr>
          <td><?= e($p['nama_produk']) ?><br><small><?= e($p['nama_kategori']) ?> &middot; <?= e($p['kode_produk']) ?></small></td>
          <td class="right"><?= rupiah($p['harga_jual']) ?></td>
          <td>
            <?php if ($p['stok'] > 0): ?><?= (int)$p['stok'] ?> <?= e($p['satuan']) ?>
            <?php else: ?><span class="badge habis">Stok Habis</span><?php endif; ?>
          </td>
          <td>
            <form method="post" action="keranjang.php" class="baris-form">
              <input type="hidden" name="aksi" value="tambah">
              <input type="hidden" name="id_produk" value="<?= (int)$p['id_produk'] ?>">
              <input type="number" name="jumlah" value="1" min="1">
              <button class="btn kecil" type="submit">+ Add</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- KANAN: keranjang -->
  <div class="card">
    <h2>Keranjang</h2>
    <?php if (!$item): ?>
      <p>Keranjang masih kosong.</p>
    <?php else: ?>
      <table>
        <?php foreach ($item as $i): ?>
          <tr>
            <td><?= e($i['nama_produk']) ?><br><small><?= (int)$i['qty'] ?> x <?= rupiah($i['harga_jual']) ?></small></td>
            <td class="right"><?= rupiah($i['subtotal']) ?></td>
            <td>
              <form method="post" action="keranjang.php">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id_produk" value="<?= (int)$i['id_produk'] ?>">
                <button class="btn kecil merah" type="submit">x</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <tr><th>Total</th><th class="right" colspan="2"><?= rupiah($total) ?></th></tr>
      </table>

      <form method="post" action="proses_bayar.php">
        <label>Metode Bayar</label>
        <select name="metode_bayar">
          <option value="tunai">Tunai</option>
          <option value="qris">QRIS</option>
          <option value="transfer">Transfer</option>
        </select>
        <label>Uang Dibayar (untuk tunai)</label>
        <input type="number" name="bayar" min="0" step="100" placeholder="contoh: 50000">
        <p><button class="btn hijau" type="submit">Bayar</button></p>
      </form>
      <form method="post" action="keranjang.php">
        <input type="hidden" name="aksi" value="kosongkan">
        <button class="btn abu kecil" type="submit">Kosongkan keranjang</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
