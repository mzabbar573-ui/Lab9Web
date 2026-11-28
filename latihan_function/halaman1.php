<?php
require_once __DIR__ . '/helpers.php';

$celcius = 30;
$nilai = 80;

$fahrenheit = konversiCelciusKeFahrenheit($celcius);
$predikat = tentukanStatusNilai($nilai);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman 1 - Function PHP</title>
</head>
<body>

    <h2>Penggunaan Function PHP</h2>

    <h3>1. Konversi Suhu</h3>
    <p>Celcius: <?php echo $celcius; ?> °C</p>
    <p>Fahrenheit: <?php echo $fahrenheit; ?> °F</p>

    <h3>2. Status Nilai</h3>
    <p>Nilai: <?php echo $nilai; ?></p>
    <p>Predikat: <?php echo $predikat; ?></p>

    <a href="halaman2.php">Ke Halaman 2</a>

</body>
</html>