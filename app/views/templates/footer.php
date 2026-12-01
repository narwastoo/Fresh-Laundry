<?php
/**
 * Fresh Laundry POS - Footer Template
 */
?>
        </main>

        <footer class="app-footer">
            @Fresh Laundry - Sistem Kasir Laundry
        </footer>

    </div>

</div>

<!-- Bootstrap 5.3 Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="<?= asset('js/script.js') ?>"></script>

<script>
(function () {
    const btn     = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    if (!btn || !sidebar) return;

    const toggleMenu = () => {
        sidebar.classList.toggle('show');
        if (overlay) overlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
    };

    btn.addEventListener('click', toggleMenu);
    if (overlay) overlay.addEventListener('click', toggleMenu);
})();

// Auto-dismiss & Close Toast Notification (2 Detik)
(function () {
    const toast = document.getElementById('appToast');
    const closeBtn = document.getElementById('closeAppToast');
    if (!toast) return;

    function hideToast() {
        toast.classList.add('hide-toast');
        setTimeout(() => {
            const container = document.getElementById('appToastContainer');
            if (container) container.remove();
        }, 320);
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            hideToast();
        });
    }

    // Otomatis menghilang setelah 2 detik
    setTimeout(hideToast, 2000);
})();
</script>

</body>
</html>
