<?php
/**
 * Fresh Laundry POS - Halaman Konfirmasi Password Akses Rekapitulasi
 */
require_once __DIR__ . '/../templates/header.php';
?>

<div class="verifikasi-wrapper">
    <div class="verifikasi-card">
        <!-- 1. Ikon Gembok di bagian atas popup -->
        <div class="verifikasi-icon-box">
            <i class="bi bi-lock"></i>
        </div>

        <!-- 2. Judul Konfirmasi Password & Hapus Deskripsi -->
        <h2 class="verifikasi-title">Konfirmasi Password</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-start py-2 px-3 mb-3" style="font-size: var(--fs-label); border-radius: 10px;">
                <i class="bi bi-exclamation-triangle me-1"></i> <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= url('rekap/konfirmasi') ?>" autocomplete="off" id="formKonfirmasiPassword">
            <input type="hidden" name="username" value="<?= e($_SESSION['username'] ?? '') ?>">

            <!-- 4. Label Password Kasir (*) & 5. Input tanpa placeholder & 6. Ikon mata tampil/sembunyikan -->
            <div class="mb-4 text-start">
                <label class="form-label" for="konfirmPassword">Password Kasir <span class="text-danger">*</span></label>
                <div class="password-input-group">
                    <input
                        type="password"
                        id="konfirmPassword"
                        name="password"
                        class="form-control"
                        value=""
                        autocomplete="current-password"
                        required
                        autofocus
                    >
                    <button
                        type="button"
                        class="btn-toggle-password"
                        id="togglePasswordBtn"
                        aria-label="Tampilkan password"
                        tabindex="-1"
                    >
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>

            <!-- 7. Tombol Utama 'Lihat Rekapitulasi' & 8. Tombol Sekunder 'Batal' -->
            <div class="verifikasi-btn-actions">
                <a href="<?= url('dashboard') ?>" class="verifikasi-btn-cancel" id="btnBatalKonfirmasi">
                    Batal
                </a>
                <button type="submit" class="verifikasi-btn-submit">
                    Lihat Rekapitulasi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Fitur Tampil / Sembunyikan Password
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('konfirmPassword');
    const toggleIcon = document.getElementById('togglePasswordIcon');

    if (toggleBtn && passwordInput && toggleIcon) {
        toggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            toggleIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            toggleBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
            passwordInput.focus();
        });
    }

    // Tombol Batal: menutup popup / kembali ke halaman sebelumnya
    const btnBatal = document.getElementById('btnBatalKonfirmasi');
    if (btnBatal) {
        btnBatal.addEventListener('click', function (e) {
            if (window.history.length > 1 && document.referrer && document.referrer.includes(window.location.host)) {
                e.preventDefault();
                window.history.back();
            }
        });
    }
});
</script>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
