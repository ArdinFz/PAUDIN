<?php
$pageTitle = 'Beranda - Pendaftaran Online TK';
require_once __DIR__ . '/includes/header.php';

// Data sekolah tetap diambil dari database seperti versi sebelumnya.
$settings = [];
$stmt = $pdo->query("SELECT setting_key, setting_value FROM school_settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$schoolName = $settings['school_name'] ?? 'TK PAUDIN Ceria Nusantara';
$activeYear = $settings['active_school_year'] ?? '2026/2027';
$announcement = $settings['announcement'] ?? '';
$quotaKb = $settings['quota_kb'] ?? 25;
$quotaTka = $settings['quota_tka'] ?? 40;
$quotaTkb = $settings['quota_tkb'] ?? 40;
$registrationFee = $settings['registration_fee'] ?? 250000;
?>

<main class="paudin-home">

    <?php if (!empty($announcement)): ?>
        <div class="paudin-announcement">
            <div class="container">
                <i class="bi bi-stars" aria-hidden="true"></i>
                <?= htmlspecialchars($announcement) ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- HERO BERANDA -->
    <section class="paudin-hero">
        <div class="paudin-hero-shape paudin-shape-one"></div>
        <div class="paudin-hero-shape paudin-shape-two"></div>

        <div class="container position-relative">
            <div class="row align-items-center g-4 g-lg-5">

                <div class="col-lg-7">
                    <div class="paudin-hero-copy">

                        <span class="paudin-eyebrow">
                            <i class="bi bi-stars"></i>
                            PENERIMAAN PESERTA DIDIK BARU
                            <?= htmlspecialchars($activeYear) ?>
                        </span>

                        <h1>
                            Selamat Datang di
                            <span>PAUDIN Ceria!</span>
                        </h1>

                        <p class="paudin-hero-lead">
                            Awal bahagia untuk masa depan buah hati.
                            Mari tumbuh, belajar, bermain, dan berkreasi
                            bersama <?= htmlspecialchars($schoolName) ?>.
                        </p>

                        <div class="d-flex flex-wrap gap-3 paudin-hero-actions">
                            <a href="<?= BASE_URL ?>/register.php"
                                class="btn paudin-btn-yellow">
                                <i class="bi bi-pencil-square me-2"></i>
                                Daftarkan Si Kecil
                            </a>

                            <a href="<?= BASE_URL ?>/login.php"
                                class="btn paudin-btn-white">
                                <i class="bi bi-person-check me-2"></i>
                                Masuk & Cek Status
                            </a>
                        </div>

                        <div class="paudin-hero-note">
                            <i class="bi bi-shield-check"></i>
                            Pendaftaran mudah, praktis, dan dapat dipantau secara online.
                        </div>

                    </div>
                </div>

                <!-- ILUSTRASI SEKOLAH -->
                <div class="col-lg-5">
                    <div class="paudin-illustration"
                        aria-label="Ilustrasi anak-anak sedang belajar dan bermain">

                        <div class="paudin-sun">
                            <i class="bi bi-sun-fill"></i>
                        </div>

                        <div class="paudin-cloud cloud-one"></div>
                        <div class="paudin-cloud cloud-two"></div>
                        <div class="paudin-rainbow"></div>

                        <div class="paudin-school">
                            <div class="school-roof"></div>

                            <div class="school-building">
                                <div class="school-sign">SEKOLAH CERIA</div>

                                <div class="school-windows">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>

                                <div class="school-door"></div>
                            </div>

                            <div class="school-flag">
                                <span></span>
                            </div>
                        </div>

                        <div class="paudin-kids">

                            <div class="paudin-kid kid-one">
                                <div class="kid-hair"></div>
                                <div class="kid-face">😊</div>
                                <div class="kid-body blue-shirt"></div>
                            </div>

                            <div class="paudin-kid kid-two">
                                <div class="kid-hair"></div>
                                <div class="kid-face">😄</div>
                                <div class="kid-body yellow-shirt"></div>
                            </div>

                            <div class="paudin-kid kid-three">
                                <div class="kid-hair"></div>
                                <div class="kid-face">😊</div>
                                <div class="kid-body pink-shirt"></div>
                            </div>

                        </div>

                        <div class="paudin-ground"></div>

                        <div class="paudin-flower flower-a">✿</div>
                        <div class="paudin-flower flower-b">✿</div>
                        <div class="paudin-flower flower-c">✿</div>

                        <div class="paudin-illustration-caption">
                            <i class="bi bi-heart-fill"></i>
                            Belajar • Bermain • Bertumbuh
                        </div>

                    </div>
                </div>

            </div>

            <!-- INFORMASI KUOTA -->
            <div class="paudin-quota-card">

                <div class="paudin-quota-heading">
                    <span class="quota-icon">
                        <i class="bi bi-calendar2-check"></i>
                    </span>

                    <div>
                        <h2>Informasi Pendaftaran</h2>
                        <p>Kuota penerimaan peserta didik baru</p>
                    </div>
                </div>

                <div class="row g-3 align-items-center">

                    <div class="col-6 col-md-3">
                        <div class="paudin-quota-item">
                            <span>Kelompok Bermain</span>
                            <strong><?= htmlspecialchars((string)$quotaKb) ?></strong>
                            <small>Kursi KB</small>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="paudin-quota-item">
                            <span>TK Kelompok A</span>
                            <strong><?= htmlspecialchars((string)$quotaTka) ?></strong>
                            <small>Kursi TK A</small>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="paudin-quota-item">
                            <span>TK Kelompok B</span>
                            <strong><?= htmlspecialchars((string)$quotaTkb) ?></strong>
                            <small>Kursi TK B</small>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="paudin-fee-item">
                            <span>Biaya Formulir</span>
                            <strong>
                                Rp <?= number_format((float)$registrationFee, 0, ',', '.') ?>
                            </strong>
                            <small>
                                Tahun ajaran <?= htmlspecialchars($activeYear) ?>
                            </small>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- ALUR PENDAFTARAN -->
    <section id="alur" class="paudin-section paudin-flow-section">
        <div class="container">

            <div class="paudin-section-heading">
                <span>MUDAH DAN PRAKTIS</span>
                <h2>Bagaimana Cara Mendaftar?</h2>
                <p>Ikuti empat langkah sederhana untuk mendaftarkan buah hati.</p>
            </div>

            <div class="row g-4">

                <div class="col-sm-6 col-lg-3">
                    <article class="paudin-step-card">
                        <div class="paudin-step-icon step-blue">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <span class="paudin-step-number">01</span>
                        <h3>Buat Akun Orang Tua</h3>
                        <p>
                            Daftarkan akun menggunakan nama, email aktif,
                            dan nomor WhatsApp.
                        </p>
                    </article>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <article class="paudin-step-card">
                        <div class="paudin-step-icon step-yellow">
                            <i class="bi bi-clipboard2-check-fill"></i>
                        </div>
                        <span class="paudin-step-number">02</span>
                        <h3>Isi Formulir Pendaftaran</h3>
                        <p>
                            Lengkapi biodata anak, data orang tua,
                            dan pilihan kelompok belajar.
                        </p>
                    </article>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <article class="paudin-step-card">
                        <div class="paudin-step-icon step-green">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                        </div>
                        <span class="paudin-step-number">03</span>
                        <h3>Unggah Dokumen</h3>
                        <p>
                            Unggah dokumen persyaratan dengan foto
                            atau hasil scan yang jelas.
                        </p>
                    </article>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <article class="paudin-step-card">
                        <div class="paudin-step-icon step-pink">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>
                        <span class="paudin-step-number">04</span>
                        <h3>Verifikasi & Pengumuman</h3>
                        <p>
                            Pantau status pendaftaran setelah berkas
                            diperiksa oleh pihak sekolah. 
                        </p>
                    </article>
                </div>

            </div>
        </div>
    </section>

    <!-- PERSYARATAN DOKUMEN -->
    <section id="syarat" class="paudin-section paudin-doc-section">
        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-5">
                    <span class="paudin-section-kicker">
                        PERSIAPAN PENDAFTARAN
                    </span>

                    <h2 class="paudin-doc-title">
                        Dokumen yang Perlu Disiapkan
                    </h2>

                    <p class="paudin-doc-intro">
                        Ayah dan Bunda dapat menyiapkan dokumen berikut
                        sebelum mengisi formulir agar proses pendaftaran
                        berjalan lebih lancar.
                    </p>

                    <a href="<?= BASE_URL ?>/register.php"
                        class="btn paudin-btn-blue">
                        Mulai Pendaftaran
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>

                <div class="col-lg-7">
                    <div class="row g-3">

                        <div class="col-sm-6">
                            <div class="paudin-doc-card">
                                <span class="doc-icon doc-blue">
                                    <i class="bi bi-file-earmark-text-fill"></i>
                                </span>
                                <div>
                                    <h3>Akta Kelahiran</h3>
                                    <p>
                                        Foto atau scan akta kelahiran anak
                                        yang terbaca jelas.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="paudin-doc-card">
                                <span class="doc-icon doc-yellow">
                                    <i class="bi bi-people-fill"></i>
                                </span>
                                <div>
                                    <h3>Kartu Keluarga</h3>
                                    <p>
                                        Dokumen KK yang memuat data anak
                                        dan orang tua.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="paudin-doc-card">
                                <span class="doc-icon doc-pink">
                                    <i class="bi bi-person-bounding-box"></i>
                                </span>
                                <div>
                                    <h3>Pas Foto Anak 3x4</h3>
                                    <p>
                                        Pas foto anak dengan pakaian
                                        rapi dan sopan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="paudin-doc-card">
                                <span class="doc-icon doc-green">
                                    <i class="bi bi-heart-pulse-fill"></i>
                                </span>
                                <div>
                                    <h3>Buku KIA / Imunisasi</h3>
                                    <p>
                                        Catatan kesehatan atau imunisasi
                                        sebagai dokumen pendukung.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- AJAKAN DAFTAR -->
    <section id="biaya" class="paudin-bottom-cta">
        <div class="container">

            <div class="paudin-cta-inner">
                <div>
                    <span>WAKTUNYA MEMULAI PETUALANGAN BARU!</span>
                    <h2>Siap Memulai Langkah Ceria Si Kecil?</h2>
                    <p>
                        Daftarkan buah hati sekarang dan pantau
                        prosesnya secara online.
                    </p>
                </div>

                <a href="<?= BASE_URL ?>/register.php"
                    class="btn paudin-btn-yellow">
                    Daftar Sekarang
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

        </div>
    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>