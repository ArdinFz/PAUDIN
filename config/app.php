
<?php

/**
 * Konfigurasi Utama Aplikasi PAUDIN
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('APP_ENV', 'development');

if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

define('APP_NAME', 'PAUDIN');
define('APP_TAGLINE', 'Sistem Pendaftaran Online TK / PAUDIN Ceria');

// Folder aplikasi di dalam XAMPP htdocs
$protocol = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ($_SERVER['SERVER_PORT'] ?? 80) == 443
) ? 'https://' : 'http://';

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Sesuaikan dengan alamat localhost/paudin
$rootFolder = '/paudin';

define('BASE_URL', $protocol . $host . $rootFolder);

define('UPLOAD_DIR', __DIR__ . '/../uploads/documents/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);
