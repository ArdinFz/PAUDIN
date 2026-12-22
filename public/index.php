<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/app.php';
$schools = db()->query("SELECT * FROM schools WHERE status='active' ORDER BY name")->fetchAll();
layout_header('Beranda');
?>
<div class="home-page">
    <section class="home-hero">
        <div class="home-hero-copy">
            <span class="home-eyebrow"><span class="home-eyebrow-dot"></span> PLATFORM PENDAFTARAN TK ONLINE</span>
            <h1>Selamat Datang di <span>PAUDIN Ceria!</span></h1>
            <p class="home-tagline">Awal bahagia untuk masa depan buah hati.</p>
            <p class="home-description">Temukan sekolah yang tepat, daftarkan si kecil dari rumah, dan pantau proses pendaftaran dengan mudah dalam satu platform.</p>
            <div class="home-actions">
                <a class="home-btn home-btn-primary" href="<?=e(url('register-parent.php'))?>">✏️ Daftarkan Si Kecil</a>
                <a class="home-btn home-btn-light" href="<?=e(url('login.php'))?>">↗ Masuk &amp; Cek Status</a>
            </div>
            <div class="home-trust"><span>✓</span> Praktis untuk orang tua <span>✓</span> Informasi lebih teratur</div>
        </div>
        <div class="home-illustration" aria-label="Ilustrasi anak-anak ceria di sekolah">
            <div class="home-sun">☀</div><div class="home-cloud home-cloud-one"></div><div class="home-cloud home-cloud-two"></div>
            <div class="home-school"><div class="home-roof"></div><div class="home-school-building"><div class="home-school-sign">🏫<b>SEKOLAH CERIA</b></div><div class="home-windows"><i></i><i></i><i></i></div><div class="home-door"></div></div></div>
            <div class="home-kids"><div class="home-kid home-kid-one"><div class="home-hair">〰</div><div class="home-face">😊</div><div class="home-body">👕</div></div><div class="home-kid home-kid-two"><div class="home-hair">🎀</div><div class="home-face">😄</div><div class="home-body">👗</div></div><div class="home-kid home-kid-three"><div class="home-hair">✦</div><div class="home-face">😁</div><div class="home-body">🎒</div></div></div>
            <div class="home-grass"></div><span class="home-star star-one">✦</span><span class="home-star star-two">✦</span><span class="home-flower flower-one">✿</span><span class="home-flower flower-two">✿</span>
            <div class="home-bubble">Belajar • Bermain • Bertumbuh</div>
        </div>
        <div class="home-wave"></div>
    </section>

    <section class="home-school-section" id="sekolah">
        <div class="home-section-heading"><span class="home-kicker">PILIH SEKOLAH IMPIAN</span><h2>Temukan Sekolah yang Tepat</h2><p>Mulai perjalanan pendidikan si kecil bersama sekolah yang tersedia di PAUDIN.</p></div>
        <div class="home-school-grid">
            <?php foreach ($schools as $s): ?>
                <article class="home-school-card"><div class="home-card-icon">🏫</div><div class="home-card-content"><h3><?=e($s['name'])?></h3><p><?=e($s['description'] ?: 'Informasi pendaftaran calon peserta didik.')?></p><div class="home-card-address">📍 <?=e($s['address'])?></div><a href="<?=e(url('school.php?slug='.$s['slug']))?>">Lihat sekolah &amp; daftar <span>→</span></a></div></article>
            <?php endforeach; ?>
            <?php if (!$schools): ?><div class="home-empty">Belum ada sekolah yang terdaftar. Silakan kunjungi kembali nanti.</div><?php endif; ?>
        </div>
    </section>

    <section class="home-steps-section" id="alur">
        <div class="home-section-heading"><span class="home-kicker">MUDAH DAN PRAKTIS</span><h2>Bagaimana Cara Mendaftar?</h2><p>Ikuti langkah sederhana berikut untuk mendaftarkan buah hati Anda.</p></div>
        <div class="home-steps-grid">
            <article class="home-step-card"><span class="home-step-number">1</span><div class="home-step-icon">👨‍👩‍👧</div><h3>Buat Akun Orang Tua</h3><p>Daftarkan akun untuk mulai menggunakan layanan PAUDIN.</p></article>
            <article class="home-step-card"><span class="home-step-number">2</span><div class="home-step-icon">📝</div><h3>Isi Formulir Pendaftaran</h3><p>Lengkapi data calon peserta didik dengan benar.</p></article>
            <article class="home-step-card"><span class="home-step-number">3</span><div class="home-step-icon">📁</div><h3>Unggah Dokumen</h3><p>Kirim dokumen persyaratan sesuai ketentuan sekolah.</p></article>
            <article class="home-step-card"><span class="home-step-number">4</span><div class="home-step-icon">🏅</div><h3>Pantau Status</h3><p>Pantau hasil pemeriksaan pendaftaran melalui akun Anda.</p></article>
        </div>
    </section>

    <section class="home-bottom-cta"><div class="home-cta-emoji">🧸</div><div><span class="home-kicker">LANGKAH PERTAMA DIMULAI DI SINI</span><h2>Siap Memulai Petualangan Belajar?</h2><p>Buat akun orang tua dan daftarkan si kecil dengan mudah melalui PAUDIN.</p></div><a class="home-btn home-btn-primary" href="<?=e(url('register-parent.php'))?>">Mulai Pendaftaran →</a></section>
</div>
<?php layout_footer(); ?>
