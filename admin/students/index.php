<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
check_admin();

$stmt = $pdo->query("SELECT s.*, r.registration_number, r.status, r.class_group, p.father_name, p.phone
    FROM students s
    JOIN registrations r ON r.student_id = s.id
    JOIN parents p ON r.parent_id = p.id
    ORDER BY s.id DESC");
$students = $stmt->fetchAll();

$pageTitle = 'Master Data Calon Siswa';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4 admin-page">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Master Data Calon Peserta Didik</h3>
            <p class="text-muted small mb-0">Total <?= count($students) ?> calon siswa terdaftar.</p>
        </div>
    </div>

    <div class="card rounded-4 shadow-sm border-0 bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No. Reg</th>
                        <th>Nama Lengkap</th>
                        <th>Gender</th>
                        <th>TTL</th>
                        <th>Kelompok</th>
                        <th>Orang Tua</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $idx => $s): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="font-monospace fw-bold text-primary"><?= htmlspecialchars($s['registration_number']) ?></td>
                            <td><strong><?= htmlspecialchars($s['full_name']) ?></strong> (<?= htmlspecialchars($s['nickname'] ?? '-') ?>)</td>
                            <td><?= $s['gender'] === 'L' ? 'L' : 'P' ?></td>
                            <td><?= htmlspecialchars($s['birth_place']) ?>, <?= htmlspecialchars($s['birth_date']) ?></td>
                            <td><?= format_class_group($s['class_group']) ?></td>
                            <td><?= htmlspecialchars($s['father_name']) ?> (<?= htmlspecialchars($s['phone']) ?>)</td>
                            <td><?= get_status_badge($s['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
