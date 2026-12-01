<?php
require_once __DIR__ . '/../templates/header.php';
?>

<!-- ACTION BAR: TOMBOL TAMBAH PELANGGAN DI KANAN ATAS -->
<div class="customer-action-bar">
    <button type="button" class="btn-tambah-pelanggan" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan">
        <i class="bi bi-person-plus"></i> Tambah Pelanggan
    </button>
</div>

<!-- CARD UTAMA MANAJEMEN PELANGGAN -->
<section class="customer-card">

    <!-- FORM PENCARIAN DENGAN AUTOCOMPLETE (SAMA DENGAN RIWAYAT TRANSAKSI) -->
    <form method="GET" action="<?= url('pelanggan') ?>" class="riwayat-search-form mb-4" id="pelangganSearchForm" autocomplete="off">
        <div class="riwayat-search-wrapper" id="pelangganSearchWrapper">
            <label for="pelangganSearchInput" class="riwayat-search-bar mb-0" id="pelangganSearchBar">
                <button type="submit" class="riwayat-search-icon-btn" title="Cari Pelanggan" aria-label="Cari">
                    <i class="bi bi-search"></i>
                </button>
                <input
                    type="text"
                    class="riwayat-search-input"
                    name="q"
                    id="pelangganSearchInput"
                    placeholder="Cari nama atau nomor telepon..."
                    value="<?= e($keyword) ?>"
                    autocomplete="off"
                >
                <span class="riwayat-dropdown-icon">
                    <i class="bi bi-chevron-down"></i>
                </span>
            </label>

            <!-- Dropdown Rekomendasi Pelanggan -->
            <div class="riwayat-autocomplete-dropdown" id="pelangganAutocompleteDropdown" style="display: none;" role="listbox"></div>
        </div>
    </form>

    <!-- JUDUL DAFTAR PELANGGAN -->
    <div class="customer-table-header">
        <h2 class="customer-table-title">Daftar Pelanggan</h2>
    </div>

    <!-- TABEL PELANGGAN -->
    <div class="table-responsive">
        <table class="table customer-table mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Nomor Telepon</th>
                    <th>Alamat</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($pelanggans)): ?>
                <tr>
                    <td colspan="4" class="empty-data">
                        <?= $keyword !== '' ? 'Tidak ada pelanggan yang cocok dengan "' . e($keyword) . '".' : 'Belum ada data pelanggan.' ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($pelanggans as $i => $p): ?>
                    <tr>
                        <td><span class="customer-name"><?= e($p['nama']) ?></span></td>
                        <td><span class="customer-phone"><?= e($p['nomor_telepon']) ?></span></td>
                        <td><span class="customer-address"><?= e($p['alamat']) ?></span></td>
                        <td>
                            <div class="d-flex gap-2 align-items-center">
                                <a href="<?= url('pelanggan?edit=' . (int)$p['id_pelanggan'] . ($keyword !== '' ? '&q=' . urlencode($keyword) : '')) ?>"
                                   class="btn-pelanggan-edit" title="Edit Pelanggan">
                                    Edit
                                </a>

                                <form method="POST" action="<?= url('pelanggan/delete/' . (int)$p['id_pelanggan']) ?>"
                                      class="d-inline delete-pelanggan-form"
                                      data-nama="<?= e($p['nama']) ?>"
                                      data-has-trx="<?= !empty($p['total_transaksi']) && (int)$p['total_transaksi'] > 0 ? '1' : '0' ?>">
                                    <input type="hidden" name="id_pelanggan" value="<?= (int)$p['id_pelanggan'] ?>">
                                    <button type="submit" class="btn-pelanggan-hapus" title="Hapus Pelanggan">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- INFORMASI JUMLAH PELANGGAN & PAGINATION -->
    <div class="customer-card-footer d-flex justify-content-between align-items-center">
        <span class="customer-total-info">
            Total <?= number_format($totalRows, 0, ',', '.') ?> pelanggan terdaftar
            <?php if ($totalPages > 1): ?>
                (Halaman <?= $page ?> dari <?= $totalPages ?>)
            <?php endif; ?>
        </span>

        <?php if ($totalPages > 1): ?>
            <nav aria-label="Navigasi Halaman">
                <ul class="pagination pagination-sm mb-0">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= url('pelanggan?page=' . ($page - 1) . ($keyword !== '' ? '&q=' . urlencode($keyword) : '')) ?>">
                                &laquo;
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                            <a class="page-link" href="<?= url('pelanggan?page=' . $p . ($keyword !== '' ? '&q=' . urlencode($keyword) : '')) ?>">
                                <?= $p ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= url('pelanggan?page=' . ($page + 1) . ($keyword !== '' ? '&q=' . urlencode($keyword) : '')) ?>">
                                &raquo;
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

