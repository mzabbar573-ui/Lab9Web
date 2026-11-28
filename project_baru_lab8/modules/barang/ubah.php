<?php
require_once __DIR__ . '/../../config/database.php';

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] === 0) {
        $filename = str_replace(' ', '_', basename($_FILES['file_gambar']['name']));
        $destination = __DIR__ . '/../../gambar/' . $filename;

        if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $destination)) {
            $gambar = 'gambar/' . $filename;

            $sql = "UPDATE data_barang
                    SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?, gambar=?
                    WHERE id_barang=?";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param(
                $stmt, "ssssssi",
                $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar, $id
            );
        }
    }

    if (!isset($stmt)) {
        $sql = "UPDATE data_barang
                SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?
                WHERE id_barang=?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt, "sssssi",
            $nama, $kategori, $harga_jual, $harga_beli, $stok, $id
        );
    }

    if (mysqli_stmt_execute($stmt)) {
        header("Location: /project_baru_lab8/");
        exit;
    } else {
        echo "Gagal mengubah data: " . htmlspecialchars(mysqli_error($conn));
    }
}

if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
    die("ID barang tidak valid.");
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM data_barang WHERE id_barang = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Data barang tidak ditemukan.");
}

$data = mysqli_fetch_assoc($result);

function is_select($var, $val) {
    return $var == $val ? 'selected' : '';
}
?>

<div class="main">
    <h2>Ubah Barang</h2>

    <form method="post"
          action="/project_baru_lab8/barang/ubah?id=<?php echo $id; ?>"
          enctype="multipart/form-data">

        <div class="input">
            <label>Nama Barang</label>
            <input type="text" name="nama"
                   value="<?php echo htmlspecialchars($data['nama']); ?>" required>
        </div>

        <div class="input">
            <label>Kategori</label>
            <select name="kategori">
                <option value="Komputer" <?php echo is_select('Komputer', $data['kategori']); ?>>Komputer</option>
                <option value="Elektronik" <?php echo is_select('Elektronik', $data['kategori']); ?>>Elektronik</option>
                <option value="Hand Phone" <?php echo is_select('Hand Phone', $data['kategori']); ?>>Hand Phone</option>
            </select>
        </div>

        <div class="input">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual"
                   value="<?php echo htmlspecialchars($data['harga_jual']); ?>" required>
        </div>

        <div class="input">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli"
                   value="<?php echo htmlspecialchars($data['harga_beli']); ?>" required>
        </div>

        <div class="input">
            <label>Stok</label>
            <input type="number" name="stok"
                   value="<?php echo htmlspecialchars($data['stok']); ?>" required>
        </div>

        <div class="input">
            <label>File Gambar Baru (opsional)</label>
            <input type="file" name="file_gambar" accept="image/*">
        </div>

        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="submit">
            <button type="submit" name="submit">Simpan Perubahan</button>
        </div>
    </form>
</div>
