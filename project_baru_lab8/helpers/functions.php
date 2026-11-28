<?php

function e($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

?>
