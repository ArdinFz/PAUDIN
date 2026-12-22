-- ========================================================
-- SISTEM INFORMASI PENDAFTARAN ONLINE PAUD / TK (PAUDIN)
-- Database Engine: MySQL / MariaDB (InnoDB)
-- Karakter: utf8mb4_unicode_ci
-- ========================================================

-- Skema Tabel & Data Awal (Akan dibuat di database aktif: pertiwi atau paudin)
-- --------------------------------------------------------
-- 1. Tabel users (Autentikasi & Akun)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `registration_status_histories`;
DROP TABLE IF EXISTS `registration_documents`;
DROP TABLE IF EXISTS `registrations`;
DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `parents`;
DROP TABLE IF EXISTS `school_settings`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(25) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'parent') NOT NULL DEFAULT 'parent',
  `avatar` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 2. Tabel parents (Data Profil Orang Tua / Wali)
-- --------------------------------------------------------
CREATE TABLE `parents` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `father_name` VARCHAR(100) NOT NULL,
  `father_nik` VARCHAR(20) DEFAULT NULL,
  `father_job` VARCHAR(50) DEFAULT NULL,
  `mother_name` VARCHAR(100) NOT NULL,
  `mother_nik` VARCHAR(20) DEFAULT NULL,
  `mother_job` VARCHAR(50) DEFAULT NULL,
  `phone` VARCHAR(25) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `address` TEXT NOT NULL,
  `rt_rw` VARCHAR(20) DEFAULT NULL,
  `kelurahan` VARCHAR(50) DEFAULT NULL,
  `kecamatan` VARCHAR(50) DEFAULT NULL,
  `city` VARCHAR(50) DEFAULT NULL,
  `province` VARCHAR(50) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_parents_user` (`user_id`),
  CONSTRAINT `fk_parents_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 3. Tabel students (Data Calon Siswa TK)
-- --------------------------------------------------------
CREATE TABLE `students` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `nickname` VARCHAR(50) DEFAULT NULL,
  `nik` VARCHAR(20) DEFAULT NULL,
  `no_akta` VARCHAR(50) DEFAULT NULL,
  `gender` ENUM('L', 'P') NOT NULL,
  `birth_place` VARCHAR(60) NOT NULL,
  `birth_date` DATE NOT NULL,
  `child_number` INT(3) DEFAULT 1,
  `total_siblings` INT(3) DEFAULT 1,
  `religion` VARCHAR(30) DEFAULT 'Islam',
  `blood_type` VARCHAR(5) DEFAULT NULL,
  `special_needs` VARCHAR(100) DEFAULT 'Tidak Ada',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 4. Tabel registrations (Pendaftaran Utama)
-- --------------------------------------------------------
CREATE TABLE `registrations` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `registration_number` VARCHAR(40) NOT NULL UNIQUE,
  `user_id` INT(11) NOT NULL,
  `parent_id` INT(11) NOT NULL,
  `student_id` INT(11) NOT NULL,
  `school_year` VARCHAR(20) NOT NULL DEFAULT '2026/2027',
  `class_group` ENUM('KB', 'TK_A', 'TK_B') NOT NULL,
  `study_time` ENUM('pagi', 'fullday') NOT NULL DEFAULT 'pagi',
  `previous_school` VARCHAR(100) DEFAULT NULL,
  `transportation` VARCHAR(50) DEFAULT NULL,
  `distance_km` DECIMAL(5,2) DEFAULT NULL,
  `status` ENUM('draft', 'menunggu_verifikasi', 'perlu_perbaikan', 'terverifikasi', 'diterima', 'ditolak') NOT NULL DEFAULT 'draft',
  `status_notes` TEXT DEFAULT NULL,
  `verified_at` DATETIME DEFAULT NULL,
  `verified_by` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_reg_user` (`user_id`),
  KEY `fk_reg_parent` (`parent_id`),
  KEY `fk_reg_student` (`student_id`),
  CONSTRAINT `fk_reg_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reg_parent` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reg_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 5. Tabel registration_documents (Dokumen Persyaratan)
-- --------------------------------------------------------
CREATE TABLE `registration_documents` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `registration_id` INT(11) NOT NULL,
  `document_type` ENUM('akta_kelahiran', 'kartu_keluarga', 'foto_anak', 'buku_kia', 'lainnya') NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `file_size` INT(11) NOT NULL,
  `file_mime` VARCHAR(50) NOT NULL,
  `status` ENUM('valid', 'perlu_perbaikan', 'menunggu') NOT NULL DEFAULT 'menunggu',
  `admin_note` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_doc_reg` (`registration_id`),
  CONSTRAINT `fk_doc_reg` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 6. Tabel registration_status_histories (Audit Trail)
-- --------------------------------------------------------
CREATE TABLE `registration_status_histories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `registration_id` INT(11) NOT NULL,
  `status` ENUM('draft', 'menunggu_verifikasi', 'perlu_perbaikan', 'terverifikasi', 'diterima', 'ditolak') NOT NULL,
  `changed_by` VARCHAR(100) NOT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_hist_reg` (`registration_id`),
  CONSTRAINT `fk_hist_reg` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 7. Tabel school_settings (Konfigurasi Sekolah)
