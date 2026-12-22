<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

check_auth();
$user = current_user();

// Fungsi bantuan usia
if (!function_exists('calculate_age')) {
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

        $dob = new DateTime($birth_date);
        $refDate = new DateTime(date('Y') . '-07-01');
        $diff = $refDate->diff($dob);

        $years = $diff->y;
        $months = $diff->m;

        $group = ($years < 4)
            ? 'KB'
            : (($years == 4 || ($years == 5 && $months == 0))
                ? 'TK_A' : 'TK_B');

        return [
            'years' => $years,
            'months' => $months,
            'text' => "$years Tahun $months Bulan",
            'recommended_group' => $group
        ];
    }
}

if (!function_exists('format_class_group')) {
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
                return htmlspecialchars((string)$group);
        }
    }
}

// Ambil data pendaftaran
$reqId = intval($_GET['id'] ?? 0);
$reg = null;

$sql = "SELECT
            r.*,
            s.full_name,
            s.nickname,
            s.nik AS s_nik,
            s.no_akta,
            s.gender,
            s.birth_place,
            s.birth_date,
            p.father_name,
            p.mother_name,
            p.phone AS p_phone,
            p.address
        FROM registrations r
        JOIN students s ON r.student_id = s.id
        JOIN parents p ON r.parent_id = p.id";

if ($reqId > 0) {
    $stmt = $pdo->prepare($sql . " WHERE r.id = :id LIMIT 1");
    $stmt->execute([':id' => $reqId]);
    $reg = $stmt->fetch();
} else {
    $stmt = $pdo->prepare($sql . " WHERE r.user_id = :uid LIMIT 1");
    $stmt->execute([':uid' => $user['id']]);
    $reg = $stmt->fetch();

    if (!$reg && $user['role'] === 'admin') {
        $stmtAdmin = $pdo->query(
            $sql . " ORDER BY r.id DESC LIMIT 1"
        );
        $reg = $stmtAdmin->fetch();
    }
}

if (!$reg) {
    die('Data pendaftaran belum ditemukan.');
}

// ==========================================
// AMBIL FOTO ANAK DARI DATABASE
// ==========================================

$stmtFoto = $pdo->prepare("
    SELECT file_path, file_name
    FROM registration_documents
    WHERE registration_id = ?
    AND document_type = 'foto_anak'
    LIMIT 1
");

$stmtFoto->execute([$reg['id']]);
$foto = $stmtFoto->fetch();

$fotoUrl = null;

if ($foto && !empty($foto['file_path'])) {
    $extension = strtolower(
        pathinfo($foto['file_path'], PATHINFO_EXTENSION)
    );

    // Hanya tampilkan format gambar
    if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
        $fotoUrl = rtrim(BASE_URL, '/') . '/' .
            ltrim($foto['file_path'], '/');
    }
}

