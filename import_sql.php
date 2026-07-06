<?php
// Simple importer for infosec_lab.sql using mysqli_multi_query
$host = 'localhost';
$user = 'root';
$pass = '';
$sqlFile = __DIR__ . DIRECTORY_SEPARATOR . 'infosec_lab.sql';

$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error() . PHP_EOL);
}

if (!file_exists($sqlFile)) {
    die("SQL file not found: $sqlFile" . PHP_EOL);
}

$sql = file_get_contents($sqlFile);
if ($sql === false) {
    die("Failed to read SQL file" . PHP_EOL);
}

// Ensure database exists and select it
if (!mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS infosec_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")) {
    die("Failed to create database: " . mysqli_error($conn) . PHP_EOL);
}
if (!mysqli_select_db($conn, 'infosec_lab')) {
    die("Failed to select database: " . mysqli_error($conn) . PHP_EOL);
}

echo "Running import...\n";

if (mysqli_multi_query($conn, $sql)) {
    do {
        if ($res = mysqli_store_result($conn)) {
            mysqli_free_result($res);
        }
    } while (mysqli_more_results($conn) && mysqli_next_result($conn));
    echo "Import completed successfully." . PHP_EOL;
} else {
    echo "Import failed: " . mysqli_error($conn) . PHP_EOL;
}

mysqli_close($conn);

?>