-- --------------------------------------------------------
CREATE TABLE `school_settings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(50) NOT NULL UNIQUE,
  `setting_value` TEXT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- DATA SEED (Password default: 'admin123' & 'password123')
-- Hash Bcrypt menggunakan password_hash('admin123', PASSWORD_BCRYPT)
-- --------------------------------------------------------
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`) VALUES
(1, 'Administrator PAUDIN', 'admin@paudin.sch.id', '081234567890', '$2y$10$VXrzTEi4jGBLHajhKRkcw.PIZ8wg24xCmI.Kkof6R/HjUmAM4Nsn2', 'admin'),
(2, 'Budi Santoso, S.Kom.', 'budi@gmail.com', '081298765432', '$2y$10$kr6.Ghhnq9/.xRAbsizKrOUSTQqb59Hp16slGYQt.h3.MEfTsHSY.', 'parent'),
(3, 'Siti Rahmawati, S.Pd.', 'siti@gmail.com', '081387654321', '$2y$10$kr6.Ghhnq9/.xRAbsizKrOUSTQqb59Hp16slGYQt.h3.MEfTsHSY.', 'parent'),
(4, 'Dewi Lestari', 'dewi@gmail.com', '08112345678', '$2y$10$kr6.Ghhnq9/.xRAbsizKrOUSTQqb59Hp16slGYQt.h3.MEfTsHSY.', 'parent'),
(5, 'Agus Pratama, M.M.', 'agus@gmail.com', '085712345678', '$2y$10$kr6.Ghhnq9/.xRAbsizKrOUSTQqb59Hp16slGYQt.h3.MEfTsHSY.', 'parent');

INSERT INTO `parents` (`id`, `user_id`, `father_name`, `father_nik`, `father_job`, `mother_name`, `mother_nik`, `mother_job`, `phone`, `email`, `address`, `rt_rw`, `kelurahan`, `kecamatan`, `city`, `province`) VALUES
(1, 2, 'Budi Santoso, S.Kom.', '3174091508890001', 'Software Engineer', 'Anisa Wardani, S.E.', '3174095204910002', 'Pegawai Swasta', '081298765432', 'budi@gmail.com', 'Jl. Margasatwa Barat No. 45', '004/006', 'Pondok Labu', 'Cilandak', 'Jakarta Selatan', 'DKI Jakarta'),
(2, 3, 'Rahmat Hidayat, S.T.', '3174081005880004', 'Karyawan BUMN', 'Siti Rahmawati, S.Pd.', '3174085409900005', 'Guru', '081387654321', 'siti@gmail.com', 'Komplek Permata Hijau Blok C No. 8', '002/005', 'Lebak Bulus', 'Cilandak', 'Jakarta Selatan', 'DKI Jakarta'),
(3, 4, 'Hendra Gunawan', '3174011201850007', 'Wiraswasta', 'Dewi Lestari', '3174015802870008', 'Ibu Rumah Tangga', '08112345678', 'dewi@gmail.com', 'Jl. Fatmawati Raya No. 101', '001/003', 'Cipete Selatan', 'Cilandak', 'Jakarta Selatan', 'DKI Jakarta'),
(4, 5, 'Agus Pratama, M.M.', '3174021804860010', 'Manajer Keuangan', 'Rina Sasmita', '3174025107880011', 'Apoteker', '085712345678', 'agus@gmail.com', 'Jl. Terogong Raya No. 15', '005/002', 'Cilandak Barat', 'Cilandak', 'Jakarta Selatan', 'DKI Jakarta');

INSERT INTO `students` (`id`, `full_name`, `nickname`, `nik`, `no_akta`, `gender`, `birth_place`, `birth_date`, `child_number`, `total_siblings`, `religion`, `blood_type`, `special_needs`) VALUES
(1, 'Muhammad Rayhan Pratama', 'Rayhan', '3174092106210003', '3174-LU-21062021-0021', 'L', 'Jakarta', '2021-06-21', 1, 2, 'Islam', 'O', 'Tidak Ada'),
(2, 'Aisyah Putri Rahmawati', 'Aisyah', '3174086503220006', '3174-LU-15032022-0045', 'P', 'Bandung', '2022-03-15', 2, 2, 'Islam', 'A', 'Tidak Ada'),
(3, 'Kenzo Alvaro Gunawan', 'Kenzo', '3174012808200009', '3174-LU-28082020-0012', 'L', 'Jakarta', '2020-08-28', 1, 1, 'Kristen', 'B', 'Tidak Ada'),
(4, 'Naura Anindya Pratama', 'Naura', '3174026311220012', '3174-LU-23112022-0089', 'P', 'Jakarta', '2022-11-23', 1, 1, 'Islam', 'AB', 'Tidak Ada');

