<?php
/**
 * Fresh Laundry POS - Header Template
 */

$pageTitle  = $pageTitle ?? 'Fresh Laundry';
$activeMenu = $activeMenu ?? 'dashboard';

$menuItems = [
    [
        'key'   => 'dashboard',
        'label' => 'Beranda',
        'icon'  => 'house',
        'url'   => url('dashboard')
    ],
    [
        'key'   => 'pelanggan',
        'label' => 'Pelanggan',
        'icon'  => 'people',
        'url'   => url('pelanggan')
    ],
    [
        'key'   => 'transaksi',
        'label' => 'Transaksi',
        'icon'  => 'receipt',
        'url'   => url('transaksi')
    ],
    [
        'key'   => 'riwayat',
        'label' => 'Riwayat Transaksi',
        'icon'  => 'clock-history',
        'url'   => url('transaksi/riwayat')
    ],
    [
        'key'   => 'rekap',
        'label' => 'Rekapitulasi',
        'icon'  => 'bar-chart-line',
        'url'   => url('rekap/konfirmasi')
    ],
];

$topbarIcon = 'grid';
foreach ($menuItems as $item) {
    if ($activeMenu === $item['key']) {
        $topbarIcon = $item['icon'];
        break;
    }
}
if ($activeMenu === 'layanan') {
    $topbarIcon = 'tags';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Fresh Laundry</title>

    <!-- Google Fonts: Sora -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS Fresh Laundry POS -->
    <link href="<?= asset('css/style.css') ?>" rel="stylesheet">
</head>
<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <a href="<?= url('dashboard') ?>" class="brand">
            <span class="brand-mark">
                <img src="<?= asset('images/FRESH%20LAUNDRY.png') ?>" alt="Fresh Laundry" class="brand-logo-img">
            </span>
            <span class="brand-text">
                <span class="brand-title-line">FRESH</span>
                <span class="brand-title-line">LAUNDRY</span>
            </span>
        </a>

        <nav class="sidebar-nav">
            <?php foreach ($menuItems as $item): ?>
                <a href="<?= e($item['url']) ?>"
                   class="nav-link <?= $activeMenu === $item['key'] ? 'active' : '' ?>">
                    <i class="bi bi-<?= e($item['icon']) ?>"></i>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-bottom">
            <a href="<?= url('auth/logout') ?>" class="nav-link logout">
                <i class="bi bi-box-arrow-left"></i>
                <span>Keluar</span>
            </a>
        </div>
    </aside>

    <!-- Overlay Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN WRAPPER -->
    <div class="main-wrapper">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-menu-button" id="mobileMenuBtn" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>

                <span class="topbar-icon">
                    <i class="bi bi-<?= e($topbarIcon) ?>"></i>
                </span>

                <h1><?= e($pageTitle) ?></h1>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <?php if (!empty($flash)): ?>
                <!-- Toast Notification Container (Pojok Kanan Atas, Tidak Menggeser Konten) -->
                <div class="app-toast-container" id="appToastContainer">
                    <div class="app-toast app-toast-<?= e($flash['type']) ?>" id="appToast" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="app-toast-icon">
                            <?php if ($flash['type'] === 'success'): ?>
                                <i class="bi bi-check-circle"></i>
                            <?php elseif ($flash['type'] === 'danger'): ?>
                                <i class="bi bi-exclamation-circle"></i>
                            <?php else: ?>
                                <i class="bi bi-info-circle"></i>
                            <?php endif; ?>
                        </div>
                        <div class="app-toast-message">
                            <?= e($flash['message']) ?>
                        </div>
                        <button type="button" class="app-toast-close" id="closeAppToast" aria-label="Tutup Notifikasi">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
