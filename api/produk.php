<?php
header('Content-Type: application/json; charset=utf-8');
require_once "../config/koneksi.php";

$limit = 3; // Menampilkan 3 barang per halaman agar pagination langsung terlihat dengan 6+ data
$page  = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

try {
    // Hitung total data
    $total_query = $conn->query("SELECT COUNT(*) AS total FROM produk");
    $total_data  = (int)$total_query->fetch_assoc()['total'];
    $total_pages = (int)ceil($total_data / $limit);

    // Ambil data per halaman menggunakan prepared statement
    $stmt = $conn->prepare("SELECT id, nama_barang, kategori, harga, stok, gambar FROM produk ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    $stmt->close();

    echo json_encode([
        'status' => 'success',
        'page' => $page,
        'total_pages' => $total_pages,
        'total_data' => $total_data,
        'data' => $items
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal memuat data produk.'
    ]);
}
?>