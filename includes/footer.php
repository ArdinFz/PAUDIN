<?php
require_once __DIR__ . '/../config/app.php';
?>
<footer class="bg-dark text-white py-4 mt-auto border-top no-print">
    <div class="container text-center">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="text-start">
                <span class="fw-bold fs-6"><i class="bi bi-mortarboard-fill text-warning me-1"></i> PAUDIN</span>
                <p class="text-white-50 small mb-0">Sistem Informasi Pendaftaran Online Anak TK (PHP Native + MySQL + Bootstrap 5)</p>
            </div>
            <div class="text-end">
                <small class="text-white-50">&copy; <?= date('Y') ?> PAUDIN. Dikembangkan untuk kemudahan administrasi sekolah.</small>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Custom JS -->
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
