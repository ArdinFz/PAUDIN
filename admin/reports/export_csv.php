<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
check_admin();

$stmt = $pdo->query("SELECT r.registration_number, r.created_at, r.status, r.class_group, r.study_time,
    s.full_name, s.gender, s.birth_place, s.birth_date,
    p.father_name, p.mother_name, p.phone, p.email, p.address
    FROM registrations r
    JOIN students s ON r.student_id = s.id
    JOIN parents p ON r.parent_id = p.id
    ORDER BY r.id ASC");
$rows = $stmt->fetchAll();

$filename = 'Laporan_PPDB_PAUDIN_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// UTF-8 BOM untuk Excel
echo "ï»¿";

$output = fopen('php://output', 'w');

fputcsv($output, [
    'No',
    'No. Registrasi',
    'Tanggal Daftar',
    'Status',
    'Nama Lengkap Anak',
    'Gender',
    'Tempat Lahir',
    'Tanggal Lahir',
    'Kelompok Kelas',
    'Waktu Belajar',
    'Nama Ayah',
    'Nama Ibu',
    'No. WhatsApp / HP',
    'Email',
    'Alamat'
], ';');

$no = 1;
foreach ($rows as $row) {
    fputcsv($output, [
        $no++,
        $row['registration_number'],
        $row['created_at'],
        strtoupper($row['status']),
        $row['full_name'],
        $row['gender'] === 'L' ? 'Laki-Laki' : 'Perempuan',
        $row['birth_place'],
        $row['birth_date'],
        $row['class_group'],
        $row['study_time'],
        $row['father_name'],
        $row['mother_name'],
        $row['phone'],
        $row['email'],
        $row['address']
    ], ';');
}

fclose($output);
exit;
