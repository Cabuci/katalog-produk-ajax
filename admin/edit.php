<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$produk) {
    header("Location: index.php");
    exit;
}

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

    $nama_file_gambar = $produk['gambar'];

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['gambar'];
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        $max_size = 2 * 1024 * 1024;
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Gagal mengunggah gambar baru.";
        } elseif (!in_array($ext, $allowed_ext)) {
            $errors[] = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
        } elseif ($file['size'] > $max_size) {
            $errors[] = "Ukuran gambar maksimal 2 MB.";
        } else {
            $nama_baru = uniqid('prod_') . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], "../uploads/" . $nama_baru)) {
                if ($produk['gambar'] !== 'default.png' && file_exists("../uploads/" . $produk['gambar'])) {
                    unlink("../uploads/" . $produk['gambar']);
                }
                $nama_file_gambar = $nama_baru;
            } else {
                $errors[] = "Gagal menyimpan gambar baru.";
            }
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE produk SET nama_barang=?, kategori=?, harga=?, stok=?, gambar=? WHERE id=?");
        $harga_int = (int)$harga;
        $stok_int  = (int)$stok;
        $stmt->bind_param("ssiisi", $nama_barang, $kategori, $harga_int, $stok_int, $nama_file_gambar, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

$title = "Edit Barang";
include "../includes/header.php";
?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">Edit Barang</h4>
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
                        <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($produk['nama_barang']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($produk['kategori']) ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" min="0" value="<?= (int)$produk['harga'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" min="0" value="<?= (int)$produk['stok'] ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ganti Gambar (Opsional, Maks 2MB)</label>
                        <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <small class="text-muted">Gambar saat ini: <?= htmlspecialchars($produk['gambar']) ?></small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">Perbarui</button>
                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
