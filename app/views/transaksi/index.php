
<?php
require_once __DIR__ . '/../templates/header.php';
?>

<style>
/* =========================================
   FRESH LAUNDRY - TRANSAKSI BARU
========================================= */

.transaction-page {
    color: #1d2b45;
    font-size: var(--fs-body);
    line-height: var(--lh-body);
}

.transaction-heading {
    margin-bottom: 18px;
}

.transaction-heading h1 {
    font-size: var(--fs-page-title);
    font-weight: var(--fw-bold);
    line-height: var(--lh-page-title);
    margin: 0;
}

.transaction-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(310px, 1fr);
    gap: 16px;
    align-items: start;
}

.transaction-main {
    display: flex;
    flex-direction: column;
    gap: 12px;
    min-width: 0;
}

.transaction-card {
    background: #fff;
    border: 1px solid #dce5f2;
    border-radius: 13px;
    padding: 13px;
}

.transaction-card h2 {
    font-size: var(--fs-section-title);
    font-weight: var(--fw-semibold);
    line-height: var(--lh-section-title);
    margin: 0 0 12px;
    color: #1d2b45;
}

.transaction-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
}

.transaction-section-heading h2 {
    margin: 0;
}

.transaction-page .btn-add-customer {
    border: 1px solid #d8e5ff;
    background: #eff5ff;
    color: #2455d6;
    border-radius: 20px;
    padding: 6px 12px;
    font-size: var(--fs-btn);
    font-weight: var(--fw-semibold);
    white-space: nowrap;
}

.transaction-page .btn-add-customer:hover {
    background: #e2edff;
}

.transaction-page .form-control {
    border: 1px solid #cbd8ea;
    border-radius: 9px;
    min-height: 38px;
    font-size: var(--fs-input);
    font-weight: var(--fw-regular);
    color: #26364f;
    box-shadow: none;
}

.transaction-page .form-control:focus {
    border-color: #2563EB;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
}

.customer-autocomplete {
    position: relative;
    width: 100%;
}

.selected-customer {
    display: none;
    padding: 10px 14px;
    background: #f0f6ff;
    border: 1px solid #bfdbfe;
    border-radius: 10px;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.selected-customer-info strong {
    display: block;
    font-size: var(--fs-body);
    font-weight: var(--fw-semibold);
    color: #1d2b45;
}

.selected-customer-info small {
    display: block;
    color: #64748b;
    font-size: var(--fs-helper);
    font-weight: var(--fw-regular);
    margin-top: 2px;
}

.btn-change-customer {
    border: 0;
    background: transparent;
    color: #e53935;
    font-size: var(--fs-btn);
    font-weight: var(--fw-semibold);
}

.transaction-field {
    margin-top: 9px;
}

.transaction-field .form-label {
    display: block;
    font-weight: var(--fw-medium);
    font-size: var(--fs-label);
    line-height: var(--lh-label);
    margin-bottom: 5px;
}

.required-mark {
    color: #ef4444;
}

.weight-input-group {
    display: flex;
    align-items: stretch;
    width: 100%;
    height: 42px;
    min-height: 42px;
    border: 1px solid #cbd8ea;
    border-radius: 10px;
    background: #ffffff;
    overflow: hidden;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.weight-input-group:focus-within {
    border-color: #2563EB;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}

.weight-input-group .form-control,
.weight-input-group input#weightInput {
    flex: 1 1 0;
    min-width: 0;
    height: 100%;
    min-height: 100%;
    padding: 0 14px;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    background: transparent !important;
    font-size: var(--fs-input);
    font-weight: var(--fw-semibold);
    color: #17243b;
}

.weight-input-group .weight-unit,
.weight-input-group > span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 16px;
    min-width: 48px;
    background: #f8fafc;
    border-left: 1px solid #cbd8ea;
    color: #64748b;
    font-size: var(--fs-label);
    font-weight: var(--fw-medium);
    user-select: none;
    flex-shrink: 0;
    line-height: 1;
}

.weight-input-group input#weightInput::-webkit-inner-spin-button,
.weight-input-group input#weightInput::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.weight-input-group input#weightInput[type="number"] {
    -moz-appearance: textfield;
    appearance: textfield;
}

