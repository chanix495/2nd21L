<?php
// Database connection settings
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'infosec_lab';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    exit('Service temporarily unavailable.');
}

mysqli_set_charset($conn, 'utf8mb4');
?>

