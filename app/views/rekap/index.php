<?php
/**
 * Fresh Laundry POS - Halaman Rekapitulasi
 */
require __DIR__ . '/../templates/header.php';

// Data transaksi aktual langsung dari database
$qrisCount  = (int) ($methods['QRISS']['jumlah'] ?? ($methods['QRIS']['jumlah'] ?? 0));
$qrisTotal  = (float) ($methods['QRISS']['total'] ?? ($methods['QRIS']['total'] ?? 0.0));
$tunaiCount = (int) ($methods['Tunai']['jumlah'] ?? 0);
$tunaiTotal = (float) ($methods['Tunai']['total'] ?? 0.0);

// Total merupakan penjumlahan eksak dari kedua metode pembayaran
$totalTrx   = $qrisCount + $tunaiCount;
$totalUang  = $qrisTotal + $tunaiTotal;

// Format tanggal untuk tampilan display input harian
$dObj = DateTime::createFromFormat('!Y-m-d', $tanggal ?? date('Y-m-d'));
if (!$dObj) {
    $dObj = new DateTime();
    $tanggal = $dObj->format('Y-m-d');
}
$displayTanggal = $dObj->format('j') . ' ' . ($namaBulan[(int)$dObj->format('n')] ?? '') . ' ' . $dObj->format('Y');
?>

