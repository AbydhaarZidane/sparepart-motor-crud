<?php
require_once __DIR__ . '/../config/app.php';
$currentPage = basename($_SERVER['PHP_SELF']);
$title = isset($pageTitle) ? $pageTitle . ' | ' . APP_NAME : APP_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title); ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css'); ?>">
</head>
<body class="<?= $currentPage === 'index.php' ? 'landing-page' : ''; ?>">
    <div class="bg-orb orb-one"></div>
    <div class="bg-orb orb-two"></div>
    <div class="bg-orb orb-three"></div>

    <header class="navbar glass-panel" data-navbar>
        <a href="index.php" class="brand">
            <img src="assets/img/logo.png" alt="Logo" style="height: 48px; width: auto; object-fit: contain;">
            <span>
                <strong><?= e(APP_NAME); ?></strong>
                <small><?= e(APP_TAGLINE); ?></small>
            </span>
        </a>

        <button class="nav-toggle" type="button" data-nav-toggle aria-label="Buka menu navigasi" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="nav-links" data-nav-links aria-label="Navigasi utama">
            <a class="<?= $currentPage === 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
            <a class="<?= $currentPage === 'gudang.php' ? 'active' : ''; ?>" href="gudang.php">Cek Gudang</a>
            <a class="<?= $currentPage === 'tentang.php' ? 'active' : ''; ?>" href="tentang.php">Tentang Kami</a>
        </nav>
    </header>

    <main class="page-shell">
