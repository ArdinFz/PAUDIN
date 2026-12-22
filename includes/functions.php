
<?php

/**
 * Kumpulan Fungsi Pembantu (Helpers, Format Tanggal, & Keamanan)
 */

/**
 * Membersihkan input pengguna.
 */
function clean_input($data)
{
    if (is_array($data)) {
        return array_map('clean_input', $data);
    }

    return htmlspecialchars(trim((string) $data), ENT_QUOTES, 'UTF-8');
}

/**
 * Menghitung usia anak per 1 Juli tahun berjalan
 * dan merekomendasikan jenjang kelas.
 */
function calculate_age($birth_date)
{
    if (empty($birth_date)) {
        return [
            'years' => 0,
            'months' => 0,
            'text' => '-',
            'recommended_group' => 'TK_A'
        ];
    }

    try {
        $dob = new DateTime($birth_date);
        $currentYear = date('Y');
        $refDate = new DateTime("$currentYear-07-01");

        $diff = $dob->diff($refDate);

        $years = $diff->y;
        $months = $diff->m;

        $group = 'TK_A';
        $explanation = '';

        if ($dob > $refDate) {
            $years = 0;
            $months = 0;
            $group = 'TK_A';
            $explanation = 'Tanggal lahir tidak boleh setelah tanggal acuan';
        } elseif ($years < 4) {
            $group = 'KB';
            $explanation = 'Kelompok Bermain (usia 3 - < 4 tahun)';
        } elseif ($years == 4) {
            $group = 'TK_A';
            $explanation = 'TK A (usia 4 - < 5 tahun)';
        } else {
            $group = 'TK_B';
            $explanation = 'TK B (usia 5 - 6+ tahun)';
        }

        return [
            'years' => $years,
            'months' => $months,
            'text' => "$years Tahun $months Bulan",
            'recommended_group' => $group,
            'explanation' => $explanation
        ];
    } catch (Exception $e) {
        return [
            'years' => 0,
            'months' => 0,
            'text' => '-',
            'recommended_group' => 'TK_A',
            'explanation' => 'Tanggal lahir tidak valid'
        ];
    }
}

/**
 * Mengubah kode kelompok kelas menjadi nama lengkap.
 */
function format_class_group($group)
{
    switch ($group) {
        case 'KB':
            return 'Kelompok Bermain (KB)';

        case 'TK_A':
            return 'Taman Kanak-Kanak A (TK A)';

        case 'TK_B':
            return 'Taman Kanak-Kanak B (TK B)';

        default:
            return $group;
    }
}

/**
 * Menampilkan badge berdasarkan status pendaftaran.
 */
function get_status_badge($status)
{
    switch ($status) {
        case 'draft':
            return '<span class="badge bg-secondary">Draft</span>';

        case 'menunggu_verifikasi':
            return '<span class="badge bg-primary">Menunggu Verifikasi</span>';

        case 'perlu_perbaikan':
            return '<span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle-fill me-1"></i>Perlu Perbaikan</span>';

        case 'terverifikasi':
            return '<span class="badge bg-info text-dark"><i class="bi bi-check-circle-fill me-1"></i>Terverifikasi</span>';

        case 'diterima':
            return '<span class="badge bg-success"><i class="bi bi-award-fill me-1"></i>Diterima</span>';

        case 'ditolak':
            return '<span class="badge bg-danger"><i class="bi bi-x-circle-fill me-1"></i>Ditolak</span>';

        default:
            return '<span class="badge bg-light text-dark">'
                . htmlspecialchars((string) $status, ENT_QUOTES, 'UTF-8')
                . '</span>';
    }
}

/**
 * Membuat nomor pendaftaran otomatis.
 *
 * Format:
 * REG-PAUDIN-TAHUN-NOMOR
 *
 * Mengambil nomor terbesar yang sudah ada pada tahun berjalan,
 * kemudian menambahkan 1.
 *
 * Contoh:
 * REG-PAUDIN-2026-006
 * REG-PAUDIN-2026-007
 */
function generate_registration_number($pdo)
{
    $year = date('Y');
    $prefix = "REG-PAUDIN-$year-";

    $sql = "
        SELECT COALESCE(
            MAX(
                CAST(
                    SUBSTRING_INDEX(registration_number, '-', -1)
                    AS UNSIGNED
                )
            ),
            0
        )
        FROM registrations
        WHERE registration_number LIKE :prefix
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':prefix' => $prefix . '%'
    ]);

    $lastNumber = (int) $stmt->fetchColumn();

    $nextNumber = $lastNumber + 1;

    return sprintf(
        'REG-PAUDIN-%s-%03d',
        $year,
        $nextNumber
    );
}

/**
 * Menyimpan pesan sementara untuk notifikasi.
 */
function set_flash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Mengambil pesan notifikasi dan menghapusnya dari session.
 */
function get_flash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];

        unset($_SESSION['flash']);

        return $flash;
    }

    return null;
}

/**
 * Mengambil data pengguna yang sedang login.
 */
function current_user()
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    return [
        'id'    => $_SESSION['user_id'],
        'name'  => $_SESSION['user_name'] ?? 'Pengguna',
        'email' => $_SESSION['user_email'] ?? '',
        'role'  => $_SESSION['user_role'] ?? 'parent'
    ];
}
