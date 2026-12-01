<?php
session_start();
include '../config/koneksi.php';

// Pastikan yang mengakses adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT t.*, u.nama_lengkap AS nama_kasir 
                                  FROM transaksi t 
                                  JOIN users u ON t.id_user = u.id_user 
                                  ORDER BY t.id_transaksi DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Rekap Penjualan Kantin</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: 0 auto; padding: 10px; color: #000; }
        h2, h4, p { text-align: center; margin: 5px 0; }
        table { width: 100%; font-size: 11px; border-collapse: collapse; margin-top: 10px; }
        th, td { border-bottom: 1px dashed #000; padding: 5px; text-align: left; }
        .center { text-align: center; }
        .right { text-align: right; }
        .footer { margin-top: 15px; text-align: center; font-size: 10px; }
        @media print {
            button { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <h2>KANTIN DIGITAL SMKN 1</h2>
    <p>REKAPITULASI LAPORAN PENJUALAN</p>
    <p style="font-size: 11px;">Tanggal Cetak: <?= date('d-m-Y H:i'); ?></p>
    <hr style="border: 1px dashed #000;">

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Kasir</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grand_total = 0;
            while($row = mysqli_fetch_assoc($query)) { 
                $grand_total += $row['total_bayar'];
            ?>
            <tr>
                <td>#<?= $row['id_transaksi']; ?></td>
                <td><?= htmlspecialchars($row['nama_kasir']); ?></td>
                <td class="right">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <hr style="border: 1px dashed #000;">
    <p class="right" style="font-weight: bold;">TOTAL PENDAPATAN:</p>
    <p class="right" style="font-size: 14px; font-weight: bold;">Rp <?= number_format($grand_total, 0, ',', '.'); ?></p>
    
    <div class="footer">
        <p>--- Laporan Resmi Sistem Kantin ---</p>
    </div>

    <br>
    <div class="center">
        <button onclick="window.print()" style="padding: 5px 15px; cursor: pointer;">Cetak Ulang</button>
    </div>

</body>
</html>