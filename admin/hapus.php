<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $conn->prepare("SELECT gambar FROM produk WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $produk = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($produk) {
        if ($produk['gambar'] !== 'default.png' && file_exists("../uploads/" . $produk['gambar'])) {
            unlink("../uploads/" . $produk['gambar']);
        }
        $del = $conn->prepare("DELETE FROM produk WHERE id = ?");
        $del->bind_param("i", $id);
        $del->execute();
        $del->close();
    }
}

header("Location: index.php");
exit;
?>
