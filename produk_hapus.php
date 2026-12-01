<?php
// admin/produk_hapus.php - hapus produk (hanya lewat POST)
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
require_once __DIR__ . "/../config/koneksi.php";
wajib_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_produk'] ?? 0);
    try {
        query_stmt($koneksi, "DELETE FROM produk WHERE id_produk = ?", "i", [$id]);
        set_flash('sukses', 'Produk berhasil dihapus.');
    } catch (mysqli_sql_exception $ex) {
        // Foreign key: produk sudah dipakai di transaksi / barang masuk
        set_flash('error', 'Produk tidak bisa dihapus karena sudah tercatat di transaksi.');
    }
}
header("Location: produk.php");
exit;
