<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
startSession();

if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: modules/admin/dashboard.php");
    } else {
        header("Location: modules/student/dashboard.php");
    }
    exit;
}

header("Location: modules/auth/login.php");
exit;
?>
