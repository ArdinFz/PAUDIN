<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
check_parent();

if (!$pdo instanceof PDO) {
    throw new RuntimeException('Koneksi database tidak tersedia.');
}

$user = current_user();

// Cari data pendaftaran pengguna
$stmt = $pdo->prepare("SELECT r.*, s.full_name, s.nickname, s.birth_date, s.gender, s.birth_place, p.father_name, p.mother_name, p.phone as parent_phone
    FROM registrations r
    JOIN students s ON r.student_id = s.id
    JOIN parents p ON r.parent_id = p.id
    WHERE r.user_id = :uid
    ORDER BY r.id DESC LIMIT 1");
$stmt->execute([':uid' => $user['id']]);
$reg = $stmt->fetch();

// Ambil dokumen jika ada
$documents = [];
if ($reg) {
    $stmtDocs = $pdo->prepare("SELECT * FROM registration_documents WHERE registration_id = :rid");
    $stmtDocs->execute([':rid' => $reg['id']]);
    $documents = $stmtDocs->fetchAll();
}

$pageTitle = 'Dashboard Pendaftaran';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4 parent-dashboard">
    <!-- Welcome Card -->
    <div class="card bg-primary text-white p-4 rounded-4 shadow-sm border-0 mb-4 parent-dashboard-hero">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-2">Portal Orang Tua</span>
                <h2 class="fw-bold mb-1">Selamat Datang, <?= htmlspecialchars($user['name']) ?></h2>
                <p class="text-white-50 small mb-0">Pantau status berkas formulir calon siswa secara realtime.</p>
            </div>
            <div>
                <?php if ($reg): ?>
                    <a href="print_card.php" target="_blank" class="btn btn-light rounded-pill px-3 py-2 fw-bold text-primary shadow-sm">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Bukti Pendaftaran
                    </a>
                    <a href="registration_form.php" class="btn btn-warning rounded-pill px-3 py-2 fw-bold text-dark shadow-sm ms-2">
                        <i class="bi bi-pencil-square me-1"></i> Edit Formulir
                    </a>
                <?php else: ?>
                    <a href="registration_form.php" class="btn btn-warning rounded-pill px-4 py-2.5 fw-bold text-dark shadow">
                        <i class="bi bi-pencil-fill me-1"></i> Isi Formulir Sekarang
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (!$reg): ?>
        <div class="card p-5 text-center border-0 shadow-sm rounded-4 bg-white parent-empty-card">
            <i class="bi bi-file-earmark-text text-primary display-4 mb-3"></i>
            <h4 class="fw-bold">Anda Belum Mengisi Formulir Pendaftaran</h4>
            <p class="text-muted small mx-auto" style="max-width: 500px;">
                Silakan lengkapi formulir pendaftaran 5 tahap (Data Orang Tua, Data Siswa, Administrasi, Dokumen, dan Review) untuk mendapatkan nomor pendaftaran resmi.
            </p>
            <div class="mt-3">
                <a href="registration_form.php" class="btn btn-primary rounded-pill px-4 py-2.5 fw-bold">Mulai Pendaftaran Online</a>
            </div>
        </div>
    <?php else: ?>
        <!-- Banner Alert Status -->
        <?php if ($reg['status'] === 'perlu_perbaikan'): ?>
            <div class="alert alert-warning border-warning p-4 rounded-4 shadow-sm mb-4 parent-status-alert">
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-exclamation-triangle-fill fs-2 text-warning"></i>
                    <div>
                        <h5 class="fw-bold text-dark mb-1">Perhatian: Berkas Anda Memerlukan Perbaikan!</h5>
                        <p class="small text-dark mb-2"><strong>Catatan dari Admin:</strong> <?= htmlspecialchars($reg['status_notes']) ?></p>
                        <a href="registration_form.php" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold">Unggah Ulang Perbaikan Berkas</a>
                    </div>
                </div>
            </div>
        <?php elseif ($reg['status'] === 'diterima'): ?>
            <div class="alert alert-success border-success p-4 rounded-4 shadow-sm mb-4 parent-status-alert">
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-award-fill fs-2 text-success"></i>
                    <div>
                        <h5 class="fw-bold text-dark mb-1">SELAMAT! Calon Siswa DITERIMA di <?= format_class_group($reg['class_group']) ?></h5>
                        <p class="small text-dark mb-2"><?= htmlspecialchars($reg['status_notes'] ?: 'Silakan cetak bukti pendaftaran dan ikuti jadwal pertemuan orang tua murid baru.') ?></p>
                        <a href="print_card.php" target="_blank" class="btn btn-success btn-sm rounded-pill px-3 fw-bold">Cetak Bukti Penerimaan</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Detail Pendaftaran Card -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card p-4 rounded-4 shadow-sm border-0 bg-white">
                    <div class="d-flex justify-content-between align-items-center pb-3 border-bottom mb-3">
                        <div>
                            <span class="small text-muted">Nomor Registrasi:</span>
                            <div class="fs-5 fw-bold text-primary font-monospace"><?= htmlspecialchars($reg['registration_number']) ?></div>
                        </div>
                        <div>
                            <?= get_status_badge($reg['status']) ?>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3 fs-6 text-primary"><i class="bi bi-person-fill me-1"></i> Data Calon Peserta Didik</h5>
                    <div class="row g-2 small mb-4">
                        <div class="col-sm-6 p-2 bg-light rounded-3">Nama Siswa: <strong><?= htmlspecialchars($reg['full_name']) ?> (<?= htmlspecialchars($reg['nickname'] ?? '-') ?>)</strong></div>
                        <div class="col-sm-6 p-2 bg-light rounded-3">Kelompok: <strong><?= format_class_group($reg['class_group']) ?></strong></div>
                        <div class="col-sm-6 p-2 bg-light rounded-3">TTL: <strong><?= htmlspecialchars($reg['birth_place']) ?>, <?= htmlspecialchars($reg['birth_date']) ?></strong></div>
                        <div class="col-sm-6 p-2 bg-light rounded-3">Jenis Kelamin: <strong><?= $reg['gender'] === 'L' ? 'Laki-Laki' : 'Perempuan' ?></strong></div>
                    </div>

                    <h5 class="fw-bold mb-3 fs-6 text-primary"><i class="bi bi-file-earmark-check-fill me-1"></i> Dokumen yang Diunggah (<?= count($documents) ?>)</h5>
                    <div class="list-group list-group-flush small">
                        <?php foreach ($documents as $doc): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center px-2 py-2">
                                <div>
                                    <i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>
                                    <strong><?= htmlspecialchars($doc['document_type']) ?></strong> (<?= htmlspecialchars($doc['file_name']) ?>)
                                    <?php if (!empty($doc['admin_note'])): ?>
                                        <div class="text-danger small mt-0.5">Catatan: <?= htmlspecialchars($doc['admin_note']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <span class="badge bg-<?= $doc['status'] === 'valid' ? 'success' : ($doc['status'] === 'perlu_perbaikan' ? 'warning text-dark' : 'secondary') ?>">
                                    <?= htmlspecialchars($doc['status']) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card p-4 rounded-4 shadow-sm border-0 bg-white">
                    <h5 class="fw-bold fs-6 mb-3 text-primary"><i class="bi bi-clock-history me-1"></i> Bantuan Panitia</h5>
                    <p class="small text-muted">Jika membutuhkan informasi lebih lanjut mengenai berkas atau jadwal observasi, silakan hubungi panitia PPDB melalui WhatsApp.</p>
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-outline-success w-100 rounded-pill small py-2 fw-bold">
                        <i class="bi bi-whatsapp me-1"></i> WhatsApp Panitia PPDB
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>