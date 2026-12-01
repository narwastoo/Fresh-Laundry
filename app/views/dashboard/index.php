<?php
require_once __DIR__ . '/../templates/header.php';
?>

<!-- BANNER SAPAAN -->
<section class="dashboard-hero">
    <div class="hero-content">
        <h1><?= e($sapaan) ?></h1>
    </div>

    <div class="hero-illustration">
        <i class="bi bi-water"></i>
    </div>
</section>

<!-- 3 KARTU STATISTIK UTAMA (TANPA DALAM PROSES) -->
<div class="row g-3 dashboard-stats">

    <!-- 1. Total Pelanggan -->
    <div class="col-12 col-md-4">
        <a href="<?= url('pelanggan') ?>" class="stat-card-link">
            <div class="stat-card stat-customer">
                <div class="stat-title">Total Pelanggan</div>
                <div class="stat-value">
                    <?= number_format((int)$totalPelanggan, 0, ',', '.') ?>
                </div>
                <div class="stat-description">Pelanggan terdaftar</div>
            </div>
        </a>
    </div>

    <!-- 2. Transaksi Hari Ini -->
    <div class="col-12 col-md-4">
        <a href="<?= url('transaksi/riwayat') ?>" class="stat-card-link">
            <div class="stat-card stat-transaction">
                <div class="stat-title">Transaksi Hari Ini</div>
                <div class="stat-value">
                    <?= number_format((int)$summaryTransaksi['jumlah'], 0, ',', '.') ?>
                </div>
                <div class="stat-description">Transaksi tercatat</div>
            </div>
        </a>
    </div>

    <!-- 3. Pendapatan Hari Ini -->
    <div class="col-12 col-md-4">
        <a href="<?= url('rekap/harian') ?>" class="stat-card-link">
            <div class="stat-card stat-income">
                <div class="stat-title">Pendapatan Hari Ini</div>
                <div class="stat-value">
                    <?= rupiah($summaryTransaksi['total']) ?>
                </div>
                <div class="stat-description">Total pembayaran lunas</div>
            </div>
        </a>
    </div>

</div>

<!-- TOMBOL AKSI CEPAT -->
<div class="dashboard-actions">
    <a href="<?= url('transaksi') ?>" class="btn-dashboard btn-dashboard-primary">
        <i class="bi bi-plus-lg"></i>
        Transaksi Baru
    </a>

    <a href="<?= url('pelanggan') ?>" class="btn-dashboard btn-dashboard-outline">
        <i class="bi bi-person-plus"></i>
        Tambah Pelanggan
    </a>
</div>

<!-- TRANSAKSI TERBARU & LAYANAN LAUNDRY -->
<div class="row g-3 dashboard-bottom">

    <!-- Transaksi Terbaru -->
    <div class="col-12 col-xl-7">
        <section class="dashboard-panel transaction-panel">

            <div class="panel-heading">
                <h2>Transaksi Terbaru</h2>
                <a href="<?= url('transaksi/riwayat') ?>">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="table-responsive">
                <table class="table dashboard-table">
                    <thead>
                        <tr>
                            <th>NO. NOTA</th>
                            <th>PELANGGAN</th>
                            <th>LAYANAN</th>
                            <th>TOTAL</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($recentTransaksi)): ?>
                        <tr>
                            <td colspan="5" class="empty-data">
                                Belum ada transaksi yang tercatat hari ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentTransaksi as $row): ?>
                            <tr>
                                <td><strong><?= e($row['nomor_nota']) ?></strong></td>
                                <td><?= e($row['nama']) ?></td>
                                <td><?= e($row['nama_layanan']) ?></td>
                                <td><strong><?= rupiah($row['total_pembayaran']) ?></strong></td>
                                <td>
                                    <a href="<?= url('nota/cetak/' . (int)$row['id_transaksi']) ?>"
                                       class="btn-print" target="_blank">
                                        Cetak
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>
    </div>

    <!-- Layanan Laundry -->
    <div class="col-12 col-xl-5">
        <section class="dashboard-panel service-panel">

            <div class="panel-heading">
                <h2>Layanan Laundry</h2>
                <a href="<?= url('layanan') ?>">Kelola Tarif &rarr;</a>
            </div>

            <div class="service-list">
                <?php foreach ($daftarLayanan as $item): ?>
                    <div class="service-item">
                        <div class="service-info">
                            <h3><?= e($item['nama_layanan']) ?></h3>
                            <p><?= e(Layanan::formatDurasi((int)$item['durasi_jam'])) ?></p>
                        </div>
                        <span class="service-price">
                            <?= rupiah($item['harga_per_kg']) ?>/kg
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

        </section>
    </div>

</div>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
