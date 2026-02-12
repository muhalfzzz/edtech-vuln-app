<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['role'] ?? 'student';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /modules/auth/login.php");
        exit;
    }
}

function isAdmin() {
    if (isset($_COOKIE['user_role'])) {
        return $_COOKIE['user_role'] === 'admin';
    }
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>
