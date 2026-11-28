<?php

require_once __DIR__ . '/../../config/database.php';

if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
    die("ID barang tidak valid.");
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM data_barang WHERE id_barang = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: /project_baru_lab8/");
    exit;
} else {
    echo "Gagal menghapus data.";
}

?>
