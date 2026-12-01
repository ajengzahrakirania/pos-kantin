<?php
// config/koneksi.php - koneksi PHP ke MySQL
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);   // error SQL jadi exception

try {
   $koneksi = mysqli_connect("localhost", "root", "", "db_pos_kantin_lengkap");
    mysqli_set_charset($koneksi, "utf8mb4");
} catch (mysqli_sql_exception $ex) {
    die("Koneksi database gagal: " . $ex->getMessage());
}
