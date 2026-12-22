<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
check_admin();

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT r.*, s.full_name, s.nickname, s.nik as s_nik, s.no_akta, s.gender, s.birth_place, s.birth_date, s.child_number, s.total_siblings,
    p.father_name, p.father_nik, p.father_job, p.mother_name, p.mother_nik, p.mother_job, p.phone as p_phone, p.email as p_email, p.address
    FROM registrations r
    JOIN students s ON r.student_id = s.id
    JOIN parents p ON r.parent_id = p.id
    WHERE r.id = ?");
$stmt->execute([$id]);
$reg = $stmt->fetch();

if (!$reg) {
    header('Location: index.php?error=notfound');
    exit;
}

// Ambil dokumen
$stmtDocs = $pdo->prepare("SELECT * FROM registration_documents WHERE registration_id = ?");
$stmtDocs->execute([$id]);
$documents = $stmtDocs->fetchAll();

$actionError = '';

// Proses Verifikasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? 'menunggu_verifikasi';
    $notes = trim($_POST['notes'] ?? '');
    $adminName = !empty($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Administrator PAUDIN';

    try {
        $stmtUp = $pdo->prepare("UPDATE registrations SET status = ?, status_notes = ?, verified_at = NOW(), verified_by = ? WHERE id = ?");
        $stmtUp->execute([$status, $notes, $adminName, $id]);

        // History
        $stmtH = $pdo->prepare("INSERT INTO registration_status_histories (registration_id, status, changed_by, notes) VALUES (?,?,?,?)");
        $stmtH->execute([$id, $status, $adminName, $notes]);

        set_flash('success', 'Status pendaftaran berhasil diperbarui menjadi: ' . strtoupper(str_replace('_', ' ', $status)));
        header("Location: detail.php?id=$id");
        exit;
    } catch (Exception $e) {
        $actionError = 'Gagal menyimpan keputusan verifikasi: ' . htmlspecialchars($e->getMessage());
    }
}

