# Katalog Produk Barang (PHP + MySQL + AJAX)

Aplikasi web sederhana manajemen katalog produk barang untuk memenuhi tugas mata kuliah Pemrograman Web.

## Fitur Utama
- **Autentikasi Admin (SOAL 01):** Login/logout dengan `password_hash()` & `password_verify()`, session management, proteksi halaman admin, serta pemisahan header/footer menggunakan `include`.
- **Database MySQL (SOAL 02):** Berisi tabel `users` dan `produk` dengan 8 data awal.
- **CRUD & Upload Gambar (SOAL 03):** Tambah, edit, dan hapus barang dengan validasi sisi server, pembatasan format/ukuran gambar, konfirmasi hapus, dan *prepared statement*.
- **AJAX Pagination Tanpa jQuery (SOAL 04):** Pagination menggunakan Vanilla JavaScript `fetch()` dengan respons JSON, indikator loading, dan penanganan error.

## Cara Menjalankan Secara Lokal
1. Ekstrak folder `katalog-barang` ke dalam folder `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan Apache dan MySQL.
3. Buka **phpMyAdmin**, lalu *import* file `database.sql`.
4. Sesuaikan kredensial database pada file `config/koneksi.php` jika diperlukan (default: `root`, password kosong).
5. Buka browser dan akses `http://localhost/katalog-barang/`.

## Akun Admin Pengujian
- **Username:** `admin`
- **Password:** `admin123`

*(Catatan: File `config/koneksi.php` dimasukkan ke `.gitignore` agar kredensial produksi tidak ikut terunggah ke GitHub.)*
