<?php
$title = "Katalog Produk Barang";
include "includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Katalog Produk</h2>
    <span class="text-muted" id="info-total"></span>
</div>

<!-- Indikator Loading -->
<div id="loading" class="text-center my-4 d-none">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Memuat...</span>
    </div>
    <p class="mt-2 text-muted">Memuat data produk...</p>
</div>

<!-- Pesan Error -->
<div id="error-box" class="alert alert-danger d-none"></div>

<!-- Container Daftar Produk -->
<div id="produk-list" class="row g-4"></div>

<!-- Container Navigasi Pagination -->
<nav class="mt-4">
    <ul id="pagination" class="pagination justify-content-center"></ul>
</nav>

<script>
const produkList = document.getElementById('produk-list');
const pagination = document.getElementById('pagination');
const loadingEl  = document.getElementById('loading');
const errorBox   = document.getElementById('error-box');
const infoTotal  = document.getElementById('info-total');

function formatRupiah(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}

async function loadProduk(page = 1) {
    loadingEl.classList.remove('d-none');
    errorBox.classList.add('d-none');
    produkList.innerHTML = '';

    try {
        const response = await fetch(`api/produk.php?page=${page}`);
        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }

        const result = await response.json();
        if (result.status !== 'success') {
            throw new Error(result.message || 'Respons server tidak valid.');
        }

        infoTotal.textContent = `Total: ${result.total_data} barang`;

        if (result.data.length === 0) {
            produkList.innerHTML = `<div class="col-12"><div class="alert alert-info">Belum ada data barang.</div></div>`;
        } else {
            result.data.forEach(item => {
                const imgSrc = (item.gambar && item.gambar !== 'default.png')
                    ? `uploads/${item.gambar}`
                    : `https://via.placeholder.com/400x250?text=${encodeURIComponent(item.nama_barang)}`;

                const col = document.createElement('div');
                col.className = 'col-md-4';
                col.innerHTML = `
                    <div class="card h-100 shadow-sm">
                        <img src="${imgSrc}" class="card-img-top" alt="${item.nama_barang}" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary align-self-start mb-2">${item.kategori}</span>
                            <h5 class="card-title">${item.nama_barang}</h5>
                            <p class="card-text fw-bold text-primary mb-1">${formatRupiah(item.harga)}</p>
                            <small class="text-muted mt-auto">Stok tersedia: ${item.stok}</small>
                        </div>
                    </div>
                `;
                produkList.appendChild(col);
            });
        }

        renderPagination(result.page, result.total_pages);
    } catch (err) {
        errorBox.textContent = 'Gagal memuat data: ' + err.message;
        errorBox.classList.remove('d-none');
    } finally {
        loadingEl.classList.add('d-none');
    }
}

function renderPagination(currentPage, totalPages) {
    pagination.innerHTML = '';
    if (totalPages <= 1) return;

    // Tombol Previous
    const prevLi = document.createElement('li');
    prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
    prevLi.innerHTML = `<button class="page-link" type="button">Sebelumnya</button>`;
    prevLi.addEventListener('click', () => {
        if (currentPage > 1) loadProduk(currentPage - 1);
    });
    pagination.appendChild(prevLi);

    // Nomor halaman
    for (let i = 1; i <= totalPages; i++) {
        const li = document.createElement('li');
        li.className = `page-item ${i === currentPage ? 'active' : ''}`;
        li.innerHTML = `<button class="page-link" type="button">${i}</button>`;
        li.addEventListener('click', () => loadProduk(i));
        pagination.appendChild(li);
    }

    // Tombol Next
    const nextLi = document.createElement('li');
    nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
    nextLi.innerHTML = `<button class="page-link" type="button">Selanjutnya</button>`;
    nextLi.addEventListener('click', () => {
        if (currentPage < totalPages) loadProduk(currentPage + 1);
    });
    pagination.appendChild(nextLi);
}

// Muat halaman 1 saat pertama dibuka
loadProduk(1);
</script>
<?php include "includes/footer.php"; ?>