<?php
/**
 * Middleware Autentikasi dan Kontrol Hak Akses Sesi
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

function check_auth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/login.php?error=unauthorized');
        exit;
    }
}

function check_admin() {
    check_auth();
    if ($_SESSION['user_role'] !== 'admin') {
        header('Location: ' . BASE_URL . '/parent/dashboard.php?error=forbidden');
        exit;
    }
}

function check_parent() {
    check_auth();
    if ($_SESSION['user_role'] !== 'parent') {
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
        exit;
    }
}
