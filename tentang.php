<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Tentang Kami';
include __DIR__ . '/includes/header.php';
?>
<section class="page-heading glass-panel" style="display: flex; gap: 40px; align-items: center; justify-content: flex-start; flex-wrap: wrap;">
    <div class="profile-image" style="flex-shrink: 0; width: 180px; height: 180px; border-radius: 50%; overflow: hidden; border: 4px solid rgba(36, 212, 139, 0.3); box-shadow: 0 14px 34px rgba(0,0,0,0.3);">
        <img src="assets/img/foto-gw.png" alt="Foto Profil" style="width: 100%; height: 100%; object-fit: cover; background: rgba(255,255,255,0.05);">
    </div>
    <div class="profile-info" style="flex: 1; min-width: 300px;">
        <p class="eyebrow">Profil Website & Developer</p>
        <h1 style="margin-bottom: 16px; font-size: clamp(2rem, 4vw, 3.5rem);">Tentang Sparepart Boss</h1>
        <p style="margin-bottom: 16px;">
            Website ini merupakan aplikasi manajemen toko sparepart motor berbasis PHP dan SQL.
            Aplikasi dibuat sebagai pemenuhan tugas EAS mata kuliah Pemrograman Web.
        </p>
        <div style="display: inline-block; padding: 12px 20px; border-radius: 16px; background: rgba(36, 212, 139, 0.12); border: 1px solid rgba(36, 212, 139, 0.25);">
            <p style="margin: 0; color: #baffd7; font-weight: 700; font-size: 1.05rem;">
                👨‍💻 Abydhaar Zidane Mustaqim (NPM 24081010007)
            </p>
        </div>
    </div>
</section>

<section class="about-layout">
    <article class="glass-panel about-card hover-lift">
        <h2>Tujuan Website</h2>
        <p>
            Sistem ini membantu pemilik toko dalam mencatat stok sparepart, memantau jumlah barang,
            serta melihat harga per item secara lebih terstruktur dibanding pencatatan manual.
        </p>
    </article>

    <article class="glass-panel about-card hover-lift">
        <h2>Fitur Utama</h2>
        <ul class="check-list">
            <li>Landing page dengan tampilan glassmorphism.</li>
            <li>CRUD data sparepart motor.</li>
            <li>Pencarian data berdasarkan nama sparepart.</li>
            <li>Paginasi agar data gudang lebih mudah dibaca.</li>
            <li>Prepared statement PDO untuk mengurangi risiko SQL injection.</li>
        </ul>
    </article>

    <article class="glass-panel about-card hover-lift">
        <h2>Catatan Gambar</h2>
        <p>
            Gambar sparepart memakai sistem placeholder. Jika ingin menambahkan gambar sendiri,
            simpan file PNG ke folder <code>assets/img</code> dengan nama sesuai format yang muncul pada detail barang.
        </p>
    </article>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
