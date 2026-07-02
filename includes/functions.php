<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const IMAGE_UPLOAD_MAX_SIZE = 2 * 1024 * 1024; // 2 MB
const IMAGE_UPLOAD_ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
const IMAGE_UPLOAD_ALLOWED_MIME = [
    'jpg' => ['image/jpeg', 'image/pjpeg'],
    'jpeg' => ['image/jpeg', 'image/pjpeg'],
    'png' => ['image/png'],
    'webp' => ['image/webp'],
];

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah($number): string
{
    return 'Rp ' . number_format((float) $number, 0, ',', '.');
}

function redirect(string $url): never
{
    header("Location: {$url}");
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
    return trim($text, '-');
}

function sparepart_image(int $id, string $nama): ?string
{
    $filename = sparepart_image_filename($id, $nama);
    $relativePath = 'assets/img/' . $filename;
    $absolutePath = __DIR__ . '/../' . $relativePath;

    return file_exists($absolutePath) ? $relativePath : null;
}

function sparepart_image_filename(int $id, string $nama): string
{
    return 'Gambar-' . $id . '-' . slugify($nama) . '.png';
}

function is_safe_uploaded_image_name(?string $filename): bool
{
    if (!$filename) {
        return false;
    }

    return str_starts_with($filename, 'uploads/')
        && !str_contains($filename, '..')
        && preg_match('/^uploads\/[a-zA-Z0-9._-]+$/', $filename) === 1;
}

function sparepart_image_from_record(array $item): ?string
{
    $gambar = $item['gambar'] ?? null;

    if (is_safe_uploaded_image_name($gambar)) {
        $relativePath = 'assets/img/' . $gambar;
        $absolutePath = __DIR__ . '/../' . $relativePath;

        if (file_exists($absolutePath)) {
            return $relativePath;
        }
    }

    return sparepart_image((int) $item['id'], (string) $item['nama']);
}

function delete_uploaded_image(?string $filename): void
{
    if (!is_safe_uploaded_image_name($filename)) {
        return;
    }

    $absolutePath = __DIR__ . '/../assets/img/' . $filename;
    if (is_file($absolutePath)) {
        @unlink($absolutePath);
    }
}

function image_upload_rules_text(): string
{
    return 'Format gambar: JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.';
}

function handle_image_upload(string $fieldName, array &$errors, ?string $oldImage = null): ?string
{
    if (!isset($_FILES[$fieldName]) || !is_array($_FILES[$fieldName])) {
        return null;
    }

    $file = $_FILES[$fieldName];

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errors[] = 'Upload gambar gagal. Silakan pilih file lain.';
        return null;
    }

    if (($file['size'] ?? 0) > IMAGE_UPLOAD_MAX_SIZE) {
        $errors[] = 'Ukuran gambar maksimal 2 MB.';
        return null;
    }

    $originalName = (string) ($file['name'] ?? '');
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (!in_array($extension, IMAGE_UPLOAD_ALLOWED_EXTENSIONS, true)) {
        $errors[] = 'Format gambar harus JPG, JPEG, PNG, atau WEBP.';
        return null;
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        $errors[] = 'File gambar tidak valid.';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($tmpPath) ?: '';

    if (!in_array($mimeType, IMAGE_UPLOAD_ALLOWED_MIME[$extension], true)) {
        $errors[] = 'Isi file tidak sesuai dengan format gambar yang diizinkan.';
        return null;
    }

    if (@getimagesize($tmpPath) === false) {
        $errors[] = 'File yang diupload bukan gambar valid.';
        return null;
    }

    $uploadDir = __DIR__ . '/../assets/img/uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        $errors[] = 'Folder upload tidak bisa dibuat.';
        return null;
    }

    $safeFilename = 'Gambar-upload-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
    $storedFilename = 'uploads/' . $safeFilename;
    $targetPath = $uploadDir . '/' . $safeFilename;

    if (!move_uploaded_file($tmpPath, $targetPath)) {
        $errors[] = 'Gambar gagal disimpan ke folder upload.';
        return null;
    }

    delete_uploaded_image($oldImage);

    return $storedFilename;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function flash_get(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
