<?php
$judulHalaman = isset($judulHalaman) ? $judulHalaman : 'SIM-LAB';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($judulHalaman); ?> | SIM-LAB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="style.css?v=inter-20261214">
    <script src="script.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="brand">
        <img src="assets/Lambang%20HIMAKOM%20Universitas%20Lampung.png" alt="Logo HIMAKOM Universitas Lampung" width="56" height="56">
        <div>
            <p class="eyebrow">Sistem Peminjaman Inventaris</p>
            <a class="brand-name" href="dashboard.php">SIM-LAB</a>
        </div>
    </div>
    <?php if (!empty($_SESSION['user'])): ?>
        <nav class="site-nav" aria-label="Navigasi utama">
            <a<?= tautanAktif('dashboard.php'); ?> href="dashboard.php">Dashboard</a>
            <a<?= tautanAktif('index.php'); ?> href="index.php">Data Peminjaman</a>
            <a href="tambah.php">Tambah Data</a>
            <a class="nav-logout" href="logout.php">Keluar</a>
        </nav>
    <?php endif; ?>
</header>
