<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
check_admin();

// Ambil statistik real dari database
$total = $pdo->query("SELECT COUNT(*) FROM registrations")->fetchColumn();
$waiting = $pdo->query("SELECT COUNT(*) FROM registrations WHERE status = 'menunggu_verifikasi'")->fetchColumn();
$revision = $pdo->query("SELECT COUNT(*) FROM registrations WHERE status = 'perlu_perbaikan'")->fetchColumn();
$verified = $pdo->query("SELECT COUNT(*) FROM registrations WHERE status = 'terverifikasi'")->fetchColumn();
$accepted = $pdo->query("SELECT COUNT(*) FROM registrations WHERE status = 'diterima'")->fetchColumn();
$rejected = $pdo->query("SELECT COUNT(*) FROM registrations WHERE status = 'ditolak'")->fetchColumn();

// Ambil 5 pendaftar terbaru
$stmtRecent = $pdo->query("SELECT r.*, s.full_name, s.gender, s.birth_date, p.father_name, p.phone
    FROM registrations r
    JOIN students s ON r.student_id = s.id
    JOIN parents p ON r.parent_id = p.id
    ORDER BY r.id DESC LIMIT 5");
$recents = $stmtRecent->fetchAll();

$pageTitle = 'Dashboard Administrator';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4 admin-dashboard">
    <!-- Header Admin -->
    <div class="d-flex justify-content-between align-items-center mb-4 admin-dashboard-header">
        <div>
            <h3 class="fw-bold mb-1">Dashboard Administrasi PPDB</h3>
            <p class="text-muted small mb-0">Ringkasan pendaftaran online dan antrean verifikasi berkas.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= BASE_URL ?>/admin/reports/export_csv.php" class="btn btn-outline-success btn-sm rounded-pill px-3">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor CSV
            </a>
            <a href="<?= BASE_URL ?>/admin/registrations/index.php" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-table me-1"></i> Data Pendaftar
            </a>
        </div>
    </div>

    <!-- Stat KPI Cards -->
    <div class="row g-3 mb-4 admin-stat-grid">
        <div class="col-sm-4 col-md-2">
            <div class="card p-3 rounded-4 border-0 shadow-sm bg-white">
                <span class="small text-muted fw-bold">Total Pendaftar</span>
                <div class="fs-3 fw-bold text-dark mt-1"><?= $total ?></div>
                <small class="text-muted">Semua Data</small>
            </div>
        </div>
        <div class="col-sm-4 col-md-2">
            <div class="card p-3 rounded-4 border-0 shadow-sm bg-white">
                <span class="small text-primary fw-bold">Menunggu</span>
                <div class="fs-3 fw-bold text-primary mt-1"><?= $waiting ?></div>
                <small class="text-muted">Perlu Verifikasi</small>
            </div>
        </div>
        <div class="col-sm-4 col-md-2">
            <div class="card p-3 rounded-4 border-0 shadow-sm bg-white">
                <span class="small text-warning fw-bold">Revisi Berkas</span>
                <div class="fs-3 fw-bold text-warning mt-1"><?= $revision ?></div>
                <small class="text-muted">Perlu Perbaikan</small>
            </div>
        </div>
        <div class="col-sm-4 col-md-2">
            <div class="card p-3 rounded-4 border-0 shadow-sm bg-white">
                <span class="small text-info fw-bold">Terverifikasi</span>
                <div class="fs-3 fw-bold text-info mt-1"><?= $verified ?></div>
                <small class="text-muted">Berkas Lengkap</small>
            </div>
        </div>
        <div class="col-sm-4 col-md-2">
            <div class="card p-3 rounded-4 border-0 shadow-sm bg-white">
                <span class="small text-success fw-bold">Diterima</span>
                <div class="fs-3 fw-bold text-success mt-1"><?= $accepted ?></div>
                <small class="text-muted">Lolos PPDB</small>
            </div>
        </div>
        <div class="col-sm-4 col-md-2">
            <div class="card p-3 rounded-4 border-0 shadow-sm bg-white">
                <span class="small text-danger fw-bold">Ditolak</span>
                <div class="fs-3 fw-bold text-danger mt-1"><?= $rejected ?></div>
                <small class="text-muted">Tidak Lolos</small>
            </div>
        </div>
    </div>

    <!-- Pendaftar Terbaru Table -->
    <div class="card rounded-4 shadow-sm border-0 bg-white overflow-hidden admin-table-card">
        <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-clock-history me-1"></i> Pendaftar Terbaru</h6>
            <a href="<?= BASE_URL ?>/admin/registrations/index.php" class="small text-decoration-none">Lihat Semua &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>No. Registrasi</th>
                        <th>Nama Anak</th>
                        <th>Kelompok</th>
                        <th>Orang Tua</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recents as $r): ?>
                        <tr>
                            <td class="font-monospace fw-bold text-primary"><?= htmlspecialchars($r['registration_number']) ?></td>
                            <td><strong><?= htmlspecialchars($r['full_name']) ?></strong> (<?= $r['gender'] ?>)</td>
                            <td><?= format_class_group($r['class_group']) ?></td>
                            <td><?= htmlspecialchars($r['father_name'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($r['phone']) ?></td>
                            <td><?= get_status_badge($r['status']) ?></td>
                            <td class="text-center">
                                <a href="<?= BASE_URL ?>/admin/registrations/detail.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                                    Verifikasi
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>