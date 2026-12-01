<?php
require_once __DIR__ . '/../templates/header.php';
?>

<div class="page-heading">
    <div>
        <h1>Riwayat Transaksi</h1>
    </div>

    <a href="<?= url('transaksi') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Transaksi Baru
    </a>
</div>

<section class="panel">

    <!-- FORM PENCARIAN DENGAN AUTOCOMPLETE -->
    <form method="GET" action="<?= url('transaksi/riwayat') ?>" class="riwayat-search-form mb-4" id="riwayatSearchForm" autocomplete="off">
        <div class="riwayat-search-wrapper" id="riwayatSearchWrapper">
            <label for="riwayatSearchInput" class="riwayat-search-bar mb-0" id="riwayatSearchBar">
                <button type="submit" class="riwayat-search-icon-btn" title="Cari Transaksi" aria-label="Cari">
                    <i class="bi bi-search"></i>
                </button>
                <input
                    type="text"
                    class="riwayat-search-input"
                    name="q"
                    id="riwayatSearchInput"
                    placeholder="Cari nama atau nomor pelanggan..."
                    value="<?= e($keyword) ?>"
                    autocomplete="off"
                >
                <span class="riwayat-dropdown-icon">
                    <i class="bi bi-chevron-down"></i>
                </span>
            </label>

            <!-- Dropdown Rekomendasi Pelanggan -->
            <div class="riwayat-autocomplete-dropdown" id="riwayatAutocompleteDropdown" style="display: none;" role="listbox"></div>
        </div>
    </form>

    <!-- TABEL RIWAYAT TRANSAKSI -->
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Berat</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($transaksis)): ?>
                <tr>
                    <td colspan="8" class="empty-data">
                        <?= $keyword !== '' ? 'Tidak ada transaksi yang cocok dengan "' . e($keyword) . '".' : 'Belum ada transaksi yang tercatat.' ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($transaksis as $trx): ?>
                    <tr>
                        <td><strong><?= e($trx['nomor_nota']) ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($trx['tanggal_transaksi'])) ?></td>
                        <td><?= e($trx['nama']) ?></td>
                        <td><?= e($trx['nama_layanan']) ?></td>
                        <td><?= (float)$trx['berat_pakaian'] ?> kg</td>
                        <td><strong><?= rupiah($trx['total_pembayaran']) ?></strong></td>
                        <td>
                            <?php
                            $metodeUpper = strtoupper(trim($trx['metode_pembayaran'] ?? ''));
                            $metodeTeks = ($metodeUpper === 'QRIS' || $metodeUpper === 'QRISS') ? 'QRISS' : (($metodeUpper === 'TUNAI') ? 'Tunai' : e($trx['metode_pembayaran']));
                            ?>
                            <span class="riwayat-metode-text"><?= $metodeTeks ?></span>
                        </td>
                        <td>
                            <!-- Tombol Aksi Detail Transaksi -->
                            <button type="button" class="btn btn-sm btn-detail-trx" data-id="<?= (int)$trx['id_transaksi'] ?>" title="Detail Transaksi">
                                <i class="bi bi-eye"></i> Detail
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">
            Total <?= number_format($totalRows, 0, ',', '.') ?> transaksi ditemukan
            <?php if ($totalPages > 1): ?>
                (Halaman <?= $page ?> dari <?= $totalPages ?>)
            <?php endif; ?>
        </small>

        <?php if ($totalPages > 1): ?>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= url('transaksi/riwayat?page=' . ($page - 1) . ($keyword !== '' ? '&q=' . urlencode($keyword) : '')) ?>">
                                &laquo;
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                            <a class="page-link" href="<?= url('transaksi/riwayat?page=' . $p . ($keyword !== '' ? '&q=' . urlencode($keyword) : '')) ?>">
                                <?= $p ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= url('transaksi/riwayat?page=' . ($page + 1) . ($keyword !== '' ? '&q=' . urlencode($keyword) : '')) ?>">
                                &raquo;
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

</section>

<!-- =========================================
     MODAL POPUP DETAIL TRANSAKSI
