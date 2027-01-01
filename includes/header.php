<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_url = "/katalog-barang"; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Katalog Sparepart Motor' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/custom.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $base_url ?>/index.php">Katalog Barang</a>
        <div class="ms-auto">
            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                <a href="<?= $base_url ?>/admin/index.php" class="btn btn-outline-light btn-sm me-2">Dashboard Admin</a>
                <a href="<?= $base_url ?>/admin/logout.php" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="<?= $base_url ?>/admin/login.php" class="btn btn-primary btn-sm">Login Admin</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container flex-grow-1">