$pageTitle = 'Verifikasi Berkas - ' . $reg['registration_number'];
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4 admin-page">
    <?php if (!empty($actionError)): ?>
        <div class="alert alert-danger rounded-3 shadow-sm mb-3">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $actionError ?>
        </div>
    <?php endif; ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pendaftar
        </a>
        <div>
            <?= get_status_badge($reg['status']) ?>
        </div>
    </div>

    <div class="row g-4">
        <!-- Biodata -->
        <div class="col-lg-7">
            <div class="card p-4 rounded-4 border-0 shadow-sm bg-white mb-4">
                <h5 class="fw-bold fs-6 text-primary mb-3">Identitas Calon Siswa</h5>
                <table class="table table-sm table-borderless small mb-0">
                    <tr><td width="160"><strong>Nomor Registrasi</strong></td><td>: <span class="font-monospace fw-bold text-primary"><?= htmlspecialchars($reg['registration_number']) ?></span></td></tr>
                    <tr><td><strong>Nama Lengkap</strong></td><td>: <?= htmlspecialchars($reg['full_name']) ?> (<?= htmlspecialchars($reg['nickname'] ?? '-') ?>)</td></tr>
                    <tr><td><strong>Jenis Kelamin</strong></td><td>: <?= $reg['gender'] === 'L' ? 'Laki-Laki' : 'Perempuan' ?></td></tr>
                    <tr><td><strong>TTL</strong></td><td>: <?= htmlspecialchars($reg['birth_place']) ?>, <?= htmlspecialchars($reg['birth_date']) ?></td></tr>
                    <tr><td><strong>Kelompok</strong></td><td>: <?= format_class_group($reg['class_group']) ?></td></tr>
                    <tr><td><strong>Waktu Belajar</strong></td><td>: <?= $reg['study_time'] === 'pagi' ? 'Pagi (Reguler)' : 'Full Day' ?></td></tr>
                    <tr><td><strong>NIK Anak</strong></td><td>: <?= htmlspecialchars($reg['s_nik'] ?? '-') ?></td></tr>
                    <tr><td><strong>No. Akta</strong></td><td>: <?= htmlspecialchars($reg['no_akta'] ?? '-') ?></td></tr>
                </table>
            </div>

            <div class="card p-4 rounded-4 border-0 shadow-sm bg-white mb-4">
                <h5 class="fw-bold fs-6 text-primary mb-3">Data Orang Tua / Wali</h5>
                <table class="table table-sm table-borderless small mb-0">
                    <tr><td width="160"><strong>Ayah / Pekerjaan</strong></td><td>: <?= htmlspecialchars($reg['father_name']) ?> (<?= htmlspecialchars($reg['father_job'] ?? '-') ?>)</td></tr>
                    <tr><td><strong>Ibu / Pekerjaan</strong></td><td>: <?= htmlspecialchars($reg['mother_name']) ?> (<?= htmlspecialchars($reg['mother_job'] ?? '-') ?>)</td></tr>
                    <tr><td><strong>No. WhatsApp</strong></td><td>: <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $reg['p_phone']) ?>" target="_blank" class="fw-bold text-success"><?= htmlspecialchars($reg['p_phone']) ?></a></td></tr>
                    <tr><td><strong>Email</strong></td><td>: <?= htmlspecialchars($reg['p_email']) ?></td></tr>
                    <tr><td><strong>Alamat</strong></td><td>: <?= htmlspecialchars($reg['address']) ?></td></tr>
                </table>
            </div>

            <!-- Dokumen -->
            <div class="card p-4 rounded-4 border-0 shadow-sm bg-white">
                <h5 class="fw-bold fs-6 text-primary mb-3">Dokumen yang Diunggah (<?= count($documents) ?>)</h5>
                <div class="list-group list-group-flush small">
                    <?php foreach ($documents as $doc): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <div>
                                <i class="bi bi-file-earmark-check-fill text-success me-2"></i>
                                <strong><?= htmlspecialchars($doc['document_type']) ?></strong>: <?= htmlspecialchars($doc['file_name']) ?>
                            </div>
                            <div>
                                <a href="<?= BASE_URL ?>/<?= htmlspecialchars($doc['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2">Lihat</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Form Keputusan Admin -->
        <div class="col-lg-5">
            <div class="card p-4 rounded-4 border-0 shadow-sm bg-white sticky-top" style="top: 90px;">
                <h5 class="fw-bold fs-6 text-primary mb-3"><i class="bi bi-shield-check me-1"></i> Keputusan Verifikasi</h5>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih Status Baru:</label>
                        <select name="status" class="form-select form-select-sm fw-bold">
                            <option value="terverifikasi" <?= $reg['status'] === 'terverifikasi' ? 'selected' : '' ?>>1. Setujui Berkas (Terverifikasi)</option>
                            <option value="perlu_perbaikan" <?= $reg['status'] === 'perlu_perbaikan' ? 'selected' : '' ?>>2. Minta Perbaikan (Revisi Berkas)</option>
                            <option value="diterima" <?= $reg['status'] === 'diterima' ? 'selected' : '' ?>>3. Tetapkan Diterima (Lolos Seleksi)</option>
                            <option value="ditolak" <?= $reg['status'] === 'ditolak' ? 'selected' : '' ?>>4. Tolak Pendaftaran</option>
                            <option value="menunggu_verifikasi" <?= $reg['status'] === 'menunggu_verifikasi' ? 'selected' : '' ?>>5. Antrean Menunggu Verifikasi</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Catatan untuk Orang Tua:</label>
                        <textarea name="notes" rows="4" class="form-control form-control-sm" placeholder="Contoh: Foto Kartu Keluarga buram, mohon upload ulang scan asli..."><?= htmlspecialchars($reg['status_notes']) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-pill shadow-sm">
                        Simpan Keputusan Verifikasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
