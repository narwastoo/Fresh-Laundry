<?php
require_once __DIR__ . '/../templates/header.php';
?>

<div class="page-heading">
    <div>
        <h1>Manajemen Layanan Laundry</h1>
        <p class="muted">Atur jenis layanan, tarif harga per kg, dan estimasi durasi pengerjaan.</p>
    </div>

    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahLayanan">
        <i class="bi bi-plus-lg"></i> Tambah Layanan
    </button>
</div>

<section class="panel">

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Layanan</th>
                    <th>Tarif per Kg</th>
                    <th>Durasi Pengerjaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($layanans)): ?>
                <tr>
                    <td colspan="5" class="empty-data">Belum ada layanan yang terdaftar.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($layanans as $i => $item): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= e($item['nama_layanan']) ?></strong></td>
                        <td><span class="badge bg-success fs-6"><?= rupiah($item['harga_per_kg']) ?>/kg</span></td>
                        <td><?= e(Layanan::formatDurasi((int)$item['durasi_jam'])) ?></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?= url('layanan?edit=' . (int)$item['id_layanan']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form method="POST" action="<?= url('layanan/delete/' . (int)$item['id_layanan']) ?>"
                                      onsubmit="return confirm('Hapus layanan <?= addslashes(e($item['nama_layanan'])) ?>?')">
                                    <input type="hidden" name="id_layanan" value="<?= (int)$item['id_layanan'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Hapus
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

</section>

<!-- MODAL TAMBAH LAYANAN -->
<div class="modal fade" id="modalTambahLayanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= url('layanan/store') ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Layanan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Layanan <span class="required-mark">*</span></label>
                        <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Cuci Kering Setrika" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tarif per Kg (Rp) <span class="required-mark">*</span></label>
                        <input type="number" name="harga_per_kg" class="form-control" placeholder="Contoh: 6000" min="500" step="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Durasi Pengerjaan (Jam) <span class="required-mark">*</span></label>
                        <input type="number" name="durasi_jam" class="form-control" placeholder="0 = cuci sendiri, 24 = 1 hari, 48 = 2 hari" min="0" required>
                        <small class="text-muted">Masukkan 0 jika cuci langsung di tempat tanpa estimasi jam.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Layanan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT LAYANAN -->
<?php if (!empty($editData)): ?>
<div class="modal fade" id="modalEditLayanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= url('layanan/store') ?>">
                <input type="hidden" name="id_layanan" value="<?= (int)$editData['id_layanan'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Layanan</h5>
                    <a href="<?= url('layanan') ?>" class="btn-close"></a>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Layanan <span class="required-mark">*</span></label>
                        <input type="text" name="nama_layanan" class="form-control" value="<?= e($editData['nama_layanan']) ?>" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tarif per Kg (Rp) <span class="required-mark">*</span></label>
                        <input type="number" name="harga_per_kg" class="form-control" value="<?= (float)$editData['harga_per_kg'] ?>" min="500" step="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Durasi Pengerjaan (Jam) <span class="required-mark">*</span></label>
                        <input type="number" name="durasi_jam" class="form-control" value="<?= (int)$editData['durasi_jam'] ?>" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="<?= url('layanan') ?>" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('modalEditLayanan');
    if (el) {
        new bootstrap.Modal(el).show();
    }
});
</script>
<?php endif; ?>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