<div class="rekap-container">

    <!-- PAGE HEADING -->
    <div class="page-heading mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>Rekapitulasi</h1>
        </div>
        <?php if ($currentTab === 'bulan_ini'): ?>
            <a href="<?= url('rekap/export?type=bulanan&bulan=' . (int)$bulan . '&tahun=' . (int)$tahun) ?>" class="btn-export-excel" title="Export Rekap Bulanan ke Excel (.xlsx)">
                <i class="bi bi-file-earmark-excel"></i>
                <span>Export Excel</span>
            </a>
        <?php elseif ($currentTab === 'tahun_ini'): ?>
            <a href="<?= url('rekap/export?type=tahunan&tahun=' . (int)$tahun) ?>" class="btn-export-excel" title="Export Rekap Tahunan ke Excel (.xlsx)">
                <i class="bi bi-file-earmark-excel"></i>
                <span>Export Excel</span>
            </a>
        <?php endif; ?>
    </div>

    <!-- 1. CARD FILTER PERIODE -->
    <div class="rekap-card mb-4">
        <!-- Tab Navigasi Periode -->
        <div class="rekap-tabs">
            <a href="<?= url('rekap/harian') ?>" class="rekap-tab <?= $currentTab === 'hari_ini' ? 'active' : '' ?>">
                Hari Ini
            </a>
            <a href="<?= url('rekap/bulanan') ?>" class="rekap-tab <?= $currentTab === 'bulan_ini' ? 'active' : '' ?>">
                Bulan Ini
            </a>
            <a href="<?= url('rekap/tahunan') ?>" class="rekap-tab <?= $currentTab === 'tahun_ini' ? 'active' : '' ?>">
                Tahun Ini
            </a>
        </div>

        <!-- Judul di bawah tab -->
        <h2 class="rekap-filter-title">Pilih Periode</h2>

        <!-- Form Filter Sesuai Tab Aktif -->
        <?php if ($currentTab === 'hari_ini'): ?>
            <form method="GET" action="<?= url('rekap/harian') ?>" class="rekap-filter-form" autocomplete="off">
                <div class="rekap-input-group rekap-datepicker-wrapper" id="rekapDatepickerWrapper">
                    <div class="rekap-datepicker-input-box" id="rekapDatepickerBox" tabindex="0" role="button" aria-haspopup="dialog" aria-expanded="false" title="Pilih Tanggal">
                        <span class="rekap-datepicker-text" id="rekapDatepickerText">
                            <?= e($displayTanggal) ?>
                        </span>
                        <i class="bi bi-calendar-event rekap-datepicker-icon"></i>
                    </div>
                    <input
                        type="hidden"
                        name="tanggal"
                        id="rekapTanggalInput"
                        value="<?= e($tanggal) ?>"
                    >

                    <!-- Pop-up Dropdown Kalender -->
                    <div class="rekap-calendar-popup" id="rekapCalendarPopup" style="display: none;" role="dialog" aria-modal="false" aria-label="Kalender Pilih Tanggal">
                        <div class="rekap-cal-header">
                            <button type="button" class="rekap-cal-nav" id="rekapCalPrev" title="Bulan sebelumnya" aria-label="Bulan sebelumnya">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <div class="rekap-cal-title" id="rekapCalTitle"></div>
                            <button type="button" class="rekap-cal-nav" id="rekapCalNext" title="Bulan berikutnya" aria-label="Bulan berikutnya">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                        <div class="rekap-cal-weekdays">
                            <span>Min</span>
                            <span>Sen</span>
                            <span>Sel</span>
                            <span>Rab</span>
                            <span>Kam</span>
                            <span>Jum</span>
                            <span>Sab</span>
                        </div>
                        <div class="rekap-cal-days" id="rekapCalDays"></div>
                    </div>
                </div>
                <button type="submit" class="btn btn-rekap-submit">
                    Tampilkan
                </button>
            </form>
        <?php elseif ($currentTab === 'bulan_ini'): ?>
            <form method="GET" action="<?= url('rekap/bulanan') ?>" class="rekap-filter-form" autocomplete="off">
                <div class="rekap-input-group rekap-group-bulan">
                    <select name="bulan" id="bulan" class="form-select rekap-control" autocomplete="off">
                        <?php foreach ($namaBulan as $num => $nama): ?>
                            <option value="<?= $num ?>" <?= (int)$num === (int)$bulan ? 'selected' : '' ?>>
                                <?= e($nama) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="rekap-input-group rekap-group-tahun">
                    <select name="tahun" id="tahun" class="form-select rekap-control" autocomplete="off">
                        <?php for ($y = 2020; $y <= 2035; $y++): ?>
                            <option value="<?= $y ?>" <?= (int)$y === (int)$tahun ? 'selected' : '' ?>>
                                <?= $y ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-rekap-submit">
                    Tampilkan
                </button>
            </form>
        <?php else: ?>
            <form method="GET" action="<?= url('rekap/tahunan') ?>" class="rekap-filter-form" autocomplete="off">
                <div class="rekap-input-group">
                    <select name="tahun" id="tahun" class="form-select rekap-control" autocomplete="off">
                        <?php for ($y = 2020; $y <= 2035; $y++): ?>
                            <option value="<?= $y ?>" <?= (int)$y === (int)$tahun ? 'selected' : '' ?>>
                                <?= $y ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-rekap-submit">
                    Tampilkan
                </button>
            </form>
        <?php endif; ?>
    </div>

    <!-- 2. KARTU STATISTIK (2 BERDAMPINGAN) -->
    <div class="rekap-stats-grid mb-4">
        <!-- Kartu Jumlah Transaksi -->
        <div class="rekap-stat-card">
            <div class="rekap-stat-header">
                <span class="rekap-stat-label">Jumlah Transaksi</span>
                <div class="rekap-stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
            <div class="rekap-stat-value">
                <?= number_format($totalTrx, 0, ',', '.') ?>
            </div>
        </div>

        <!-- Kartu Total Pendapatan -->
        <div class="rekap-stat-card">
            <div class="rekap-stat-header">
                <span class="rekap-stat-label">Total Pendapatan</span>
                <div class="rekap-stat-icon">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
            <div class="rekap-stat-value">
                <?= rupiah($totalUang) ?>
            </div>
        </div>
    </div>

    <!-- 3. CARD RINCIAN PEMBAYARAN -->
    <div class="rekap-card">
        <h2 class="rekap-card-title">Rincian Pembayaran</h2>

        <div class="table-responsive">
            <table class="rekap-table">
                <thead>
                    <tr>
                        <th class="rekap-col-left">Jumlah Transaksi</th>
                        <th class="rekap-col-center">Metode Pembayaran</th>
                        <th class="rekap-col-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="rekap-col-left"><?= number_format($qrisCount, 0, ',', '.') ?></td>
                        <td class="rekap-col-center">QRISS</td>
                        <td class="rekap-col-right"><?= rupiah($qrisTotal) ?></td>
                    </tr>
                    <tr>
                        <td class="rekap-col-left"><?= number_format($tunaiCount, 0, ',', '.') ?></td>
                        <td class="rekap-col-center">Tunai</td>
                        <td class="rekap-col-right"><?= rupiah($tunaiTotal) ?></td>
                    </tr>
                    <tr class="rekap-row-total">
                        <td class="rekap-col-left"><?= number_format($totalTrx, 0, ',', '.') ?></td>
                        <td class="rekap-col-center">Total</td>
                        <td class="rekap-col-right"><?= rupiah($totalUang) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('rekapDatepickerWrapper');
    if (!wrapper) return;

    const box = document.getElementById('rekapDatepickerBox');
    const popup = document.getElementById('rekapCalendarPopup');
    const input = document.getElementById('rekapTanggalInput');
    const textDisplay = document.getElementById('rekapDatepickerText');
    const titleEl = document.getElementById('rekapCalTitle');
    const daysContainer = document.getElementById('rekapCalDays');
    const prevBtn = document.getElementById('rekapCalPrev');
    const nextBtn = document.getElementById('rekapCalNext');

    const bulanIndo = [
        '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    // Nilai tanggal aktif saat ini (format: YYYY-MM-DD)
    let selectedDateStr = (input && input.value) ? input.value : new Date().toISOString().split('T')[0];
    let selectedParts = selectedDateStr.split('-').map(Number);
    let viewYear = selectedParts[0] || new Date().getFullYear();
    let viewMonth = selectedParts[1] || (new Date().getMonth() + 1); // 1-12

    function formatIndo(y, m, d) {
        return d + ' ' + (bulanIndo[m] || '') + ' ' + y;
    }

    function renderCalendar() {
        titleEl.textContent = (bulanIndo[viewMonth] || '') + ' ' + viewYear;
        daysContainer.innerHTML = '';

        // Hari pertama di bulan aktif (0: Min, 1: Sen, ...)
        const firstDayOfWeek = new Date(viewYear, viewMonth - 1, 1).getDay();
        // Jumlah hari di bulan ini
        const daysInMonth = new Date(viewYear, viewMonth, 0).getDate();
        // Jumlah hari di bulan sebelumnya
        const prevMonthLastDate = new Date(viewYear, viewMonth - 1, 0).getDate();

        // Hari dari bulan sebelumnya
        for (let i = firstDayOfWeek - 1; i >= 0; i--) {
            const dayNum = prevMonthLastDate - i;
            const cell = document.createElement('button');
            cell.type = 'button';
            cell.className = 'rekap-cal-day other-month';
            cell.textContent = dayNum;
            cell.addEventListener('click', function (e) {
                e.stopPropagation();
                let m = viewMonth - 1;
                let y = viewYear;
                if (m < 1) { m = 12; y--; }
                selectDate(y, m, dayNum);
            });
            daysContainer.appendChild(cell);
        }

        const today = new Date();
        const todayStr = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');

        // Hari di bulan aktif
        for (let d = 1; d <= daysInMonth; d++) {
            const cell = document.createElement('button');
            cell.type = 'button';
            cell.className = 'rekap-cal-day';
            cell.textContent = d;

            const dateStr = viewYear + '-' + String(viewMonth).padStart(2, '0') + '-' + String(d).padStart(2, '0');

            if (dateStr === todayStr) {
                cell.classList.add('today');
            }
            if (dateStr === selectedDateStr) {
                cell.classList.add('selected');
            }

            cell.addEventListener('click', function (e) {
                e.stopPropagation();
                selectDate(viewYear, viewMonth, d);
            });

            daysContainer.appendChild(cell);
        }

        // Padded days dari bulan berikutnya agar grid genap
        const totalCellsSoFar = firstDayOfWeek + daysInMonth;
        const remainingCells = (totalCellsSoFar % 7 === 0) ? 0 : 7 - (totalCellsSoFar % 7);
        for (let n = 1; n <= remainingCells; n++) {
            const cell = document.createElement('button');
            cell.type = 'button';
            cell.className = 'rekap-cal-day other-month';
            cell.textContent = n;
            cell.addEventListener('click', function (e) {
                e.stopPropagation();
                let m = viewMonth + 1;
                let y = viewYear;
                if (m > 12) { m = 1; y++; }
                selectDate(y, m, n);
            });
            daysContainer.appendChild(cell);
        }
    }

    function selectDate(y, m, d) {
        selectedDateStr = y + '-' + String(m).padStart(2, '0') + '-' + String(d).padStart(2, '0');
        input.value = selectedDateStr;
        textDisplay.textContent = formatIndo(y, m, d);
        viewYear = y;
        viewMonth = m;
        closeCalendar();
    }

    function openCalendar() {
        if (selectedDateStr) {
            const parts = selectedDateStr.split('-').map(Number);
            viewYear = parts[0] || new Date().getFullYear();
            viewMonth = parts[1] || (new Date().getMonth() + 1);
        }
        renderCalendar();
        popup.style.display = 'block';
        box.classList.add('active');
        box.setAttribute('aria-expanded', 'true');
    }

    function closeCalendar() {
        popup.style.display = 'none';
        box.classList.remove('active');
        box.setAttribute('aria-expanded', 'false');
    }

    function toggleCalendar() {
        if (popup.style.display === 'block') {
            closeCalendar();
        } else {
            openCalendar();
        }
    }

    box.addEventListener('click', function (e) {
        e.stopPropagation();
        toggleCalendar();
    });

    box.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            toggleCalendar();
        } else if (e.key === 'Escape') {
            closeCalendar();
        }
    });

    prevBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        viewMonth--;
        if (viewMonth < 1) {
            viewMonth = 12;
            viewYear--;
        }
        renderCalendar();
    });

    nextBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        viewMonth++;
        if (viewMonth > 12) {
            viewMonth = 1;
            viewYear++;
        }
        renderCalendar();
    });

    // Tutup jika klik di luar kalender
    document.addEventListener('click', function (e) {
        if (!wrapper.contains(e.target)) {
            closeCalendar();
        }
    });

    // Tutup dengan Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeCalendar();
        }
    });
});
</script>

<?php
require_once __DIR__ . '/../templates/footer.php';
