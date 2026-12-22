<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
check_admin();

$search = trim($_GET['search'] ?? '');
$status_filter = trim($_GET['status'] ?? '');
$group_filter = trim($_GET['group'] ?? '');

$sql = "SELECT r.*, s.full_name, s.gender, s.birth_date, s.birth_place, p.father_name, p.mother_name, p.phone
    FROM registrations r
    JOIN students s ON r.student_id = s.id
    JOIN parents p ON r.parent_id = p.id
    WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (r.registration_number LIKE :search OR s.full_name LIKE :search OR p.father_name LIKE :search OR p.phone LIKE :search)";
    $params[':search'] = "%$search%";
}

if (!empty($status_filter)) {
    $sql .= " AND r.status = :status";
    $params[':status'] = $status_filter;
}

if (!empty($group_filter)) {
    $sql .= " AND r.class_group = :group";
    $params[':group'] = $group_filter;
}

$sql .= " ORDER BY r.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registrations = $stmt->fetchAll();

// Handle Delete jika ada
if (isset($_GET['delete'])) {
    $delId = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM registrations WHERE id = ?")->execute([$delId]);
    set_flash('success', 'Data pendaftaran berhasil dihapus.');
    header('Location: index.php');
    exit;
}

$pageTitle = 'Kelola Pendaftar';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4 admin-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Daftar Pendaftar PPDB</h3>
            <p class="text-muted small mb-0">Total <?= count($registrations) ?> berkas calon siswa terdaftar di database.</p>
        </div>
        <div>
            <a href="<?= BASE_URL ?>/admin/reports/export_csv.php" class="btn btn-outline-success btn-sm rounded-pill px-3">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor CSV
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card p-3 rounded-4 border-0 shadow-sm bg-white mb-4">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama siswa, no registrasi, orang tua..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="menunggu_verifikasi" <?= $status_filter === 'menunggu_verifikasi' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                    <option value="perlu_perbaikan" <?= $status_filter === 'perlu_perbaikan' ? 'selected' : '' ?>>Perlu Perbaikan</option>
                    <option value="terverifikasi" <?= $status_filter === 'terverifikasi' ? 'selected' : '' ?>>Terverifikasi</option>
                    <option value="diterima" <?= $status_filter === 'diterima' ? 'selected' : '' ?>>Diterima</option>
                    <option value="ditolak" <?= $status_filter === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="group" class="form-select form-select-sm">
                    <option value="">-- Semua Kelompok --</option>
                    <option value="KB" <?= $group_filter === 'KB' ? 'selected' : '' ?>>KB</option>
                    <option value="TK_A" <?= $group_filter === 'TK_A' ? 'selected' : '' ?>>TK A</option>
                    <option value="TK_B" <?= $group_filter === 'TK_B' ? 'selected' : '' ?>>TK B</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill w-100">Filter</button>
                <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="card rounded-4 shadow-sm border-0 bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No. Registrasi</th>
                        <th>Nama Anak</th>
                        <th>Kelompok</th>
                        <th>Orang Tua</th>
                        <th>No. WhatsApp</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($registrations) > 0): ?>
                        <?php foreach ($registrations as $idx => $r): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td class="font-monospace fw-bold text-primary"><?= htmlspecialchars($r['registration_number']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($r['full_name']) ?></strong> (<?= $r['gender'] ?>)
                                    <div class="text-muted small"><?= htmlspecialchars($r['birth_place']) ?>, <?= htmlspecialchars($r['birth_date']) ?></div>
                                </td>
                                <td><?= format_class_group($r['class_group']) ?></td>
                                <td><?= htmlspecialchars($r['father_name'] ?: $r['mother_name']) ?></td>
                                <td><?= htmlspecialchars($r['phone']) ?></td>
                                <td><?= get_status_badge($r['status']) ?></td>
                                <td class="text-center">
                                    <a href="detail.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary rounded-pill px-2.5 py-1" title="Periksa Berkas">
                                        <i class="bi bi-eye"></i> Verifikasi
                                    </a>
                                    <a href="index.php?delete=<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1" onclick="return confirm('Hapus pendaftar ini?')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data pendaftaran yang sesuai.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
