# PANDUAN LENGKAP INSTALASI & PENGGUNAAN WEBSITE PAUDIN
**Sistem Informasi Pendaftaran Online Anak Taman Kanak-Kanak (PAUD/TK)**

---

## 1. SPESIFIKASI TEKNOLOGI
- **Bahasa Pemrograman**: PHP Native (PHP 7.4 / 8.0 / 8.1 / 8.2 / 8.3+)
- **Database**: MySQL / MariaDB (PDO Prepared Statements)
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5.3, Bootstrap Icons, Chart.js
- **Web Server Lokal**: XAMPP / Laragon / LAMP

---

## 2. CARA INSTALASI PADA XAMPP

1. **Ekstrak Folder Proyek:**
   Pindahkan / ekstrak seluruh folder `paudin` ke direktori:
   ```
   C:\xampp\htdocs\paudin
   ```

2. **Jalankan Apache & MySQL:**
   - Buka **XAMPP Control Panel**.
   - Klik tombol **Start** pada modul **Apache** dan **MySQL** hingga berwarna hijau.

3. **Buat Database Melalui phpMyAdmin:**
   - Buka peramban (browser) dan akses: `http://localhost/phpmyadmin`
   - Buat database baru bernama: `paudin` (Collation: `utf8mb4_unicode_ci`).
   - Pilih database `paudin` tersebut, lalu klik tab **Import** pada bagian atas.
   - Klik **Choose File / Telusuri**, pilih file `database.sql` yang ada di dalam folder `C:\xampp\htdocs\paudin\database.sql`.
   - Gulir ke bawah dan klik tombol **Import / Kirim**.

4. **Koneksi Database:**
   File `config/database.php` telah diatur secara otomatis ke setelan default XAMPP:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'paudin');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
   *(Ubah password jika MySQL XAMPP Anda menggunakan kata sandi khusus).*

5. **Akses Website di Browser:**
   Buka URL:
   ```
   http://localhost/paudin
   ```

---

## 3. AKUN PENGUJIAN (DEMO CREDENTIALS)

Semua kata sandi di-hash secara aman menggunakan `password_hash()` (Bcrypt).

| Peran (Role) | Nama Pengguna | Alamat Email | Kata Sandi | Status Berkas |
|---|---|---|---|---|
| **Admin Sekolah** | Administrator PAUDIN | `admin@paudin.sch.id` | `admin123` | Akses Penuh Dashboard |
| **Wali Murid 1** | Budi Santoso, S.Kom. | `budi@gmail.com` | `password123` | Menunggu Verifikasi |
| **Wali Murid 2** | Siti Rahmawati, S.Pd. | `siti@gmail.com` | `password123` | Perlu Perbaikan Berkas |
| **Wali Murid 3** | Dewi Lestari | `dewi@gmail.com` | `password123` | Diterima Masuk (Lolos) |

---

## 4. SOLUSI MASALAH UMUM (TROUBLESHOOTING)

### Error 1: "Table 'paudin.users' doesn't exist"
- **Penyebab**: Database `paudin` belum dibuat atau file `database.sql` belum di-import melalui phpMyAdmin.
- **Solusi**:
  1. Buka `http://localhost/phpmyadmin`.
  2. Buat database baru bernama `paudin`.
  3. Import file `database.sql`.
  4. Script `config/database.php` telah dirancang untuk menampilkan instruksi bantuan visual otomatis di layar apabila database belum terpasang.

### Error 2: "Halaman Login Menampilkan Layar Putih Kosong"
- **Penyebab**: Terjadi fatal error yang tidak memunculkan output, path include salah, atau session ganda.
- **Solusi**:
  1. File `config/app.php` telah mengaktifkan `ini_set('display_errors', 1)` sehingga setiap error dapat terdeteksi langsung di layar saat pengembangan.
  2. Semua query login menggunakan PDO prepared statement di dalam blok `try-catch`.

---

## 5. CARA MEMBUKA PROYEK DI VISUAL STUDIO CODE (VS CODE)
1. Buka aplikasi **Visual Studio Code**.
2. Klik menu **File** $\rightarrow$ **Open Folder...**
3. Pilih folder `C:\xampp\htdocs\paudin`.
4. Anda dapat langsung mengedit file PHP, CSS, maupun template dengan rapi dan terstruktur!
