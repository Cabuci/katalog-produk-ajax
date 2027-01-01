document.addEventListener("DOMContentLoaded", () => {
  // Konfirmasi hapus data di panel admin
  document.querySelectorAll("[data-confirm-hapus]").forEach((el) => {
    el.addEventListener("click", (e) => {
      const pesan = el.getAttribute("data-confirm-hapus") || "Yakin ingin menghapus data ini?";
      if (!confirm(pesan)) {
        e.preventDefault();
      }
    });
  });

  // Cegah double-submit saat form dikirim
  document.querySelectorAll("form").forEach((form) => {
    form.addEventListener("submit", () => {
      const btn = form.querySelector('button[type="submit"]');
      if (btn) {
        btn.disabled = true;
      }
    });
  });
});