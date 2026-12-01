<?php
// kasir/proses_bayar.php - simpan transaksi, validasi stok, kurangi stok (satu transaksi database)
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
require_once __DIR__ . "/../config/koneksi.php";
wajib_role('kasir');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['keranjang'])) {
    set_flash('error', 'Keranjang masih kosong.');
    header("Location: pos.php");
    exit;
}

$metode = $_POST['metode_bayar'] ?? 'tunai';
if (!in_array($metode, ['tunai', 'qris', 'transfer'], true)) $metode = 'tunai';
$bayar = (float)($_POST['bayar'] ?? 0);

mysqli_begin_transaction($koneksi);
try {
    $total = 0;
    $items = [];

    // 1) Cek stok setiap item (FOR UPDATE mengunci baris selama transaksi)
    foreach ($_SESSION['keranjang'] as $id => $qty) {
        $p = ambil_satu(query_stmt($koneksi,
            "SELECT id_produk, nama_produk, harga_jual, stok FROM produk WHERE id_produk = ? FOR UPDATE",
            "i", [$id]));
        if (!$p) {
            throw new Exception("Produk tidak ditemukan.");
        }
        if ($qty > $p['stok']) {
            throw new Exception("Stok " . $p['nama_produk'] . " tidak cukup (sisa " . $p['stok'] . ").");
        }
        $total   += $p['harga_jual'] * $qty;
        $items[]  = ['id' => $id, 'qty' => $qty, 'harga' => $p['harga_jual']];
    }

    // 2) Validasi pembayaran
    if ($bayar < $total) {
    throw new Exception("Uang pembayaran kurang " . rupiah($total - $bayar) . ".");
}
    $kembalian  = $bayar - $total;
    $no_invoice = "INV-" . date("YmdHis") . "-" . rand(100, 999);

    // 3) Simpan header transaksi
    query_stmt($koneksi,
        "INSERT INTO transaksi (id_user, no_invoice, tanggal, total_harga, bayar, kembalian, metode_bayar)
         VALUES (?, ?, NOW(), ?, ?, ?, ?)",
        "isddds", [$_SESSION['id_user'], $no_invoice, $total, $bayar, $kembalian, $metode]);
    $id_transaksi = mysqli_insert_id($koneksi);

    // 4) Simpan detail + kurangi stok
    foreach ($items as $it) {
        query_stmt($koneksi,
            "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, harga_satuan, subtotal)
             VALUES (?, ?, ?, ?, ?)",
            "iiidd", [$id_transaksi, $it['id'], $it['qty'], $it['harga'], $it['harga'] * $it['qty']]);
        query_stmt($koneksi,
            "UPDATE produk SET stok = stok - ? WHERE id_produk = ?",
            "ii", [$it['qty'], $it['id']]);
    }

    mysqli_commit($koneksi);               // semua berhasil -> simpan permanen
    unset($_SESSION['keranjang']);
    header("Location: struk.php?id=" . $id_transaksi);
    exit;

} catch (Exception $ex) {
    mysqli_rollback($koneksi);             // ada yang gagal -> batalkan semua
    set_flash('error', $ex->getMessage());
    header("Location: pos.php");
    exit;
}
