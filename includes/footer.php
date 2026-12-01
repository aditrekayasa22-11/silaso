<?php
/**
 * =====================================================================
 *  FOOTER / LAYOUT BAWAH
 *  File : includes/footer.php
 * =====================================================================
 */
?>
        </main>

        <footer class="app-footer">
            &copy; <?= date('Y') ?> <?= e(APP_NAME) ?>
            &middot; Versi <?= e(APP_VERSION) ?>
            &middot; Ujian Praktik PHP Native &amp; Bootstrap 5
        </footer>
    </div><!-- /app-main -->
</div><!-- /d-flex -->

<script src="<?= asset('vendor/bootstrap.bundle.min.js') ?>"></script>
<script>
    // Konfirmasi sebelum logout / hapus data
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (event) {
            if (!confirm(el.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });

    // Tutup alert otomatis setelah 5 detik
    document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
        setTimeout(function () {
            bootstrap.Alert.getOrCreateInstance(alert).close();
        }, 5000);
    });
</script>
</body>
</html>
