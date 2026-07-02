<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Selamat Datang';
include __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
    <div class="hero-content">
        <p class="eyebrow">Manajemen Toko Sparepart Motor</p>
        <h1>Selamat Datang Bos!</h1>
        <p class="hero-desc">
            Kelola data stok sparepart motor dengan tampilan gelap elegan, fitur CRUD,
            pencarian, serta paginasi sederhana berbasis PHP dan SQL.
        </p>
        <div class="hero-actions">
            <a href="tentang.php" class="btn btn-light">Tentang Kami</a>
            <a href="gudang.php" class="btn btn-dark">Cek Gudang</a>
        </div>
    </div>
</section>

<section class="feature-grid">
    <article class="feature-card glass-panel hover-lift">
        <span class="feature-icon">🛠️</span>
        <h2>CRUD Sparepart</h2>
        <p>Tambah, lihat, ubah, serta hapus data sparepart secara aman menggunakan prepared statement.</p>
    </article>
    <article class="feature-card glass-panel hover-lift">
        <span class="feature-icon">🔎</span>
        <h2>Search Cepat</h2>
        <p>Temukan sparepart berdasarkan nama barang tanpa perlu membuka seluruh data satu per satu.</p>
    </article>
    <article class="feature-card glass-panel hover-lift">
        <span class="feature-icon">📦</span>
        <h2>Pagination</h2>
        <p>Data gudang dibagi per halaman agar tampilan tetap rapi meskipun jumlah barang semakin banyak.</p>
    </article>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
