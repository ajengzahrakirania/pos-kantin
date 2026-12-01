<?php
// includes/fungsi.php - fungsi bantu yang dipakai di banyak halaman

// Escape output supaya aman dari XSS
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Format angka jadi Rupiah: 15000 -> Rp 15.000
function rupiah($angka) {
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}

// Pesan sekali tampil (flash message)
function set_flash($tipe, $pesan) {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

// Prepared statement dalam satu baris
// contoh: query_stmt($koneksi, "SELECT * FROM produk WHERE id_produk = ?", "i", [$id]);
function query_stmt($koneksi, $sql, $types = "", $params = []) {
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($types !== "") {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    return $stmt;
}

// Ambil semua baris hasil SELECT
function ambil_semua($stmt) {
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// Ambil satu baris hasil SELECT (null jika kosong)
function ambil_satu($stmt) {
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: null;
}