========================================= -->
<div class="receipt-modal-overlay" id="receiptModalOverlay" style="display: none;" role="dialog" aria-modal="true" aria-labelledby="receiptModalTitle">
    <div class="receipt-modal-dialog">
        <div class="receipt-card" id="receiptCard">
            <!-- Header Popup -->
            <div class="receipt-header">
                <div class="receipt-header-content">
                    <h2 class="receipt-brand-title" id="receiptModalTitle">Fresh Laundry</h2>
                    <button type="button" class="receipt-close-btn" id="closeReceiptModalBtn" aria-label="Tutup Detail">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Loading State -->
            <div class="receipt-loading-state" id="receiptLoadingState" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Memuat...</span>
                </div>
                <div class="mt-2 text-muted small">Mengambil detail transaksi...</div>
            </div>

            <!-- Error State -->
            <div class="receipt-error-state" id="receiptErrorState" style="display: none;">
                <i class="bi bi-exclamation-circle text-danger fs-2 mb-2"></i>
                <div class="text-danger small fw-semibold" id="receiptErrorMessage">Gagal memuat detail transaksi.</div>
            </div>

            <!-- Isi Detail Transaksi -->
            <div class="receipt-body" id="receiptBody">
                <!-- 1. Informasi Transaksi -->
                <div class="receipt-section">
                    <div class="receipt-row">
                        <span class="receipt-label">No. Nota</span>
                        <span class="receipt-value fw-bold" id="receiptNota">-</span>
                    </div>
                    <div class="receipt-row">
                        <span class="receipt-label">Tanggal</span>
                        <span class="receipt-value" id="receiptTanggal">-</span>
                    </div>
                </div>

                <!-- Garis putus-putus biru muda -->
                <div class="receipt-dashed-line"></div>

                <!-- 2. Informasi Pelanggan -->
                <div class="receipt-section">
                    <div class="receipt-row">
                        <span class="receipt-label">Nama</span>
                        <span class="receipt-value fw-bold" id="receiptNamaPelanggan">-</span>
                    </div>
                    <div class="receipt-row">
                        <span class="receipt-label">No. Telepon</span>
                        <span class="receipt-value" id="receiptTeleponPelanggan">-</span>
                    </div>
                    <div class="receipt-row">
                        <span class="receipt-label">Alamat</span>
                        <span class="receipt-value text-end" id="receiptAlamatPelanggan">-</span>
                    </div>
                </div>

                <!-- Garis putus-putus biru muda -->
                <div class="receipt-dashed-line"></div>

                <!-- 3. Informasi Laundry -->
                <div class="receipt-section">
                    <div class="receipt-row">
                        <span class="receipt-label">Layanan</span>
                        <span class="receipt-value fw-bold" id="receiptLayanan">-</span>
                    </div>
                    <div class="receipt-row">
                        <span class="receipt-label">Berat</span>
                        <span class="receipt-value" id="receiptBerat">-</span>
                    </div>
                    <div class="receipt-row">
                        <span class="receipt-label">Harga per Kg</span>
                        <span class="receipt-value" id="receiptHargaPerKg">-</span>
                    </div>
                    <div class="receipt-row">
                        <span class="receipt-label">Metode Pembayaran</span>
                        <span class="receipt-value" id="receiptMetodePembayaran">-</span>
                    </div>
                </div>
            </div>

            <!-- 4. Total Pembayaran -->
            <div class="receipt-total-section" id="receiptTotalSection">
                <div class="receipt-total-box">
                    <span class="receipt-total-label">Total Pembayaran</span>
                    <span class="receipt-total-value" id="receiptTotalPembayaran">Rp0</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // -------------------------------------------------------------
    // A. FITUR AUTOCOMPLETE REKOMENDASI PELANGGAN
    // -------------------------------------------------------------
    const searchForm = document.getElementById('riwayatSearchForm');
    const searchInput = document.getElementById('riwayatSearchInput');
    const searchWrapper = document.getElementById('riwayatSearchWrapper');
    const dropdown = document.getElementById('riwayatAutocompleteDropdown');

    // Data pelanggan awal dari database
    const initialCustomers = <?= json_encode(array_map(fn($c) => [
        'id'      => (int) $c['id_pelanggan'],
        'nama'    => (string) $c['nama'],
        'telepon' => (string) ($c['nomor_telepon'] ?? '')
    ], $pelanggans ?? []), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    let activeIndex = -1;
    let debounceTimer = null;
    let currentQuery = '';

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function renderDropdown(customers, query) {
        if (!dropdown) return;
        dropdown.innerHTML = '';
        activeIndex = -1;

        if (!customers || customers.length === 0) {
            dropdown.innerHTML = '<div class="riwayat-auto-empty">Pelanggan tidak ditemukan</div>';
            dropdown.style.display = 'block';
            return;
        }

        customers.forEach((c, idx) => {
            const nama = c.nama || '';
            const telepon = c.nomor_telepon || c.telepon || '';

            const item = document.createElement('div');
            item.className = 'riwayat-auto-item';
            item.setAttribute('role', 'option');
            item.setAttribute('data-index', idx);
            item.setAttribute('data-nama', nama);
            item.setAttribute('data-telepon', telepon);

            item.innerHTML = `
                <div class="riwayat-auto-name">${escapeHtml(nama)}</div>
                <div class="riwayat-auto-phone">${escapeHtml(telepon)}</div>
            `;

            item.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                selectCustomer(nama);
            });

            dropdown.appendChild(item);
        });

        dropdown.style.display = 'block';
    }

    function selectCustomer(val) {
        if (searchInput) searchInput.value = val;
        closeDropdown();
        if (searchForm) {
            searchForm.submit();
        }
    }

    function closeDropdown() {
        if (!dropdown) return;
        dropdown.style.display = 'none';
        dropdown.innerHTML = '';
        activeIndex = -1;
    }

    function filterLocal(query) {
        const q = query.toLowerCase().trim();
        if (!q) return [];
        return initialCustomers.filter(c => 
            (c.nama && c.nama.toLowerCase().includes(q)) || 
            (c.telepon && c.telepon.includes(q))
        );
    }

    async function fetchSuggestions(query) {
        currentQuery = query;
        let found = false;

        try {
            const res = await fetch('<?= url('transaksi/caripelanggan') ?>?q=' + encodeURIComponent(query));
            if (res.ok) {
                const data = await res.json();
                if (currentQuery === query) {
                    renderDropdown(data, query);
                    found = true;
                }
            }
        } catch (err) {
            // Gunakan fallback filter lokal jika koneksi AJAX gagal
        }

        if (!found && currentQuery === query) {
            const localData = filterLocal(query);
            renderDropdown(localData, query);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const val = this.value.trim();

            if (val === '') {
                closeDropdown();
                return;
            }

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                fetchSuggestions(val);
            }, 120);
        });

        searchInput.addEventListener('keydown', function (e) {
            if (!dropdown) return;
            const items = dropdown.querySelectorAll('.riwayat-auto-item');
            if (dropdown.style.display === 'block' && items.length > 0) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    activeIndex = (activeIndex + 1) % items.length;
                    updateActiveItem(items);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeIndex = (activeIndex - 1 + items.length) % items.length;
                    updateActiveItem(items);
                } else if (e.key === 'Enter') {
                    if (activeIndex >= 0 && items[activeIndex]) {
                        e.preventDefault();
                        const nama = items[activeIndex].getAttribute('data-nama');
                        selectCustomer(nama);
                    }
                } else if (e.key === 'Escape') {
                    closeDropdown();
                }
            }
        });

        searchInput.addEventListener('focus', function () {
            const val = this.value.trim();
            if (val !== '' && dropdown && dropdown.style.display !== 'block') {
                fetchSuggestions(val);
            }
        });
    }

    function updateActiveItem(items) {
        items.forEach((item, idx) => {
            if (idx === activeIndex) {
                item.classList.add('active');
                item.scrollIntoView({ block: 'nearest' });
            } else {
                item.classList.remove('active');
            }
        });
    }

    document.addEventListener('click', function (e) {
        if (searchWrapper && !searchWrapper.contains(e.target)) {
            closeDropdown();
        }
    });

    // -------------------------------------------------------------
    // B. FITUR POPUP MODAL DETAIL TRANSAKSI
    // -------------------------------------------------------------
    const modalOverlay = document.getElementById('receiptModalOverlay');
    const closeBtn = document.getElementById('closeReceiptModalBtn');
    const loadingState = document.getElementById('receiptLoadingState');
    const errorState = document.getElementById('receiptErrorState');
    const receiptBody = document.getElementById('receiptBody');
    const receiptTotalSection = document.getElementById('receiptTotalSection');
    const receiptErrorMessage = document.getElementById('receiptErrorMessage');

    const elNota = document.getElementById('receiptNota');
    const elTanggal = document.getElementById('receiptTanggal');
    const elNama = document.getElementById('receiptNamaPelanggan');
    const elTelepon = document.getElementById('receiptTeleponPelanggan');
    const elAlamat = document.getElementById('receiptAlamatPelanggan');
    const elLayanan = document.getElementById('receiptLayanan');
    const elBerat = document.getElementById('receiptBerat');
    const elHargaPerKg = document.getElementById('receiptHargaPerKg');
    const elMetode = document.getElementById('receiptMetodePembayaran');
    const elTotal = document.getElementById('receiptTotalPembayaran');

    function openDetailModal(id) {
        if (!modalOverlay) return;

        // Reset tampilan & jalankan state loading
        if (receiptBody) receiptBody.style.display = 'none';
        if (receiptTotalSection) receiptTotalSection.style.display = 'none';
        if (errorState) errorState.style.display = 'none';
        if (loadingState) loadingState.style.display = 'flex';

        // Tampilkan modal overlay
        modalOverlay.style.display = 'flex';
        void modalOverlay.offsetWidth; // trigger reflow
        modalOverlay.classList.add('show');
        document.body.style.overflow = 'hidden';

        // Ambil data transaksi langsung dari database
        fetch('<?= url('transaksi/detail') ?>/' + encodeURIComponent(id))
            .then(res => res.json())
            .then(res => {
                if (loadingState) loadingState.style.display = 'none';
                if (res.success && res.data) {
                    const d = res.data;
                    if (elNota) elNota.textContent = d.nomor_nota || '-';
                    if (elTanggal) elTanggal.textContent = d.tanggal || '-';
                    if (elNama) elNama.textContent = d.nama || '-';
                    if (elTelepon) elTelepon.textContent = d.nomor_telepon || '-';
                    if (elAlamat) elAlamat.textContent = d.alamat || '-';
                    if (elLayanan) elLayanan.textContent = d.nama_layanan || '-';
                    if (elBerat) elBerat.textContent = d.berat || '-';
                    if (elHargaPerKg) elHargaPerKg.textContent = d.harga_per_kg || '-';
                    if (elMetode) elMetode.textContent = d.metode_pembayaran || '-';
                    if (elTotal) elTotal.textContent = d.total_pembayaran || 'Rp0';

                    if (receiptBody) receiptBody.style.display = 'block';
                    if (receiptTotalSection) receiptTotalSection.style.display = 'block';
                } else {
                    if (receiptErrorMessage) {
                        receiptErrorMessage.textContent = res.message || 'Transaksi tidak ditemukan.';
                    }
                    if (errorState) errorState.style.display = 'flex';
                }
            })
            .catch(err => {
                if (loadingState) loadingState.style.display = 'none';
                if (receiptErrorMessage) {
                    receiptErrorMessage.textContent = 'Terjadi kesalahan saat memuat data.';
                }
                if (errorState) errorState.style.display = 'flex';
            });
    }

    function closeDetailModal() {
        if (!modalOverlay) return;
        modalOverlay.classList.remove('show');
        setTimeout(() => {
            modalOverlay.style.display = 'none';
            document.body.style.overflow = '';
        }, 220);
    }

    // Klik tombol Detail pada tabel
    document.querySelectorAll('.btn-detail-trx').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            if (id) {
                openDetailModal(id);
            }
        });
    });

    // Klik tombol X
    if (closeBtn) {
        closeBtn.addEventListener('click', function (e) {
            e.preventDefault();
            closeDetailModal();
        });
    }

    // Klik area overlay luar popup
    if (modalOverlay) {
        modalOverlay.addEventListener('click', function (e) {
            if (e.target === modalOverlay) {
                closeDetailModal();
            }
        });
    }

    // Tekan tombol Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modalOverlay && modalOverlay.classList.contains('show')) {
            closeDetailModal();
        }
    });
});
</script>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