</section>

<!-- MODAL TAMBAH PELANGGAN -->
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= url('pelanggan/store') ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pelanggan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="required-mark">*</span></label>
                        <input type="text" name="nama" class="form-control" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon / WhatsApp <span class="required-mark">*</span></label>
                        <input type="text" name="nomor_telepon" class="form-control" required maxlength="20">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary customer-save-button">Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT PELANGGAN (Otomatis Tampil bila ada ?edit=) -->
<?php if (!empty($editData)): ?>
<div class="modal fade" id="modalEditPelanggan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= url('pelanggan/store') ?>">
                <input type="hidden" name="id_pelanggan" value="<?= (int)$editData['id_pelanggan'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Pelanggan</h5>
                    <a href="<?= url('pelanggan' . ($keyword !== '' ? '?q=' . urlencode($keyword) : '')) ?>" class="btn-close"></a>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="required-mark">*</span></label>
                        <input type="text" name="nama" class="form-control" value="<?= e($editData['nama']) ?>" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon / WhatsApp <span class="required-mark">*</span></label>
                        <input type="text" name="nomor_telepon" class="form-control" value="<?= e($editData['nomor_telepon']) ?>" required maxlength="20">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2"><?= e($editData['alamat']) ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="<?= url('pelanggan' . ($keyword !== '' ? '?q=' . urlencode($keyword) : '')) ?>" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary customer-save-button">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('modalEditPelanggan');
    if (el) {
        new bootstrap.Modal(el).show();
    }
});
</script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // -------------------------------------------------------------
    // 1. AUTOCOMPLETE REKOMENDASI PELANGGAN
    // -------------------------------------------------------------
    const searchForm = document.getElementById('pelangganSearchForm');
    const searchInput = document.getElementById('pelangganSearchInput');
    const searchWrapper = document.getElementById('pelangganSearchWrapper');
    const dropdown = document.getElementById('pelangganAutocompleteDropdown');

    // Data pelanggan awal dari database
    const initialCustomers = <?= json_encode(array_map(fn($c) => [
        'id'      => (int) $c['id_pelanggan'],
        'nama'    => (string) $c['nama'],
        'telepon' => (string) ($c['nomor_telepon'] ?? '')
    ], $allCustomers ?? []), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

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
            const res = await fetch('<?= url('pelanggan/cari') ?>?q=' + encodeURIComponent(query));
            if (res.ok) {
                const data = await res.json();
                if (currentQuery === query) {
                    renderDropdown(data, query);
                    found = true;
                }
            }
        } catch (err) {
            // Gunakan fallback filter lokal jika koneksi AJAX terkendala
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
    // 2. LOGIKA VALIDASI HAPUS PELANGGAN
    // -------------------------------------------------------------
    document.querySelectorAll('.delete-pelanggan-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            const hasTrx = this.getAttribute('data-has-trx') === '1';
            const nama = this.getAttribute('data-nama') || 'pelanggan ini';

            if (hasTrx) {
                e.preventDefault();
                alert('Pelanggan tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
                return false;
            }

            const yakin = confirm('Apakah Anda yakin ingin menghapus pelanggan ' + nama + '?');
            if (!yakin) {
                e.preventDefault();
                return false;
            }
        });
    });
});
</script>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
