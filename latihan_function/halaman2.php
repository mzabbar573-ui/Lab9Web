<?php
require_once __DIR__ . '/helpers.php';

$harga = 15000;
$jumlah = 3;

$total = hitungTotal($harga, $jumlah);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman 2 - Total Belanja</title>
</head>
<body>

    <h2>Perhitungan Total Belanja</h2>

    <p>Harga Barang: Rp <?php echo number_format($harga, 0, ',', '.'); ?></p>

    <p>Jumlah Barang: <?php echo $jumlah; ?></p>

    <p>Total Belanja: Rp <?php echo number_format($total, 0, ',', '.'); ?></p>

    <a href="halaman1.php">Kembali ke Halaman 1</a>

</body>
</html>
