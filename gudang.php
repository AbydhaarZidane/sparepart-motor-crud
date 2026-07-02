<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Gudang Sparepart';
$search = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

$whereSql = '';
$params = [];

if ($search !== '') {
    $whereSql = 'WHERE nama LIKE :search';
    $params[':search'] = '%' . $search . '%';
}

$countSql = "SELECT COUNT(*) FROM spareparts {$whereSql}";
$countStmt = $pdo->prepare($countSql);
foreach ($params as $key => $value) {
    $countStmt->bindValue($key, $value, PDO::PARAM_STR);
}
$countStmt->execute();
$totalItems = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalItems / $perPage));

if ($page > $totalPages) {
    $queryString = $search !== '' ? '?q=' . urlencode($search) . '&page=' . $totalPages : '?page=' . $totalPages;
    redirect('gudang.php' . $queryString);
}

$listSql = "SELECT id, nama, jumlah, harga, gambar FROM spareparts {$whereSql} ORDER BY id DESC LIMIT :limit OFFSET :offset";
$listStmt = $pdo->prepare($listSql);
foreach ($params as $key => $value) {
    $listStmt->bindValue($key, $value, PDO::PARAM_STR);
}
$listStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$listStmt->execute();
$items = $listStmt->fetchAll();

$flash = flash_get();
include __DIR__ . '/includes/header.php';
?>
<section class="page-heading glass-panel gudang-heading">
    <div>
        <p class="eyebrow">Gudang Sparepart</p>
        <h1>Cek Gudang</h1>
        <p>Kelola stok sparepart motor menggunakan fitur create, read, update, delete, search, dan pagination.</p>
    </div>
    <a href="tambah.php" class="btn btn-accent">+ Tambah Sparepart</a>
</section>

<?php if ($flash): ?>
    <div class="flash <?= e($flash['type']); ?> glass-panel">
        <?= e($flash['message']); ?>
    </div>
<?php endif; ?>

<section class="toolbar glass-panel">
    <form action="gudang.php" method="GET" class="search-form">
        <label for="q" class="sr-only">Cari sparepart</label>
        <input type="text" id="q" name="q" value="<?= e($search); ?>" placeholder="Cari nama sparepart, contoh: oli, kampas, busi...">
        <button class="btn btn-dark" type="submit">Cari</button>
        <?php if ($search !== ''): ?>
            <a href="gudang.php" class="btn btn-light compact">Reset</a>
        <?php endif; ?>
    </form>
    <p class="result-info">Total data: <strong><?= $totalItems; ?></strong></p>
</section>

<?php if (empty($items)): ?>
    <section class="empty-state glass-panel">
        <h2>Data tidak ditemukan</h2>
        <p>Coba gunakan kata kunci lain atau tambahkan sparepart baru.</p>
    </section>
<?php else: ?>
    <section class="parts-grid">
        <?php foreach ($items as $item): ?>
            <?php $imagePath = sparepart_image_from_record($item); ?>
            <article class="part-card glass-panel hover-lift">
                <div class="part-image-wrap">
                    <?php if ($imagePath): ?>
                        <img src="<?= e($imagePath); ?>" alt="<?= e($item['nama']); ?>">
                    <?php else: ?>
                        <div class="image-placeholder">
                            <span>IMG</span>
                            <small><?= e(sparepart_image_filename((int) $item['id'], $item['nama'])); ?></small>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="part-body">
                    <span class="part-id">ID #<?= (int) $item['id']; ?></span>
                    <h2><?= e($item['nama']); ?></h2>
                    <div class="part-meta">
                        <span>Stok: <strong><?= (int) $item['jumlah']; ?></strong></span>
                        <span><?= rupiah($item['harga']); ?></span>
                    </div>
                </div>
                <div class="card-actions">
                    <a href="detail.php?id=<?= (int) $item['id']; ?>" class="btn btn-light compact">Detail</a>
                    <a href="edit.php?id=<?= (int) $item['id']; ?>" class="btn btn-blue compact">Edit</a>
                    <form action="hapus.php" method="POST" data-confirm="Yakin ingin menghapus data ini?">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                        <input type="hidden" name="id" value="<?= (int) $item['id']; ?>">
                        <button type="submit" class="btn btn-red compact">Hapus</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination glass-panel" aria-label="Paginasi gudang">
            <?php
            $queryBase = $search !== '' ? '&q=' . urlencode($search) : '';
            $prevDisabled = $page <= 1 ? 'disabled' : '';
            $nextDisabled = $page >= $totalPages ? 'disabled' : '';
            ?>
            <a class="page-link <?= $prevDisabled; ?>" href="<?= $page > 1 ? 'gudang.php?page=' . ($page - 1) . $queryBase : '#'; ?>">← Prev</a>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a class="page-link <?= $i === $page ? 'active' : ''; ?>" href="gudang.php?page=<?= $i; ?><?= $queryBase; ?>"><?= $i; ?></a>
            <?php endfor; ?>
            <a class="page-link <?= $nextDisabled; ?>" href="<?= $page < $totalPages ? 'gudang.php?page=' . ($page + 1) . $queryBase : '#'; ?>">Next →</a>
        </nav>
    <?php endif; ?>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