INSERT INTO `registrations` (`id`, `registration_number`, `user_id`, `parent_id`, `student_id`, `school_year`, `class_group`, `study_time`, `previous_school`, `status`, `status_notes`) VALUES
(1, 'REG-PAUDIN-2026-001', 2, 1, 1, '2026/2027', 'TK_A', 'pagi', 'PAUD Melati Indah', 'menunggu_verifikasi', 'Berkas pendaftaran telah dikirim lengkap dan menunggu proses verifikasi berkas oleh admin sekolah.'),
(2, 'REG-PAUDIN-2026-002', 3, 2, 2, '2026/2027', 'TK_A', 'fullday', 'Daycare Sahabat Bunda', 'perlu_perbaikan', 'Foto Kartu Keluarga (KK) terpotong dan buram. Silakan unggah ulang scan KK asli yang jelas dan terbaca.'),
(3, 'REG-PAUDIN-2026-003', 4, 3, 3, '2026/2027', 'TK_B', 'pagi', 'TK A Tunas Bangsa', 'diterima', 'Selamat! Calon siswa telah DITERIMA di jenjang TK B Tahun Ajaran 2026/2027. Silakan lakukan proses daftar ulang sebelum 15 Juli 2026.'),
(4, 'REG-PAUDIN-2026-004', 5, 4, 4, '2026/2027', 'KB', 'pagi', '-', 'terverifikasi', 'Berkas telah diverifikasi dan dinyatakan lengkap. Menunggu tahap pengumuman penerimaan resmi.');

INSERT INTO `registration_documents` (`id`, `registration_id`, `document_type`,`file_name`, `file_path`, `file_size`, `file_mime`, `status`, `admin_note`) VALUES
(1, 1, 'akta_kelahiran', 'akta_rayhan.pdf', 'uploads/documents/akta_rayhan.pdf', 1250000, 'application/pdf', 'valid', NULL),
(2, 1, 'kartu_keluarga', 'kk_budi.pdf', 'uploads/documents/kk_budi.pdf', 1800000, 'application/pdf', 'valid', NULL),
(3, 1, 'foto_anak', 'pas_foto_rayhan.jpg', 'uploads/documents/pas_foto_rayhan.jpg', 450000, 'image/jpeg', 'valid', NULL),
(4, 2, 'akta_kelahiran', 'akta_aisyah.pdf', 'uploads/documents/akta_aisyah.pdf', 1400000, 'application/pdf', 'valid', NULL),
(5, 2, 'kartu_keluarga', 'kk_rahmat_buram.jpg', 'uploads/documents/kk_rahmat_buram.jpg', 210000, 'image/jpeg', 'perlu_perbaikan', 'Foto KK buram dan NIK terpotong.'),
(6, 3, 'akta_kelahiran', 'akta_kenzo.pdf', 'uploads/documents/akta_kenzo.pdf', 1100000, 'application/pdf', 'valid', NULL),
(7, 3, 'kartu_keluarga', 'kk_hendra.pdf', 'uploads/documents/kk_hendra.pdf', 1900000, 'application/pdf', 'valid', NULL);

INSERT INTO `registration_status_histories` (`registration_id`, `status`, `changed_by`, `notes`) VALUES
(1, 'draft', 'Budi Santoso, S.Kom.', 'Menyimpan draf formulir pendaftaran awal.'),
(1, 'menunggu_verifikasi', 'Budi Santoso, S.Kom.', 'Mengirimkan formulir pendaftaran dan mengunggah dokumen persyaratan lengkap.'),
(2, 'menunggu_verifikasi', 'Siti Rahmawati, S.Pd.', 'Mengirim berkas pendaftaran.'),
(2, 'perlu_perbaikan', 'Administrator PAUDIN', 'Foto Kartu Keluarga buram dan NIK terpotong. Mohon perbaiki dokumen KK.'),
(3, 'menunggu_verifikasi', 'Dewi Lestari', 'Mengirim pendaftaran.'),
(3, 'terverifikasi', 'Administrator PAUDIN', 'Semua berkas persyaratan valid dan lengkap.'),
(3, 'diterima', 'Administrator PAUDIN', 'Lolos verifikasi administrasi dan observasi awal. Diterima di TK B.');

INSERT INTO `school_settings` (`setting_key`, `setting_value`) VALUES
('school_name', 'TK PAUDIN Ceria Nusantara'),
('npsn', '69928172'),
('accreditation', 'A (Unggul)'),
('headmaster_name', 'Dra. Hj. Nurjanah, M.Pd.'),
('headmaster_nip', '19750814 200212 2 001'),
('active_school_year', '2026/2027'),
('quota_kb', '25'),
('quota_tka', '40'),
('quota_tkb', '40'),
('registration_fee', '250000'),
('monthly_fee', '350000'),
('phone', '(021) 7892345'),
('whatsapp', '0812-3456-7890'),
('email', 'info@paudin.sch.id'),
('address', 'Jl. Melati Indah No. 12, Kel. Sukamaju, Kec. Cilandak, Jakarta Selatan, DKI Jakarta 12430'),
('announcement', 'Penerimaan Peserta Didik Baru (PPDB) TK PAUDIN Tahun Ajaran 2026/2027 telah dibuka! Gelombang 1 berlangsung hingga 30 Juni 2026.');
