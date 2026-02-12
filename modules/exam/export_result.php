<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
startSession();
requireLogin();

$file = $_GET['file'] ?? '';

if (empty($file)) {
    die("File parameter required.");
}

$base_dir = __DIR__ . '/../../';
$filepath = $base_dir . $file;

if (file_exists($filepath)) {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($file) . '"');
    header('Content-Length: ' . filesize($filepath));
    readfile($filepath);
    exit;
} else {
    http_response_code(404);
    echo "File not found.";
}
?>