$age = calculate_age($reg['birth_date']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        Kartu Pendaftaran - <?= htmlspecialchars($reg['registration_number']) ?>
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fff;
            color: #000;
        }

        .container {
            max-width: 800px;
        }

        .kop-border {
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        /* FOTO PAS FOTO 3X4 */
        .photo-box {
            width: 3cm;
            height: 4cm;
            border: 1px solid #999;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #f8fafc;
            margin: 0 auto 8px;
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .photo-placeholder {
            font-size: 10px;
            color: #777;
            text-align: center;
            padding: 5px;
        }

        .student-info td {
            padding-top: 5px;
            padding-bottom: 5px;
            vertical-align: top;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 15mm;
            }

            body {
                background: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            .container {
                max-width: 100% !important;
                width: 100% !important;
            }

            .photo-box {
                width: 3cm;
                height: 4cm;
                border: 1px solid #777;
            }
        }
    </style>
</head>

<body class="p-4">

    <div class="container">

        <!-- TOMBOL CETAK -->
        <div class="no-print mb-4 d-flex justify-content-between">

            <a href="dashboard.php"
                class="btn btn-outline-secondary btn-sm">
                Kembali ke Dashboard
            </a>

            <button onclick="window.print()"
                class="btn btn-primary btn-sm px-4 fw-bold">
                Cetak Kartu (Print / PDF)
            </button>

        </div>

        <!-- KOP SEKOLAH -->
        <div class="text-center kop-border">

            <h3 class="fw-bold mb-0 text-uppercase">
                TK PERTIWI 51 TULASAN
            </h3>

            <p class="mb-0 small">
                NPSN: 69928172 • Status Akreditasi A (Unggul)
            </p>

            <p class="mb-0 small text-muted">
                Bantul, Yogyakarta, Bambanglipuro, Mulyodadi
                • Telp: (021) 7892345
            </p>

        </div>

        <!-- JUDUL KARTU -->
        <div class="text-center mb-4">

            <h5 class="fw-bold text-uppercase mb-1">
                KARTU TANDA BUKTI PENDAFTARAN
            </h5>

            <div class="badge bg-primary fs-6 px-3 py-1 font-monospace">
                <?= htmlspecialchars($reg['registration_number']) ?>
            </div>

        </div>

        <!-- DATA ANAK -->
        <div class="row g-4 align-items-start mb-4">

            <!-- FOTO ANAK -->
            <div class="col-sm-3 text-center">

                <div class="photo-box">

                    <?php if ($fotoUrl): ?>

                        <img
                            src="<?= htmlspecialchars($fotoUrl) ?>"
                            alt="Pas Foto <?= htmlspecialchars($reg['full_name']) ?>"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                        <div class="photo-placeholder" style="display:none;">
                            FOTO TIDAK DITEMUKAN
                        </div>

                    <?php else: ?>

                        <div class="photo-placeholder">
                            PAS FOTO 3X4
                            <br><br>
                            Belum diunggah
                        </div>

                    <?php endif; ?>

                </div>

                <div class="small fw-bold text-muted font-monospace">
                    PAUDIN-QR
                </div>

            </div>

            <!-- BIODATA ANAK -->
            <div class="col-sm-9">

                <table class="table table-sm table-borderless small mb-0 student-info">

                    <tr>
                        <td width="180">
                            <strong>Nama Lengkap Anak</strong>
                        </td>
                        <td>:
                            <?= htmlspecialchars($reg['full_name']) ?>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Nama Panggilan</strong></td>
                        <td>:
                            <?= htmlspecialchars($reg['nickname'] ?? '-') ?>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Jenis Kelamin</strong></td>
                        <td>:
                            <?= $reg['gender'] === 'L' ? 'Laki-Laki' : 'Perempuan' ?>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Tempat, Tanggal Lahir</strong></td>
                        <td>:
                            <?= htmlspecialchars($reg['birth_place']) ?>,
                            <?= htmlspecialchars($reg['birth_date']) ?>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Usia per 1 Juli</strong></td>
                        <td>:
                            <?= htmlspecialchars($age['text']) ?>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Kelompok Kelas</strong></td>
                        <td>:
                            <?= format_class_group($reg['class_group']) ?>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Nama Orang Tua</strong></td>
                        <td>:
                            <?= htmlspecialchars($reg['father_name'] ?: $reg['mother_name']) ?>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>No. WhatsApp / HP</strong></td>
                        <td>:
                            <?= htmlspecialchars($reg['p_phone']) ?>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Alamat</strong></td>
                        <td>:
                            <?= htmlspecialchars($reg['address']) ?>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Status Berkas</strong></td>
                        <td>:
                            <span class="badge bg-secondary">
                                <?= htmlspecialchars(strtoupper($reg['status'])) ?>
                            </span>
                        </td>
                    </tr>

                </table>

            </div>

        </div>

        <!-- KETENTUAN -->
        <div class="p-3 bg-light border rounded-3 small mb-5">

            <strong>Ketentuan:</strong>

            <ol class="mb-0 ps-3">
                <li>
                    Kartu ini adalah bukti pendaftaran sah dalam sistem PPDB PAUDIN.
                </li>
                <li>
                    Harap membawa kartu ini saat verifikasi berkas dan observasi calon murid ke sekolah.
                </li>
            </ol>

        </div>

        <!-- TANDA TANGAN -->
        <div class="row text-center small">

            <div class="col-6">

                <p class="mb-5">
                    Orang Tua / Wali Murid,
                </p>

                <p class="fw-bold text-decoration-underline mb-0">
                    <?= htmlspecialchars($reg['father_name'] ?: $reg['mother_name']) ?>
                </p>

            </div>

            <div class="col-6">

                <p class="mb-5">
                    <?= date('d F Y') ?><br>
                    Panitia PPDB PAUDIN,
                </p>

                <p class="fw-bold text-decoration-underline mb-0">
                    Ambrosius Roy Kadju,S.Kom.MM.ASEAN,EG.
                </p>

                <span class="text-muted">
                    Kepala Sekolah
                </span>

            </div>

        </div>

    </div>

</body>

</html>