.service-options {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
}

.service-option {
    cursor: pointer;
    position: relative;
    margin: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    border: 1px solid #dce5f1;
    border-radius: 11px;
    background: #ffffff;
    padding: 10px 10px;
    min-height: 72px;
    transition: border-color 0.2s ease, background-color 0.2s ease;
}

.service-option:hover {
    border-color: #8eaff4;
}

.service-radio {
    position: absolute;
    opacity: 0;
    pointer-events: none;
    width: 0;
    height: 0;
}

/* 1 border utama: border royal blue tegas & background biru muda lembut saat dipilih */
.service-option:has(.service-radio:checked),
.service-option.selected {
    border: 2px solid #1749a5;
    background: #eff5ff;
}

/* Hapus border bagian dalam dan padding berlebih */
.service-option-content {
    border: none !important;
    background: transparent !important;
    padding: 0 !important;
    height: auto;
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.service-option-name {
    font-size: 14px;
    font-weight: var(--fw-semibold);
    color: #17243b;
    margin-bottom: 2px;
    line-height: 1.3;
}

.service-option-price {
    font-size: 15px;
    color: #1749a5;
    font-weight: var(--fw-bold);
}

.service-option-duration {
    color: #71809a;
    font-size: var(--fs-helper);
    font-weight: var(--fw-regular);
    margin-top: 1px;
}

.payment-options {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
}

.payment-btn {
    min-height: 43px;
    border: 1px solid #dce5f1;
    border-radius: 11px;
    background: #ffffff;
    color: #17243b;
    font-family: var(--font-primary);
    font-size: var(--fs-btn);
    font-weight: var(--fw-semibold);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
}

.payment-btn:hover {
    border-color: #8eaff4;
}

.payment-btn.active {
    border: 2px solid #1749a5;
    background: #eff5ff;
    color: #1749a5;
    font-weight: 700;
}

/* RINGKASAN BIAYA */

.transaction-sidebar {
    min-width: 0;
    position: sticky;
    top: 20px;
}

.transaction-summary {
    background: #ffffff;
    border: 1px solid #dbe7f6;
    border-radius: 16px;
    padding: 22px 24px;
    box-shadow: 0 4px 18px rgba(23, 73, 165, 0.05);
    transition: box-shadow 0.2s ease;
}

.transaction-summary:hover {
    box-shadow: 0 6px 22px rgba(23, 73, 165, 0.08);
}

.transaction-summary h2 {
    font-size: var(--fs-section-title);
    font-weight: var(--fw-semibold);
    line-height: var(--lh-section-title);
    color: #17243b;
    margin: 0 0 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid #eef3fb;
    display: flex;
    align-items: center;
    gap: 8px;
    letter-spacing: -0.2px;
}

.transaction-summary h2 i {
    color: #1749a5;
    font-size: 18px;
}

.summary-details {
    display: flex;
    flex-direction: column;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #f0f4fa;
    font-size: var(--fs-body);
    line-height: 1.5;
}

.summary-item:last-of-type {
    border-bottom: none;
}

.summary-item > span:first-child {
    color: #627592;
    font-weight: var(--fw-medium);
}

.summary-value {
    font-weight: var(--fw-semibold);
    color: #1d2b45;
    text-align: right;
    max-width: 62%;
    overflow-wrap: anywhere;
}

.summary-estimate {
    color: #1749a5;
    font-weight: var(--fw-semibold);
}

.summary-total {
    margin-top: 16px;
    padding: 16px 18px;
    border: 1.5px solid #d0e1fd;
    background: #f0f5ff;
    border-radius: 14px;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.summary-total span {
    display: block;
}

.summary-total-label {
    font-size: var(--fs-helper);
    font-weight: var(--fw-semibold);
    color: #5a7194;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

.summary-total-amount {
    color: #1749a5;
    font-size: var(--fs-stat);
    font-weight: var(--fw-bold);
    line-height: 1.25;
    letter-spacing: -0.5px;
}

.btn-create-note {
    width: 100%;
    border: none;
    border-radius: 12px;
    padding: 13px 18px;
    margin-top: 14px;
    color: #ffffff;
    font-size: var(--fs-btn);
    font-weight: var(--fw-semibold);
    background: linear-gradient(135deg, #1749a5 0%, #296bec 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 4px 12px rgba(23, 73, 165, 0.2);
}

.btn-create-note:hover {
    color: #ffffff;
    background: linear-gradient(135deg, #12377f 0%, #1e59cf 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(23, 73, 165, 0.28);
}

.btn-create-note:active {
    transform: translateY(0);
    box-shadow: 0 2px 8px rgba(23, 73, 165, 0.2);
}

.summary-footnote {
    text-align: center;
    font-size: var(--fs-helper);
    font-weight: var(--fw-regular);
    color: #64748b;
    margin-top: 10px;
    line-height: 1.4;
}

/* RESPONSIVE */

@media (max-width: 850px) {
    .transaction-layout {
        grid-template-columns: 1fr;
    }

    .transaction-sidebar {
        position: static;
    }

    .transaction-summary {
        height: auto;
    }
}

@media (max-width: 480px) {
    .service-options {
        grid-template-columns: 1fr;
    }

    .transaction-section-heading {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

<div class="transaction-page">

    <div class="transaction-heading">
        <h1>Transaksi Baru</h1>
    </div>

    <form method="POST"
          action="<?= url('transaksi/store') ?>"
          id="transactionForm">

        <div class="transaction-layout">

            <!-- KOLOM KIRI -->
            <div class="transaction-main">

                <!-- PILIH PELANGGAN -->
                <section class="transaction-card">

                    <div class="transaction-section-heading">
                        <h2>Pilih Pelanggan</h2>

                        <button type="button"
                                class="btn-add-customer"
                                data-bs-toggle="modal"
                                data-bs-target="#modalTambahPelangganTrx">
                            <i class="bi bi-plus-lg"></i>
                            Tambah Pelanggan Baru
                        </button>
                    </div>

                    <div class="customer-autocomplete riwayat-search-wrapper" id="customerSearchWrapper">

                        <label for="customerSearch" class="riwayat-search-bar mb-0" id="transactionSearch">
                            <span class="riwayat-search-icon-btn" id="btnSearchCustomer" aria-hidden="true">
                                <i class="bi bi-search"></i>
                            </span>
                            <input
                                type="text"
                                id="customerSearch"
                                class="riwayat-search-input"
                                placeholder="Cari nama atau nomor telepon pelanggan..."
                                autocomplete="off">
                            <span class="riwayat-dropdown-icon">
                                <i class="bi bi-chevron-down"></i>
                            </span>
                        </label>

                        <input type="hidden"
                               name="id_pelanggan"
                               id="customerId"
                               required>

                        <!-- Dropdown Rekomendasi Pelanggan -->
                        <div class="riwayat-autocomplete-dropdown"
                             id="customerSuggestions"
                             style="display: none;"
                             role="listbox"></div>

                        <div class="selected-customer"
                             id="selectedCustomer">

                            <div class="selected-customer-info">
                                <strong id="selectedCustomerName"></strong>
                                <small id="selectedCustomerDetail"></small>
                            </div>

                            <button type="button"
                                    class="btn-change-customer"
                                    id="changeCustomer">
                                Ganti
                            </button>

                        </div>
                    </div>
                </section>

                <!-- DETAIL LAUNDRY -->
                <section class="transaction-card">

                    <h2>Detail Laundry</h2>

                    <div class="transaction-field">

                        <label for="weightInput" class="form-label">
                            Berat Pakaian (kg)
                            <span class="required-mark">*</span>
                        </label>

                        <div class="weight-input-group">
                            <input
                                type="number"
                                class="form-control"
                                name="berat_pakaian"
                                id="weightInput"
                                min="0.01"
                                step="0.01"
                                inputmode="decimal"
                                autocomplete="off"
                                required>

                            <span class="weight-unit">kg</span>
                        </div>
                    </div>

                    <div class="transaction-field">

                        <label class="form-label">
                            Jenis Layanan
                            <span class="required-mark">*</span>
                        </label>

                        <div class="service-options">

                            <?php foreach ($layanans as $index => $layanan): ?>
                                <?php
                                    $duration = (int) $layanan['durasi_jam'];

                                    if ($duration <= 0) {
                                        $durText = '0 jam (langsung)';
                                    } elseif ($duration % 24 === 0) {
                                        $durText = '+ ' . ($duration / 24) . ' hari';
                                    } else {
                                        $durText = '+ ' . $duration . ' jam';
                                    }
                                ?>

                                <label class="service-option">

                                    <input
                                        type="radio"
                                        class="service-radio"
                                        name="id_layanan_radio"
                                        value="<?= (int) $layanan['id_layanan'] ?>"
                                        data-price="<?= (float) $layanan['harga_per_kg'] ?>"
                                        data-name="<?= e($layanan['nama_layanan']) ?>"
                                        data-duration="<?= $duration ?>">

                                    <div class="service-option-content">

                                        <div class="service-option-name">
                                            <?= e($layanan['nama_layanan']) ?>
                                        </div>

                                        <div class="service-option-price">
                                            <?= rupiah($layanan['harga_per_kg']) ?>/kg
                                        </div>

                                        <div class="service-option-duration">
                                            <?= e($durText) ?>
                                        </div>

                                    </div>
                                </label>

                            <?php endforeach; ?>

                            <input type="hidden"
                                   name="id_layanan"
                                   id="serviceSelect"
                                   required>

                        </div>
                    </div>
                </section>

                <!-- METODE PEMBAYARAN -->
                <section class="transaction-card">

                    <h2>Metode Pembayaran</h2>

                    <div class="payment-options">

                        <button type="button"
                                class="payment-btn"
                                data-method="Tunai">
                            Tunai
                        </button>

                        <button type="button"
                                class="payment-btn"
                                data-method="QRIS">
                            QRIS
                        </button>

                    </div>

                    <input type="hidden"
                           name="metode_pembayaran"
                           id="paymentMethod"
                           value="">

                </section>

            </div>

            <!-- KOLOM KANAN -->
            <div class="transaction-sidebar">

                <section class="transaction-summary">

                    <h2>
                        <i class="bi bi-receipt"></i>
                        Ringkasan Biaya
                    </h2>

                    <div class="summary-details">

                        <div class="summary-item">
                            <span>Pelanggan</span>
                            <span id="summaryCustomer" class="summary-value">
                                Belum dipilih
                            </span>
                        </div>

                        <div class="summary-item">
                            <span>Jenis Layanan</span>
                            <span id="summaryService" class="summary-value">-</span>
                        </div>

                        <div class="summary-item">
                            <span>Harga per Kg</span>
                            <span id="summaryPrice" class="summary-value">Rp0/kg</span>
                        </div>

                        <div class="summary-item">
                            <span>Berat Pakaian</span>
                            <span id="summaryWeight" class="summary-value">0 kg</span>
                        </div>

                        <div class="summary-item">
                            <span>Estimasi Selesai</span>
                            <span id="summaryEstimate"
                                  class="summary-value summary-estimate">-</span>
                        </div>

                        <div class="summary-item">
                            <span>Metode Pembayaran</span>
                            <span id="summaryPayment" class="summary-value">-</span>
                        </div>

                    </div>

                    <div class="summary-total">

                        <span class="summary-total-label">
                            Total Pembayaran (Lunas di Awal)
                        </span>

                        <span class="summary-total-amount"
                              id="totalPreview">
                            Rp0
                        </span>

                    </div>

                    <button type="submit" class="btn-create-note">
                        Buat Nota
                    </button>

                </section>

            </div>

        </div>
    </form>
</div>

<!-- MODAL TAMBAH PELANGGAN -->
<div class="modal fade"
     id="modalTambahPelangganTrx"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST" action="<?= url('pelanggan/store') ?>">

                <input type="hidden"
                       name="redirect_to"
                       value="transaksi">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pelanggan Baru</h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">
                            Nama Lengkap <span class="required-mark">*</span>
                        </label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               required
                               maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Nomor Telepon <span class="required-mark">*</span>
                        </label>

                        <input type="text"
                               name="nomor_telepon"
                               class="form-control"
                               required
                               maxlength="20">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>

                        <textarea name="alamat"
                                  class="form-control"
                                  rows="2"></textarea>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan Pelanggan
                    </button>

                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const customers = <?= json_encode(array_map(fn($c) => [
        'id'      => (int) $c['id_pelanggan'],
        'nama'    => $c['nama'],
        'telepon' => $c['nomor_telepon'],
        'alamat'  => $c['alamat'] ?? ''
    ], $pelanggans), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    const customerSearch = document.getElementById('customerSearch');
    const customerId = document.getElementById('customerId');
    const customerSuggestions = document.getElementById('customerSuggestions');

    const selectedCustomer = document.getElementById('selectedCustomer');
    const selectedCustomerName = document.getElementById('selectedCustomerName');
    const selectedCustomerDetail = document.getElementById('selectedCustomerDetail');
    const changeCustomer = document.getElementById('changeCustomer');

    const weightInput = document.getElementById('weightInput');
    const serviceRadios = document.querySelectorAll('.service-radio');
    const serviceSelect = document.getElementById('serviceSelect');

    const paymentButtons = document.querySelectorAll('.payment-btn');
    const paymentMethod = document.getElementById('paymentMethod');

    const summaryCustomer = document.getElementById('summaryCustomer');
    const summaryService = document.getElementById('summaryService');
    const summaryPrice = document.getElementById('summaryPrice');
    const summaryWeight = document.getElementById('summaryWeight');
    const summaryEstimate = document.getElementById('summaryEstimate');
    const summaryPayment = document.getElementById('summaryPayment');
    const totalPreview = document.getElementById('totalPreview');

    function formatRupiah(value) {
        return 'Rp ' + Math.round(value).toLocaleString('id-ID');
    }

    // PILIH PELANGGAN (AUTOCOMPLETE REKOMENDASI PELANGGAN SEPERTI RIWAYAT TRANSAKSI)
    const transactionSearch = document.getElementById('transactionSearch');
    const customerSearchWrapper = document.getElementById('customerSearchWrapper');
    const btnSearchCustomer = document.getElementById('btnSearchCustomer');

    let activeIndex = -1;
    let debounceTimer = null;
    let currentQuery = '';

    function escapeHTML(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function selectCustomer(customer) {
        if (!customer) return;

        customerId.value = customer.id;
        customerSearch.value = customer.nama;

        selectedCustomerName.textContent = customer.nama;
        selectedCustomerDetail.textContent =
            customer.telepon +
            (customer.alamat ? ' • ' + customer.alamat : '');

        selectedCustomer.style.display = 'flex';
        if (transactionSearch) {
            transactionSearch.style.display = 'none';
        }
        closeSuggestions();

        // Pastikan data pelanggan ada di list customers untuk sinkronisasi ringkasan biaya
        if (!customers.some(c => c.id === customer.id)) {
            customers.push(customer);
        }

        updateSummary();
    }

    function closeSuggestions() {
        if (!customerSuggestions) return;
        customerSuggestions.style.display = 'none';
        customerSuggestions.innerHTML = '';
        activeIndex = -1;
    }

    function filterLocal(query) {
        const q = query.toLowerCase().trim();
        if (!q) return [];
        return customers.filter(c =>
            (c.nama && c.nama.toLowerCase().includes(q)) ||
            (c.telepon && c.telepon.includes(q))
        );
    }

    function renderSuggestions(matches, query) {
        if (!customerSuggestions) return;
        customerSuggestions.innerHTML = '';
        activeIndex = -1;

        if (!matches || matches.length === 0) {
            customerSuggestions.innerHTML =
                '<div class="riwayat-auto-empty">Pelanggan tidak ditemukan.</div>';
            customerSuggestions.style.display = 'block';
            return;
        }

        matches.forEach((c, idx) => {
            const id = Number(c.id || c.id_pelanggan);
            const nama = c.nama || '';
            const telepon = c.telepon || c.nomor_telepon || '';
            const alamat = c.alamat || '';

            const item = document.createElement('div');
            item.className = 'riwayat-auto-item';
            item.setAttribute('role', 'option');
            item.setAttribute('data-index', idx);
            item.setAttribute('data-id', id);

            item.innerHTML = `
                <div class="riwayat-auto-name">${escapeHTML(nama)}</div>
                <div class="riwayat-auto-phone">${escapeHTML(telepon)}</div>
            `;

            item.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const matchedCustomer = customers.find(itemC => itemC.id === id) || {
                    id: id,
                    nama: nama,
                    telepon: telepon,
                    alamat: alamat
                };
                selectCustomer(matchedCustomer);
            });

            customerSuggestions.appendChild(item);
        });

        customerSuggestions.style.display = 'block';
    }

    async function fetchSuggestions(query) {
        currentQuery = query;
        let found = false;

        try {
            const res = await fetch('<?= url('transaksi/caripelanggan') ?>?q=' + encodeURIComponent(query));
            if (res.ok) {
                const data = await res.json();
                if (currentQuery === query) {
                    renderSuggestions(data, query);
                    found = true;
                }
            }
        } catch (err) {
            // Gunakan fallback filter lokal jika koneksi AJAX gagal
        }

        if (!found && currentQuery === query) {
            const localData = filterLocal(query);
            renderSuggestions(localData, query);
        }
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

    if (customerSearch) {
        customerSearch.addEventListener('input', function () {
            customerId.value = '';
            selectedCustomer.style.display = 'none';
            updateSummary();

            const val = this.value.trim();
            if (val === '') {
                closeSuggestions();
                return;
            }

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                fetchSuggestions(val);
            }, 120);
        });

        customerSearch.addEventListener('keydown', function (e) {
            if (!customerSuggestions) return;
            const items = customerSuggestions.querySelectorAll('.riwayat-auto-item');
            if (customerSuggestions.style.display === 'block' && items.length > 0) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    activeIndex = (activeIndex + 1) % items.length;
                    updateActiveItem(items);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeIndex = (activeIndex - 1 + items.length) % items.length;
                    updateActiveItem(items);
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (activeIndex >= 0 && items[activeIndex]) {
                        items[activeIndex].click();
                    } else if (items.length > 0) {
                        items[0].click();
                    }
                } else if (e.key === 'Escape') {
                    closeSuggestions();
                }
            }
        });

        customerSearch.addEventListener('focus', function () {
            const val = this.value.trim();
            if (val !== '' && customerSuggestions && customerSuggestions.style.display !== 'block') {
                fetchSuggestions(val);
            }
        });
    }

    if (btnSearchCustomer) {
        btnSearchCustomer.addEventListener('click', function (e) {
            e.preventDefault();
            customerSearch.focus();
            const val = customerSearch.value.trim();
            if (val !== '') {
                fetchSuggestions(val);
            }
        });
    }

    if (changeCustomer) {
        changeCustomer.addEventListener('click', function () {
            customerId.value = '';
            customerSearch.value = '';
            if (transactionSearch) {
                transactionSearch.style.display = 'flex';
            }
            selectedCustomer.style.display = 'none';
            closeSuggestions();
            updateSummary();
            customerSearch.focus();
        });
    }

    document.addEventListener('click', function (event) {
        if (customerSearchWrapper && !customerSearchWrapper.contains(event.target)) {
            closeSuggestions();
        }
    });

    // PILIH LAYANAN
    function updateServiceCardStyles() {
        serviceRadios.forEach(radio => {
            const card = radio.closest('.service-option');
            if (card) {
                card.classList.toggle('selected', radio.checked);
            }
        });
    }

    serviceRadios.forEach(radio => {

        radio.addEventListener('change', function () {

            serviceSelect.value = this.value;
            updateServiceCardStyles();
            updateSummary();
        });
    });

    const checkedRadio = document.querySelector('.service-radio:checked');

    if (checkedRadio) {
        serviceSelect.value = checkedRadio.value;
        updateServiceCardStyles();
    }

    // METODE PEMBAYARAN
    paymentButtons.forEach(button => {

        button.addEventListener('click', function () {

            paymentButtons.forEach(btn => {
                btn.classList.remove('active');
            });

            this.classList.add('active');

            paymentMethod.value = this.dataset.method;

            updateSummary();
        });
    });

    // UPDATE RINGKASAN
    function updateSummary() {

        const customer = customers.find(
            c => c.id == customerId.value
        );

        summaryCustomer.textContent = customer
            ? customer.nama + ' (' + customer.telepon + ')'
            : 'Belum dipilih';

        const selectedService = document.querySelector(
            '.service-radio:checked'
        );

        const weight = parseFloat(weightInput.value) || 0;

        if (selectedService) {

            const price = parseFloat(selectedService.dataset.price) || 0;
            const duration = parseInt(selectedService.dataset.duration, 10);

            summaryService.textContent = selectedService.dataset.name;
            summaryPrice.textContent = formatRupiah(price) + '/kg';

            if (Number.isFinite(duration) && duration > 0) {

                const finishDate = new Date(
                    Date.now() + duration * 60 * 60 * 1000
                );

                summaryEstimate.textContent =
                    finishDate.toLocaleString('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });

            } else {

                summaryEstimate.textContent = '0 jam (langsung)';
            }

            totalPreview.textContent = formatRupiah(weight * price);

        } else {

            summaryService.textContent = '-';
            summaryPrice.textContent = 'Rp0/kg';
            summaryEstimate.textContent = '-';
            totalPreview.textContent = 'Rp0';
        }

        summaryWeight.textContent =
            weight.toLocaleString('id-ID') + ' kg';

        summaryPayment.textContent = paymentMethod.value ? paymentMethod.value : '-';
    }

    weightInput.addEventListener('input', updateSummary);

    // VALIDASI FORM
    document.getElementById('transactionForm').addEventListener('submit', function (event) {

        if (!customerId.value) {
            event.preventDefault();
            alert('Silakan pilih pelanggan terlebih dahulu.');
            if (transactionSearch) transactionSearch.style.display = 'flex';
            customerSearch.style.display = 'block';
            customerSearch.focus();
            return;
        }

        if (!serviceSelect.value) {
            event.preventDefault();
            alert('Silakan pilih jenis layanan.');
            return;
        }

        const weight = parseFloat(weightInput.value);

        if (isNaN(weight) || weight <= 0) {
            event.preventDefault();
            alert('Masukkan berat pakaian yang valid (lebih dari 0 kg).');
            weightInput.focus();
            return;
        }

        if (!paymentMethod.value) {
            event.preventDefault();
            alert('Silakan pilih metode pembayaran.');
            return;
        }
    });

    updateSummary();

});
</script>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
