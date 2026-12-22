<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

$user = isset($_SESSION['user_id']) ? current_user() : null;
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>PAUDIN
    </title>

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Utama PAUDIN -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=5">

</head>

<body class="bg-light">

    <!-- Navbar Utama -->
    <nav class="navbar navbar-expand-lg navbar-white bg-white border-bottom sticky-top py-3 no-print">

        <div class="container">

            <!-- LOGO PAUDIN -->
            <a class="navbar-brand d-flex align-items-center gap-2"
                href="<?= BASE_URL ?>/index.php">

                <img
                    src="<?= BASE_URL ?>/assets/img/pertiwi-logo.png"
                    alt="Logo TK Pertiwi 51 Tulasaan Yogyakarta"
                    style="
                    width: 68px;
                    height: 68px;
                    object-fit: contain;
                    display: block;
                ">

            </a>
            <!-- AKHIR LOGO PAUDIN -->


            <!-- Tombol Navbar Mobile -->
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>


            <!-- Menu Navigasi -->
            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto align-items-center gap-2">

                    <?php if ($user): ?>

                        <?php if ($user['role'] === 'admin'): ?>

                            <li class="nav-item">
                                <a class="nav-link fw-semibold"
                                    href="<?= BASE_URL ?>/admin/dashboard.php">
                                    Dashboard
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link fw-semibold"
                                    href="<?= BASE_URL ?>/admin/registrations/index.php">
                                    Pendaftar
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link fw-semibold"
                                    href="<?= BASE_URL ?>/admin/students/index.php">
                                    Calon Siswa
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link fw-semibold"
                                    href="<?= BASE_URL ?>/admin/reports/index.php">
                                    Laporan
                                </a>
                            </li>

                        <?php else: ?>

                            <li class="nav-item">
                                <a class="nav-link fw-semibold"
                                    href="<?= BASE_URL ?>/parent/dashboard.php">
                                    Status Pendaftaran
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link fw-semibold"
                                    href="<?= BASE_URL ?>/parent/registration_form.php">
                                    Formulir PPDB
                                </a>
                            </li>

                        <?php endif; ?>


                        <!-- Dropdown Akun Pengguna -->
                        <li class="nav-item dropdown ms-2">

                            <button
                                class="btn btn-outline-secondary dropdown-toggle rounded-pill px-3 py-1.5 text-start"
                                type="button"
                                data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1 text-primary"></i>

                                <?= htmlspecialchars($user['name']) ?>

                                (<?= $user['role'] === 'admin' ? 'Admin' : 'Wali Murid' ?>)

                            </button>

                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                                <li>
                                    <a class="dropdown-item text-danger"
                                        href="<?= BASE_URL ?>/logout.php">

                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Keluar

                                    </a>
                                </li>

                            </ul>

                        </li>


                    <?php else: ?>


                        <!-- Menu Pengunjung -->
                        <li class="nav-item">
                            <a class="nav-link"
                                href="<?= BASE_URL ?>/index.php#alur">
                                Alur Pendaftaran
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link"
                                href="<?= BASE_URL ?>/index.php#syarat">
                                Persyaratan
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link"
                                href="<?= BASE_URL ?>/index.php#biaya">
                                Program & Biaya
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="btn btn-outline-primary rounded-pill px-4 ms-2"
                                href="<?= BASE_URL ?>/login.php">
                                Masuk
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="btn btn-primary rounded-pill px-4 text-white shadow-sm"
                                href="<?= BASE_URL ?>/register.php">
                                Daftar Akun
                            </a>
                        </li>


                    <?php endif; ?>

                </ul>

            </div>

        </div>

    </nav>


    <!-- Notifikasi Flash Message -->
    <?php if ($flash): ?>

        <div class="container mt-3 no-print">

            <div
                class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : htmlspecialchars($flash['type']) ?> alert-dismissible fade show rounded-3"
                role="alert">

                <?= $flash['message'] ?>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>

            </div>

        </div>

    <?php endif; ?>