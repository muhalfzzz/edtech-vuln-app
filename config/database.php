<?php
$db_host = "db";
$db_user = "root";
$db_pass = "admin123";
$db_name = "edtech_exam";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
