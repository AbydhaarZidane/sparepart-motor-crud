<?php

$host = '127.0.0.1';
$dbname = 'sparepart_motor_eas';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die('Koneksi database gagal. Pastikan MySQL aktif, database sudah di-import, dan konfigurasi benar. Detail: ' . htmlspecialchars($e->getMessage()));
}
