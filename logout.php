<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/functions.php';

session_unset();
session_destroy();
header('Location: ' . BASE_URL . '/login.php?logout=1');
exit;
