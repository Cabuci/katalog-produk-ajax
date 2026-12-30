<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $kategori    = trim($_POST['kategori'] ?? '');
    $harga       = $_POST['harga'] ?? '';
    $stok        = $_POST['stok'] ?? '';

    if ($nama_barang === '') $errors[] = "Nama barang wajib diisi.";
    if ($kategori === '') $errors[] = "Kategori wajib diisi.";
    if (!is_numeric($harga) || $harga < 0) $errors[] = "Harga harus berupa angka positif.";
    if (!is_numeric($stok) || $stok < 0) $errors[] = "Stok harus berupa angka positif.";

    $nama_file_gambar = 'default.png';

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['gambar'];
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        $max_size = 2 * 1024 * 1024;

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Terjadi kesalahan saat mengunggah gambar.";
        } elseif (!in_array($ext, $allowed_ext)) {
            $errors[] = "Format gambar hanya boleh JPG, JPEG, PNG, atau WEBP.";
        } elseif ($file['size'] > $max_size) {
            $errors[] = "Ukuran gambar maksimal 2 MB.";
        } else {
            $nama_file_gambar = uniqid('prod_') . '.' . $ext;
            $tujuan = "../uploads/" . $nama_file_gambar;
            if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
                $errors[] = "Gagal menyimpan gambar ke server.";
            }
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO produk (nama_barang, kategori, harga, stok, gambar) VALUES (?, ?, ?, ?, ?)");
        $harga_int = (int)$harga;
        $stok_int  = (int)$stok;
        $stmt->bind_param("ssiis", $nama_barang, $kategori, $harga_int, $stok_int, $nama_file_gambar);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

$title = "Tambah Barang";
include "../includes/header.php";
?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">Tambah Barang Baru</h4>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar Produk (JPG/PNG/WEBP, Maks 2MB)</label>
                        <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Simpan</button>
                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
