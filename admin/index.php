<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";

$result = $conn->query("SELECT * FROM produk ORDER BY id DESC");
$title = "Dashboard Admin - Kelola Barang";
include "../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Produk Barang</h3>
    <a href="tambah.php" class="btn btn-success">+ Tambah Barang</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td width="90">
                        <?php
                        $imgPath = "../uploads/" . $row['gambar'];
                        $src = (file_exists($imgPath) && $row['gambar'] !== 'default.png')
                               ? $imgPath
                               : "https://via.placeholder.com/80?text=No+Image";
                        ?>
                        <img src="<?= htmlspecialchars($src) ?>" alt="<?= htmlspecialchars($row['nama_barang']) ?>" class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                    </td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= (int)$row['stok'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus barang <?= htmlspecialchars(addslashes($row['nama_barang'])) ?>?')">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
