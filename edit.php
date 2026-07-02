<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Edit Sparepart';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    flash_set('error', 'ID sparepart tidak valid.');
    redirect('gudang.php');
}

$stmt = $pdo->prepare('SELECT id, nama, jumlah, harga, gambar FROM spareparts WHERE id = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$item = $stmt->fetch();

if (!$item) {
    flash_set('error', 'Data sparepart tidak ditemukan.');
    redirect('gudang.php');
}

$errors = [];
$old = [
    'nama' => $item['nama'],
    'jumlah' => $item['jumlah'],
    'harga' => $item['harga'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token keamanan tidak valid. Silakan coba lagi.';
    }

    $old['nama'] = trim($_POST['nama'] ?? '');
    $old['jumlah'] = trim($_POST['jumlah'] ?? '');
    $old['harga'] = trim($_POST['harga'] ?? '');

    if ($old['nama'] === '') {
        $errors[] = 'Nama sparepart wajib diisi.';
    } elseif (strlen($old['nama']) > 100) {
        $errors[] = 'Nama sparepart maksimal 100 karakter.';
    }

    if ($old['jumlah'] === '' || filter_var($old['jumlah'], FILTER_VALIDATE_INT) === false || (int) $old['jumlah'] < 0) {
        $errors[] = 'Jumlah harus berupa angka bulat minimal 0.';
    }

    if ($old['harga'] === '' || !is_numeric($old['harga']) || (float) $old['harga'] < 0) {
        $errors[] = 'Harga harus berupa angka minimal 0.';
    }

    $uploadedImage = null;
    if (!$errors) {
        $uploadedImage = handle_image_upload('gambar', $errors, $item['gambar'] ?? null);
    }

    if (!$errors) {
        $gambarFinal = $uploadedImage ?: ($item['gambar'] ?? null);
        $update = $pdo->prepare('UPDATE spareparts SET nama = :nama, jumlah = :jumlah, harga = :harga, gambar = :gambar WHERE id = :id');
        $update->execute([
            ':nama' => $old['nama'],
            ':jumlah' => (int) $old['jumlah'],
            ':harga' => (float) $old['harga'],
            ':gambar' => $gambarFinal,
            ':id' => $id,
        ]);

        flash_set('success', 'Data sparepart berhasil diperbarui.');
        redirect('gudang.php');
    }
}

$imagePath = sparepart_image_from_record($item);
include __DIR__ . '/includes/header.php';
?>
<section class="form-shell glass-panel">
    <div class="form-header">
        <p class="eyebrow">Update Data</p>
        <h1>Edit Sparepart</h1>
        <p>Perbarui informasi sparepart ID #<?= (int) $item['id']; ?>. Upload gambar baru hanya jika ingin mengganti gambar lama.</p>
    </div>

    <?php if ($errors): ?>
        <div class="alert-error">
            <strong>Periksa kembali input kamu:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="data-form" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">

        <label>
            <span>Nama Sparepart</span>
            <input type="text" name="nama" value="<?= e($old['nama']); ?>" maxlength="100" required>
        </label>

        <label>
            <span>Jumlah Stok</span>
            <input type="number" name="jumlah" value="<?= e((string) $old['jumlah']); ?>" min="0" required>
        </label>

        <label>
            <span>Harga per Item</span>
            <input type="number" name="harga" value="<?= e((string) $old['harga']); ?>" min="0" step="100" required data-price-input data-price-output="harga-preview">
            <small id="harga-preview" class="field-hint">Preview harga akan muncul di sini.</small>
        </label>

        <label class="file-field">
            <span>Gambar Sparepart</span>
            <div class="upload-box <?= $imagePath ? 'has-image' : ''; ?>" id="gambar-preview" <?= $imagePath ? 'style="background-image: linear-gradient(rgba(0,0,0,0.12), rgba(0,0,0,0.38)), url(' . e($imagePath) . ');"' : ''; ?>>
                <strong><?= $imagePath ? 'Gambar Saat Ini' : 'Preview Gambar'; ?></strong>
                <small><?= e(image_upload_rules_text()); ?></small>
            </div>
            <input id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-image-input data-preview-target="gambar-preview" data-allowed="jpg,jpeg,png,webp" data-max-size="2097152">
            <small class="field-hint" data-file-message="gambar">Kosongkan jika tidak ingin mengganti gambar.</small>
        </label>

        <div class="form-actions">
            <a href="gudang.php" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-blue">Update</button>
        </div>
    </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
