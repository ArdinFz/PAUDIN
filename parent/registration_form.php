<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
check_parent();

$user = current_user();

// Cek apakah sudah pernah isi draf / pendaftaran
$stmt = $pdo->prepare("SELECT r.*, s.full_name, s.nickname, s.nik as s_nik, s.no_akta, s.gender, s.birth_place, s.birth_date, s.child_number, s.total_siblings,
    p.father_name, p.father_nik, p.father_job, p.mother_name, p.mother_nik, p.mother_job, p.address, p.rt_rw, p.kelurahan, p.kecamatan, p.city
    FROM registrations r
    JOIN students s ON r.student_id = s.id
    JOIN parents p ON r.parent_id = p.id
    WHERE r.user_id = :uid LIMIT 1");
$stmt->execute([':uid' => $user['id']]);
$existing = $stmt->fetch();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tangkap data
    $father_name = trim($_POST['father_name'] ?? '');
    $father_nik = trim($_POST['father_nik'] ?? '');
    $father_job = trim($_POST['father_job'] ?? '');
    $mother_name = trim($_POST['mother_name'] ?? '');
    $mother_nik = trim($_POST['mother_nik'] ?? '');
    $mother_job = trim($_POST['mother_job'] ?? '');
    $phone = trim($_POST['phone'] ?? $user['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $rt_rw = trim($_POST['rt_rw'] ?? '');
    $kelurahan = trim($_POST['kelurahan'] ?? '');
    $kecamatan = trim($_POST['kecamatan'] ?? '');
    $city = trim($_POST['city'] ?? 'Jakarta Selatan');

    $full_name = trim($_POST['full_name'] ?? '');
    $nickname = trim($_POST['nickname'] ?? '');
    $gender = $_POST['gender'] ?? 'L';
    $birth_place = trim($_POST['birth_place'] ?? '');
    $birth_date = trim($_POST['birth_date'] ?? '');
    $student_nik = trim($_POST['student_nik'] ?? '');
    $no_akta = trim($_POST['no_akta'] ?? '');
    $child_number = intval($_POST['child_number'] ?? 1);
    $total_siblings = intval($_POST['total_siblings'] ?? 1);

    $class_group = $_POST['class_group'] ?? 'TK_A';
    $study_time = $_POST['study_time'] ?? 'pagi';
    $is_submit = isset($_POST['btn_submit']);

    if (empty($full_name) || empty($birth_date) || (empty($father_name) && empty($mother_name))) {
        $error = 'Nama calon siswa, tanggal lahir, dan minimal salah satu nama orang tua wajib diisi.';
    } else {
        try {
            $pdo->beginTransaction();

            if ($existing) {
                // Update
                $stmtP = $pdo->prepare("UPDATE parents SET father_name=?, father_nik=?, father_job=?, mother_name=?, mother_nik=?, mother_job=?, phone=?, address=?, rt_rw=?, kelurahan=?, kecamatan=?, city=? WHERE id=?");
                $stmtP->execute([$father_name, $father_nik, $father_job, $mother_name, $mother_nik, $mother_job, $phone, $address, $rt_rw, $kelurahan, $kecamatan, $city, $existing['parent_id']]);

                $stmtS = $pdo->prepare("UPDATE students SET full_name=?, nickname=?, gender=?, birth_place=?, birth_date=?, nik=?, no_akta=?, child_number=?, total_siblings=? WHERE id=?");
                $stmtS->execute([$full_name, $nickname, $gender, $birth_place, $birth_date, $student_nik, $no_akta, $child_number, $total_siblings, $existing['student_id']]);

                $newStatus = $is_submit ? 'menunggu_verifikasi' : 'draft';
                $notes = $is_submit ? 'Berkas pendaftaran telah dikirim oleh orang tua.' : 'Menyimpan draf pendaftaran.';

                $stmtR = $pdo->prepare("UPDATE registrations SET class_group=?, study_time=?, status=?, status_notes=? WHERE id=?");
                $stmtR->execute([$class_group, $study_time, $newStatus, $notes, $existing['id']]);
                $regId = $existing['id'];
            } else {
                // Insert New
                $stmtP = $pdo->prepare("INSERT INTO parents (user_id, father_name, father_nik, father_job, mother_name, mother_nik, mother_job, phone, email, address, rt_rw, kelurahan, kecamatan, city, province) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,'DKI Jakarta')");
                $stmtP->execute([$user['id'], $father_name, $father_nik, $father_job, $mother_name, $mother_nik, $mother_job, $phone, $user['email'], $address, $rt_rw, $kelurahan, $kecamatan, $city]);
                $parentId = $pdo->lastInsertId();

                $stmtS = $pdo->prepare("INSERT INTO students (full_name, nickname, gender, birth_place, birth_date, nik, no_akta, child_number, total_siblings) VALUES (?,?,?,?,?,?,?,?,?)");
                $stmtS->execute([$full_name, $nickname, $gender, $birth_place, $birth_date, $student_nik, $no_akta, $child_number, $total_siblings]);
                $studentId = $pdo->lastInsertId();

                $regNumber = generate_registration_number($pdo);
                $newStatus = $is_submit ? 'menunggu_verifikasi' : 'draft';
                $notes = $is_submit ? 'Pendaftaran pertama kali diajukan.' : 'Draf pendaftaran awal.';

                $stmtR = $pdo->prepare("INSERT INTO registrations (registration_number, user_id, parent_id, student_id, school_year, class_group, study_time, status, status_notes) VALUES (?,?,?,?,'2026/2027',?,?,?,?)");
                $stmtR->execute([$regNumber, $user['id'], $parentId, $studentId, $class_group, $study_time, $newStatus, $notes]);
                $regId = $pdo->lastInsertId();
            }

            // Upload berkas jika ada
            $uploadFields = [
                'file_akta' => 'akta_kelahiran',
                'file_kk' => 'kartu_keluarga',
                'file_foto' => 'foto_anak'
            ];

            foreach ($uploadFields as $inputName => $docType) {
                if (!empty($_FILES[$inputName]['name']) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
                    $file = $_FILES[$inputName];
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];

                    if (in_array($ext, $allowed) && $file['size'] <= MAX_FILE_SIZE) {
                        $newFilename = $docType . '_' . $regId . '_' . time() . '.' . $ext;
                        $destPath = UPLOAD_DIR . $newFilename;
                        if (!is_dir(UPLOAD_DIR)) {
                            mkdir(UPLOAD_DIR, 0777, true);
                        }
                        if (move_uploaded_file($file['tmp_name'], $destPath)) {
                            // Hapus yang lama jika ada
                            $stmtDel = $pdo->prepare("DELETE FROM registration_documents WHERE registration_id = ? AND document_type = ?");
                            $stmtDel->execute([$regId, $docType]);

                            $stmtDoc = $pdo->prepare("INSERT INTO registration_documents (registration_id, document_type, file_name, file_path, file_size, file_mime, status) VALUES (?,?,?,?,?,?,'valid')");
                            $stmtDoc->execute([$regId, $docType, $file['name'], 'uploads/documents/' . $newFilename, $file['size'], $file['type']]);
                        }
                    }
                }
            }

            // Catat history
            $stmtH = $pdo->prepare("INSERT INTO registration_status_histories (registration_id, status, changed_by, notes) VALUES (?,?,?,?)");
            $stmtH->execute([$regId, $newStatus, $user['name'], $notes]);

            $pdo->commit();

            set_flash('success', $is_submit ? 'Pendaftaran berhasil dikirimkan ke panitia PPDB PAUDIN!' : 'Draf pendaftaran berhasil disimpan.');
            header('Location: ' . BASE_URL . '/parent/dashboard.php');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Gagal menyimpan pendaftaran: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Formulir Pendaftaran Siswa Baru';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4 registration-page">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card registration-card p-4 p-sm-5 rounded-4 shadow-sm border-0 bg-white">
                <div class="d-flex justify-content-between align-items-center pb-3 border-bottom mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">Formulir Pendaftaran Peserta Didik Baru (PPDB)</h4>
                        <p class="text-muted small mb-0">Taman Kanak-Kanak PAUDIN Tahun Ajaran 2026/2027</p>
                    </div>
                    <a href="dashboard.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data">
                    <!-- Step 1: Data Orang Tua -->
                    <h5 class="fw-bold text-primary fs-6 mb-3"><i class="bi bi-people-fill me-1"></i> 1. Data Orang Tua / Wali Murid</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nama Lengkap Ayah *</label>
                            <input type="text" name="father_name" class="form-control" placeholder="Contoh: Budi Santoso" value="<?= htmlspecialchars($_POST['father_name'] ?? $existing['father_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">NIK Ayah</label>
                            <input type="text" name="father_nik" maxlength="16" class="form-control" placeholder="16 digit NIK" value="<?= htmlspecialchars($_POST['father_nik'] ?? $existing['father_nik'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Pekerjaan Ayah</label>
                            <input type="text" name="father_job" class="form-control" placeholder="Pekerjaan" value="<?= htmlspecialchars($_POST['father_job'] ?? $existing['father_job'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nama Lengkap Ibu *</label>
                            <input type="text" name="mother_name" class="form-control" placeholder="Contoh: Siti Rahmawati" value="<?= htmlspecialchars($_POST['mother_name'] ?? $existing['mother_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">NIK Ibu</label>
                            <input type="text" name="mother_nik" maxlength="16" class="form-control" placeholder="16 digit NIK" value="<?= htmlspecialchars($_POST['mother_nik'] ?? $existing['mother_nik'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Pekerjaan Ibu</label>
                            <input type="text" name="mother_job" class="form-control" placeholder="Pekerjaan" value="<?= htmlspecialchars($_POST['mother_job'] ?? $existing['mother_job'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nomor WhatsApp / HP Aktif *</label>
                            <input type="tel" name="phone" class="form-control" placeholder="081234567890" value="<?= htmlspecialchars($_POST['phone'] ?? $existing['phone'] ?? $user['phone'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Alamat Rumah Lengkap *</label>
                            <input type="text" name="address" class="form-control" placeholder="Nama Jalan, Nomor Rumah, RT/RW" value="<?= htmlspecialchars($_POST['address'] ?? $existing['address'] ?? '') ?>" required>
                        </div>
                    </div>

                    <!-- Step 2: Data Calon Siswa -->
                    <h5 class="fw-bold text-primary fs-6 mb-3 pt-3 border-top"><i class="bi bi-person-badge-fill me-1"></i> 2. Biodata Calon Siswa TK</h5>
                    <div id="ageResultDiv" class="mb-3"></div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Nama Lengkap Calon Siswa (sesuai Akta) *</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Nama Lengkap" value="<?= htmlspecialchars($_POST['full_name'] ?? $existing['full_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Nama Panggilan</label>
                            <input type="text" name="nickname" class="form-control" placeholder="Panggilan" value="<?= htmlspecialchars($_POST['nickname'] ?? $existing['nickname'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Jenis Kelamin *</label>
                            <select name="gender" class="form-select">
                                <option value="L" <?= (($_POST['gender'] ?? $existing['gender'] ?? '') === 'L') ? 'selected' : '' ?>>Laki-Laki</option>
                                <option value="P" <?= (($_POST['gender'] ?? $existing['gender'] ?? '') === 'P') ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Tempat Lahir *</label>
                            <input type="text" name="birth_place" class="form-control" placeholder="Kota Kelahiran" value="<?= htmlspecialchars($_POST['birth_place'] ?? $existing['birth_place'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tanggal Lahir *</label>
                            <input type="date" id="birthDateInput" name="birth_date" class="form-control" value="<?= htmlspecialchars($_POST['birth_date'] ?? $existing['birth_date'] ?? '') ?>" onchange="updateChildAge()" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">NIK Calon Siswa (dari KK)</label>
                            <input type="text" name="student_nik" maxlength="16" class="form-control" placeholder="16 digit NIK" value="<?= htmlspecialchars($_POST['student_nik'] ?? $existing['s_nik'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nomor Akta Kelahiran</label>
                            <input type="text" name="no_akta" class="form-control" placeholder="Nomor Akta" value="<?= htmlspecialchars($_POST['no_akta'] ?? $existing['no_akta'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Step 3: Administrasi & Kelompok -->
                    <h5 class="fw-bold text-primary fs-6 mb-3 pt-3 border-top"><i class="bi bi-mortarboard-fill me-1"></i> 3. Pilihan Program & Kelompok Kelas</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Pilihan Kelompok Kelas *</label>
                            <select id="groupSelect" name="class_group" class="form-select font-monospace fw-bold">
                                <option value="KB" <?= (($_POST['class_group'] ?? $existing['class_group'] ?? '') === 'KB') ? 'selected' : '' ?>>Kelompok Bermain (KB) — Usia 3 - 4 Tahun</option>
                                <option value="TK_A" <?= (($_POST['class_group'] ?? $existing['class_group'] ?? '') === 'TK_A') ? 'selected' : '' ?>>Taman Kanak-Kanak A (TK A) — Usia 4 - 5 Tahun</option>
                                <option value="TK_B" <?= (($_POST['class_group'] ?? $existing['class_group'] ?? '') === 'TK_B') ? 'selected' : '' ?>>Taman Kanak-Kanak B (TK B) — Usia 5 - 6 Tahun</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Waktu Belajar</label>
                            <select name="study_time" class="form-select">
                                <option value="pagi" <?= (($_POST['study_time'] ?? $existing['study_time'] ?? '') === 'pagi') ? 'selected' : '' ?>>Pagi (Reguler: 07.30 - 11.00 WIB)</option>
                                <option value="fullday" <?= (($_POST['study_time'] ?? $existing['study_time'] ?? '') === 'fullday') ? 'selected' : '' ?>>Full Day (07.30 - 16.00 WIB)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Step 4: Upload Dokumen -->
                    <h5 class="fw-bold text-primary fs-6 mb-3 pt-3 border-top"><i class="bi bi-cloud-arrow-up-fill me-1"></i> 4. Unggah Dokumen Persyaratan (PDF/JPG/PNG max 5MB)</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Akta Kelahiran</label>
                            <input type="file" name="file_akta" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kartu Keluarga (KK)</label>
                            <input type="file" name="file_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Pas Foto 3x4 Anak</label>
                            <input type="file" name="file_foto" class="form-control" accept=".jpg,.jpeg,.png">
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <button type="submit" name="btn_draft" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="bi bi-save me-1"></i> Simpan Draf Saja
                        </button>
                        <button type="submit" name="btn_submit" class="btn btn-primary rounded-pill px-5 py-2.5 fw-bold shadow">
                            <i class="bi bi-send-fill me-1"></i> Kirim Pendaftaran Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
window.addEventListener('DOMContentLoaded', updateChildAge);
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
