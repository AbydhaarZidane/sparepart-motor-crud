<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash_set('error', 'Aksi hapus hanya bisa dilakukan melalui tombol hapus.');
    redirect('gudang.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    flash_set('error', 'Token keamanan tidak valid. Data tidak dihapus.');
    redirect('gudang.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    flash_set('error', 'ID sparepart tidak valid.');
    redirect('gudang.php');
}

$find = $pdo->prepare('SELECT gambar FROM spareparts WHERE id = :id');
$find->bindValue(':id', $id, PDO::PARAM_INT);
$find->execute();
$item = $find->fetch();

$stmt = $pdo->prepare('DELETE FROM spareparts WHERE id = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

if ($item && $stmt->rowCount() > 0) {
    delete_uploaded_image($item['gambar'] ?? null);
}

flash_set('success', 'Data sparepart berhasil dihapus.');
redirect('gudang.php');
