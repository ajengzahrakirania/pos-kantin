<?php
// admin/produk_form.php - tambah (tanpa ?id) dan edit (dengan ?id) produk
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
require_once __DIR__ . "/../config/koneksi.php";
wajib_role('admin');

$id = (int)($_GET['id'] ?? $_POST['id_produk'] ?? 0);
$data = ['id_kategori' => '', 'kode_produk' => '', 'nama_produk' => '', 'harga_beli' => '',
         'harga_jual' => '', 'stok' => 0, 'stok_minimum' => 5, 'satuan' => ''];

if ($id > 0) {   // mode edit: isi form dari database
    $row = ambil_satu(query_stmt($koneksi, "SELECT * FROM produk WHERE id_produk = ?", "i", [$id]));
    if (!$row) { set_flash('error', 'Produk tidak ditemukan.'); header("Location: produk.php"); exit; }
    $data = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'id_kategori'  => (int)($_POST['id_kategori'] ?? 0),
        'kode_produk'  => trim($_POST['kode_produk'] ?? ''),
        'nama_produk'  => trim($_POST['nama_produk'] ?? ''),
        'harga_beli'   => (float)($_POST['harga_beli'] ?? 0),
        'harga_jual'   => (float)($_POST['harga_jual'] ?? 0),
        'stok'         => (int)($_POST['stok'] ?? 0),
        'stok_minimum' => (int)($_POST['stok_minimum'] ?? 0),
        'satuan'       => trim($_POST['satuan'] ?? ''),
    ];

    // Validasi
    $error = "";
    if ($data['id_kategori'] <= 0 || $data['kode_produk'] === '' || $data['nama_produk'] === '' || $data['satuan'] === '') {
        $error = "Semua kolom wajib diisi.";
    } elseif ($data['harga_beli'] < 0 || $data['harga_jual'] < 0 || $data['stok'] < 0 || $data['stok_minimum'] < 0) {
        $error = "Harga dan stok tidak boleh negatif.";
    } elseif ($data['harga_jual'] < $data['harga_beli']) {
        $error = "Harga jual tidak boleh lebih kecil dari harga beli.";
    }

    if ($error === "") {
        try {
            if ($id > 0) {
                query_stmt($koneksi,
                    "UPDATE produk SET id_kategori=?, kode_produk=?, nama_produk=?, harga_beli=?,
                            harga_jual=?, stok=?, stok_minimum=?, satuan=? WHERE id_produk=?",
                    "issddiisi", [...array_values($data), $id]);
                set_flash('sukses', 'Produk berhasil diperbarui.');
            } else {
                query_stmt($koneksi,
                    "INSERT INTO produk (id_kategori, kode_produk, nama_produk, harga_beli,
                            harga_jual, stok, stok_minimum, satuan) VALUES (?,?,?,?,?,?,?,?)",
                    "issddiis", array_values($data));
                set_flash('sukses', 'Produk berhasil ditambahkan.');
            }
            header("Location: produk.php");
            exit;
        } catch (mysqli_sql_exception $ex) {
            $error = ($ex->getCode() == 1062) ? "Kode produk sudah dipakai produk lain." : "Gagal menyimpan: " . $ex->getMessage();
        }
    }
    set_flash('error', $error);
}

$kategori = ambil_semua(query_stmt($koneksi, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori"));
$judul = $id > 0 ? "Edit Produk" : "Tambah Produk";
require_once __DIR__ . "/../includes/header.php";
?>
<h1><?= e($judul) ?></h1>
<div class="card" style="max-width:520px">
  <form method="post">
    <input type="hidden" name="id_produk" value="<?= $id ?>">

    <label>Kategori</label>
    <select name="id_kategori" required>
      <option value="">-- pilih kategori --</option>
      <?php foreach ($kategori as $k): ?>
        <option value="<?= (int)$k['id_kategori'] ?>" <?= $k['id_kategori'] == $data['id_kategori'] ? 'selected' : '' ?>>
          <?= e($k['nama_kategori']) ?></option>
      <?php endforeach; ?>
    </select>

    <label>Kode Produk</label>
    <input type="text" name="kode_produk" value="<?= e($data['kode_produk']) ?>" required>
    <label>Nama Produk</label>
    <input type="text" name="nama_produk" value="<?= e($data['nama_produk']) ?>" required>
    <label>Harga Beli</label>
    <input type="number" name="harga_beli" min="0" step="100" value="<?= e($data['harga_beli']) ?>" required>
    <label>Harga Jual</label>
    <input type="number" name="harga_jual" min="0" step="100" value="<?= e($data['harga_jual']) ?>" required>
    <label>Stok</label>
    <input type="number" name="stok" min="0" value="<?= e($data['stok']) ?>" required>
    <label>Stok Minimum</label>
    <input type="number" name="stok_minimum" min="0" value="<?= e($data['stok_minimum']) ?>" required>
    <label>Satuan</label>
    <input type="text" name="satuan" placeholder="pcs / botol / bungkus" value="<?= e($data['satuan']) ?>" required>

    <p><button class="btn hijau" type="submit">Simpan</button>
       <a class="btn abu" href="produk.php">Batal</a></p>
  </form>
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
