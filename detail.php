<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Detail Sparepart';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    flash_set('error', 'ID sparepart tidak valid.');
    redirect('gudang.php');
}

$stmt = $pdo->prepare('SELECT id, nama, jumlah, harga, gambar, created_at, updated_at FROM spareparts WHERE id = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$item = $stmt->fetch();

if (!$item) {
    flash_set('error', 'Data sparepart tidak ditemukan.');
    redirect('gudang.php');
}

$imagePath = sparepart_image_from_record($item);
include __DIR__ . '/includes/header.php';
?>
<section class="detail-shell glass-panel">
    <div class="detail-image">
        <?php if ($imagePath): ?>
            <img src="<?= e($imagePath); ?>" alt="<?= e($item['nama']); ?>">
        <?php else: ?>
            <div class="image-placeholder large">
                <span>IMG</span>
                <small><?= e(sparepart_image_filename((int) $item['id'], $item['nama'])); ?></small>
            </div>
        <?php endif; ?>
    </div>

    <div class="detail-content">
        <p class="eyebrow">Detail Sparepart</p>
        <h1><?= e($item['nama']); ?></h1>
        <div class="detail-stats">
            <div>
                <span>ID Barang</span>
                <strong>#<?= (int) $item['id']; ?></strong>
            </div>
            <div>
                <span>Jumlah Stok</span>
                <strong><?= (int) $item['jumlah']; ?></strong>
            </div>
            <div>
                <span>Harga per Item</span>
                <strong><?= rupiah($item['harga']); ?></strong>
            </div>
        </div>

        <?php if (!empty($item['gambar'])): ?>
            <p class="hint-text">
                Gambar tersimpan di <code>assets/img/<?= e($item['gambar']); ?></code>.
            </p>
        <?php else: ?>
            <p class="hint-text">
                Jika tidak upload gambar, sistem tetap bisa memakai placeholder manual. Masukkan file
                <code><?= e(sparepart_image_filename((int) $item['id'], $item['nama'])); ?></code>
                ke folder <code>assets/img</code>.
            </p>
        <?php endif; ?>

        <div class="form-actions left">
            <a href="gudang.php" class="btn btn-light">← Kembali</a>
            <a href="edit.php?id=<?= (int) $item['id']; ?>" class="btn btn-blue">Edit Data</a>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
