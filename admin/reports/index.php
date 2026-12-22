<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
check_admin();

$stmt = $pdo->query("SELECT r.*, s.full_name, s.gender, s.birth_date, s.birth_place, p.father_name, p.phone
    FROM registrations r
    JOIN students s ON r.student_id = s.id
    JOIN parents p ON r.parent_id = p.id
    ORDER BY r.id ASC");
$rows = $stmt->fetchAll();

$pageTitle = 'Laporan Administrasi PPDB';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4 admin-page">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h3 class="fw-bold mb-1">Laporan Rekapitulasi Pendaftaran</h3>
            <p class="text-muted small mb-0">Format resmi untuk cetak administrasi sekolah.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="export_csv.php" class="btn btn-outline-success btn-sm rounded-pill px-3">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Unduh CSV
            </a>
            <button onclick="window.print()" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="card p-4 p-sm-5 rounded-4 border-0 shadow-sm bg-white">
        <!-- Kop Surat -->
        <div class="text-center pb-3 border-bottom mb-4">
            <h4 class="fw-bold text-uppercase mb-0">TK PAUDIN CERIA NUSANTARA</h4>
            <p class="mb-0 small text-muted">LAPORAN REKAPITULASI PENERIMAAN PESERTA DIDIK BARU (PPDB) TAHUN AJARAN 2026/2027</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm small align-middle mb-4">
                <thead class="table-light text-center">
                    <tr>
                        <th width="40">No</th>
                        <th>No. Registrasi</th>
                        <th>Nama Calon Siswa</th>
                        <th>L/P</th>
                        <th>Tempat, Tanggal Lahir</th>
                        <th>Kelompok</th>
                        <th>Nama Orang Tua</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $idx => $r): ?>
                        <tr>
                            <td class="text-center"><?= $idx + 1 ?></td>
                            <td class="font-monospace fw-bold"><?= htmlspecialchars($r['registration_number']) ?></td>
                            <td><?= htmlspecialchars($r['full_name']) ?></td>
                            <td class="text-center"><?= $r['gender'] ?></td>
                            <td><?= htmlspecialchars($r['birth_place']) ?>, <?= htmlspecialchars($r['birth_date']) ?></td>
                            <td><?= format_class_group($r['class_group']) ?></td>
                            <td><?= htmlspecialchars($r['father_name']) ?></td>
                            <td class="text-center uppercase fw-bold"><?= strtoupper($r['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row text-center small mt-5 pt-4">
            <div class="col-6">
                <p class="mb-5">Ketua Panitia PPDB,</p>
                <p class="fw-bold text-decoration-underline mb-0">Siti Rahmah, S.Pd.</p>
                <span class="text-muted">NIP: 19820512 200801 2 004</span>
            </div>
            <div class="col-6">
                <p class="mb-5">Kepala Sekolah,</p>
                <p class="fw-bold text-decoration-underline mb-0">Dra. Hj. Nurjanah, M.Pd.</p>
                <span class="text-muted">NIP: 19750814 200212 2 001</span>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
