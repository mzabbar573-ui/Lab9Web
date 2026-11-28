<?php
require_once __DIR__ . '/../../config/database.php';

$sql = "SELECT * FROM data_barang";
$result = mysqli_query($conn, $sql);
?>

<div class="main">
    <h2>Data Barang</h2>

    <p>
        <a href="/project_baru_lab8/barang/tambah" class="btn-tambah">
            + Tambah Barang
        </a>
    </p>

    <table>
        <tr>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img
                                src="/project_baru_lab8/gambar/<?php echo rawurlencode(basename($row['gambar'])); ?>"
                                alt="<?php echo htmlspecialchars($row['nama']); ?>"
                                width="80"
                            >
                        <?php endif; ?>
                    </td>

                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                    <td><?php echo htmlspecialchars($row['harga_jual']); ?></td>
                    <td><?php echo htmlspecialchars($row['harga_beli']); ?></td>
                    <td><?php echo htmlspecialchars($row['stok']); ?></td>

                    <td>
                        <a href="/project_baru_lab8/barang/ubah?id=<?php echo $row['id_barang']; ?>">
                            Ubah
                        </a>
                        |
                        <a
                            href="/project_baru_lab8/barang/hapus?id=<?php echo $row['id_barang']; ?>"
                            onclick="return confirm('Yakin ingin menghapus barang ini?')"
                        >
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">Belum ada data barang.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>
