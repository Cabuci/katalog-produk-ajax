CREATE DATABASE IF NOT EXISTS db_toko_sparepart;
USE db_toko_sparepart;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

-- Password akun admin pengujian: admin123 (di-hash menggunakan password_hash BCRYPT)
INSERT INTO users (username, password, nama_lengkap) VALUES
('admin', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeF6l7/t4iI3s.n7k2C4X0z4u0H1o2S3a', 'Administrator');

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    gambar VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 8 data awal (syarat minimal 6)
INSERT INTO produk (nama_barang, kategori, harga, stok, gambar) VALUES
('Kampas Rem Depan Brembo', 'Pengereman', 185000, 15, 'default.png'),
('Master Rem RCB S1 14mm', 'Pengereman', 950000, 8, 'default.png'),
('Shockbreaker Belakang KTC Extreme', 'Kaki-Kaki', 1250000, 5, 'default.png'),
('Kaliper 2 Piston Nissin Samurai', 'Pengereman', 680000, 10, 'default.png'),
('Selang Rem TDR Carbon 90cm', 'Pengereman', 145000, 20, 'default.png'),
('Handle Rem Accossato Adjustable', 'Kontrol', 750000, 6, 'default.png'),
('Rantai Gold TDR 428H', 'Penggerak', 210000, 12, 'default.png'),
('Oli Mesin Motul 5100 10W-40', 'Pelumas', 135000, 30, 'default.png');
