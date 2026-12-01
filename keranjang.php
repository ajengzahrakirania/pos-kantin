<?php
// kasir/keranjang.php - tambah / hapus item keranjang (disimpan di $_SESSION['keranjang'])
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
require_once __DIR__ . "/../config/koneksi.php";
wajib_role('kasir');

$aksi = $_POST['aksi'] ?? '';
$id   = (int)($_POST['id_produk'] ?? 0);

if ($aksi === 'tambah') {
    $jumlah = (int)($_POST['jumlah'] ?? 0);
    $p = ambil_satu(query_stmt($koneksi,
        "SELECT nama_produk, stok FROM produk WHERE id_produk = ?", "i", [$id]));

    if ($jumlah < 1) {
        set_flash('error', 'Jumlah minimal 1.');
    } elseif (!$p) {
        set_flash('error', 'Produk tidak ditemukan.');
    } elseif ($p['stok'] <= 0) {
        set_flash('error', 'Stok Habis: ' . $p['nama_produk'] . ' tidak bisa dibeli.');
    } else {
        $di_keranjang = $_SESSION['keranjang'][$id] ?? 0;
        if ($di_keranjang + $jumlah > $p['stok']) {
            set_flash('error', 'Stok tidak cukup. Sisa stok ' . $p['nama_produk'] . ': ' . $p['stok']
                . ' (sudah di keranjang: ' . $di_keranjang . ').');
        } else {
            $_SESSION['keranjang'][$id] = $di_keranjang + $jumlah;
            set_flash('sukses', $p['nama_produk'] . ' ditambahkan ke keranjang.');
        }
    }
} elseif ($aksi === 'hapus') {
    unset($_SESSION['keranjang'][$id]);
} elseif ($aksi === 'kosongkan') {
    unset($_SESSION['keranjang']);
}

header("Location: pos.php");
exit;
