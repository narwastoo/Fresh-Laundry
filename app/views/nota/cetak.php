<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota <?= e($transaksi['nomor_nota']) ?> - Fresh Laundry</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Courier New', Courier, monospace;
            color: #111;
        }
        .receipt {
            max-width: 420px;
            margin: 30px auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        }
        .dash {
            border-top: 1px dashed #777;
            margin: 14px 0;
        }
        .grand {
            font-size: 22px;
            font-weight: 800;
        }
        @media print {
            body {
                background: #ffffff;
            }
            .receipt {
                margin: 0 auto;
                padding: 4mm;
                max-width: 80mm;
                box-shadow: none;
                border-radius: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="receipt">

    <div class="text-center">
        <h3 class="fw-bold mb-0">FRESH LAUNDRY</h3>
        <small class="text-muted">Sistem Kasir Laundry Kiloan</small>
        <div class="dash"></div>
        <strong>NOTA PEMBAYARAN</strong>
    </div>

    <div class="small mt-3">
        <div class="d-flex justify-content-between">
            <span>No. Nota</span>
            <b><?= e($transaksi['nomor_nota']) ?></b>
        </div>
        <div class="d-flex justify-content-between">
            <span>Tanggal</span>
            <span><?= date('d/m/Y H:i', strtotime($transaksi['tanggal_transaksi'])) ?></span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Kasir</span>
            <span><?= e($transaksi['username'] ?? 'Kasir') ?></span>
        </div>
    </div>

    <div class="dash"></div>

    <b><?= e($transaksi['nama']) ?></b>
    <div class="small">
        <?= e($transaksi['nomor_telepon']) ?><br>
        <?= e($transaksi['alamat']) ?>
    </div>

    <div class="dash"></div>

    <div class="d-flex justify-content-between">
        <span><?= e($transaksi['nama_layanan']) ?></span>
        <span><?= (float)$transaksi['berat_pakaian'] ?> kg</span>
    </div>

    <div class="small d-flex justify-content-between text-muted">
        <span><?= rupiah($transaksi['harga_per_kg']) ?> &times; <?= (float)$transaksi['berat_pakaian'] ?> kg</span>
        <span><?= rupiah($transaksi['total_pembayaran']) ?></span>
    </div>

    <div class="dash"></div>

    <div class="d-flex justify-content-between grand">
        <span>TOTAL</span>
        <span><?= rupiah($transaksi['total_pembayaran']) ?></span>
    </div>

    <div class="small mt-2 d-flex justify-content-between">
        <span>Pembayaran</span>
        <b><?= e($transaksi['metode_pembayaran']) ?> (LUNAS)</b>
    </div>

    <div class="small d-flex justify-content-between">
        <span>Estimasi Selesai</span>
        <span>
            <?= !empty($transaksi['estimasi_selesai'])
                ? date('d/m/Y H:i', strtotime($transaksi['estimasi_selesai']))
                : 'Langsung / Tidak Ada' ?>
        </span>
    </div>

    <div class="dash"></div>

    <p class="text-center small mb-3">
        Terima kasih telah mempercayakan pakaian Anda di Fresh Laundry.
    </p>

    <div class="text-center no-print">
        <button class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak Nota
        </button>
        <button class="btn btn-outline-secondary" onclick="window.location.href='<?= url('transaksi/riwayat') ?>'">
            Kembali
        </button>
    </div>

</div>

</body>
</html>
