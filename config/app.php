<?php

/**
 * Konfigurasi Utama Aplikasi PAUDIN
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';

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

// Otomatis deteksi localhost vs Wasmer
$protocol = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ($_SERVER['SERVER_PORT'] ?? 80) == 443
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
) ? 'https://' : 'http://';

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$rootFolder = ($host === 'localhost' || str_starts_with($host, '127.0.0.1')) ? '/paudin' : '';

define('BASE_URL', $protocol . $host . $rootFolder);

define('UPLOAD_DIR', __DIR__ . '/../uploads/documents/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): void
    {
        $target = (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'))
            ? $path
            : url($path);
        header('Location: ' . $target);
        exit;
    }
}

if (!function_exists('flash')) {
    function flash(string $key, ?string $message = null)
    {
        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return null;
        }
        $value = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }
}

if (!function_exists('old')) {
    function old(string $key, string $default = ''): string
    {
        return e($_POST[$key] ?? $default);
    }
}

if (!function_exists('current_user')) {
    function current_user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }
}

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return current_user();
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return !empty($_SESSION['user']) || !empty($_SESSION['user_id']);
    }
}

if (!function_exists('require_login')) {
    function require_login(): array
    {
        if (!is_logged_in()) {
            redirect('login.php');
        }
        return current_user() ?? [];
    }
}

if (!function_exists('has_role')) {
    function has_role($roles): bool
    {
        $user = current_user();
        $userRole = $user['role'] ?? ($_SESSION['role'] ?? null);
        if (!$userRole) {
            return false;
        }
        $allowed = is_array($roles) ? $roles : [$roles];
        return in_array($userRole, $allowed, true);
    }
}

if (!function_exists('require_role')) {
    function require_role($roles): array
    {
        $user = require_login();
        if (!has_role($roles)) {
            $role = $user['role'] ?? ($_SESSION['role'] ?? 'tidak ada');
            die("Akses ditolak. Role akun kamu saat ini: <b>" . e($role) . "</b>. Role yang diminta halaman ini: <b>" . e(is_array($roles) ? implode(', ', $roles) : $roles) . "</b>.");
        }
        return $user;
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $map = [
            'pending' => ['warning', 'Menunggu'],
            'accepted' => ['success', 'Diterima'],
            'rejected' => ['danger', 'Ditolak'],
        ];
        [$cls, $label] = $map[$status] ?? ['info', ucfirst($status)];
        return '<span class="badge ' . e($cls) . '">' . e($label) . '</span>';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(): bool
    {
        $token = $_POST['_token'] ?? $_POST['csrf_token'] ?? '';
        return !empty($_SESSION['_csrf_token']) && hash_equals($_SESSION['_csrf_token'], $token);
    }
}

if (!function_exists('layout_header')) {
    function layout_header(string $title = 'PAUDIN'): void
    {
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= e($title) ?> - PAUDIN</title>
            <link rel="stylesheet" href="<?= url('assets/style.css') ?>">
        </head>
        <body>
            <header class="topbar">
                <a class="brand" href="<?= url('') ?>">PAUDIN<span>.</span></a>
                <nav>
                    <a href="<?= url('') ?>">Beranda</a>
                    <a href="<?= url('#sekolah') ?>">Sekolah</a>
                    <a href="<?= url('#alur') ?>">Alur</a>
                    <?php if (is_logged_in()): ?>
                        <a href="<?= url('dashboard.php') ?>">Dashboard</a>
                        <a class="navbtn" href="<?= url('logout.php') ?>">Keluar</a>
                    <?php else: ?>
                        <a class="navbtn" href="<?= url('login.php') ?>">Masuk</a>
                    <?php endif; ?>
                </nav>
            </header>
            <main class="container">
        <?php
    }
}

if (!function_exists('layout_footer')) {
    function layout_footer(): void
    {
        ?>
            </main>
            <footer>
                &copy; <?= date('Y') ?> PAUDIN - Sistem Pendaftaran Online TK
            </footer>
        </body>
        </html>
        <?php
    }
}
