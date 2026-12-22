<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $error = 'Semua kolom formulir pendaftaran akun wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format alamat email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Kata sandi minimal 6 karakter demi keamanan akun.';
    } elseif ($password !== $confirm_password) {
        $error = 'Konfirmasi kata sandi tidak cocok.';
    } else {
        // Cek email duplikat
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $error = 'Email ini sudah terdaftar. Silakan masuk (login) atau gunakan email lain.';
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (:name, :email, :phone, :password, 'parent')");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone,
                ':password' => $hashed,
            ]);

            $userId = $pdo->lastInsertId();
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'parent';

            set_flash('success', 'Akun berhasil dibuat! Silakan lanjutkan pengisian formulir pendaftaran anak.');
            header('Location: ' . BASE_URL . '/parent/registration_form.php');
            exit;
        }
    }
}

$pageTitle = 'Daftar Akun Baru';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5 auth-page">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card auth-card p-4 p-sm-5 shadow-sm border-0 rounded-4 bg-white">
                <div class="text-center mb-4">
                    <span class="p-3 bg-primary text-white rounded-circle d-inline-block fs-3 mb-2">
                        <i class="bi bi-person-plus-fill"></i>
                    </span>
                    <h3 class="fw-bold">Pendaftaran Akun Baru</h3>
                    <p class="text-muted small">Registrasi akun Orang Tua / Wali untuk mendaftarkan calon siswa</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap Orang Tua / Wali</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Rian Anggoro, S.T." required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Aktif</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nomor WhatsApp / HP</label>
                        <input type="tel" name="phone" class="form-control" placeholder="081234567890" required value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Kata Sandi</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 digit" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Ulangi Sandi</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Konfirmasi" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold rounded-pill shadow-sm">
                        Buat Akun & Lanjut Daftar
                    </button>
                </form>

                <div class="text-center mt-4 small text-muted">
                    Sudah memiliki akun? <a href="login.php" class="text-primary fw-bold text-decoration-none">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
