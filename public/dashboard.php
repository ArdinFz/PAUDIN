<?php
require_once dirname(__DIR__) . '/config/app.php';
$u = require_login();
redirect($u['role'] === 'admin' ? 'admin-dashboard.php' : 'parent-dashboard.php');
