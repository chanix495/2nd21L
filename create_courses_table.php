<?php
$conn = mysqli_connect('localhost','root','','infosec_lab');
if (!$conn) {
    echo 'CONNECT FAIL: ' . mysqli_connect_error() . PHP_EOL;
    exit(1);
}
$sql = 'CREATE TABLE IF NOT EXISTS courses (id INT NOT NULL AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE, description VARCHAR(255) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;';
if ($conn->query($sql) === TRUE) {
    echo 'COURSES CREATED' . PHP_EOL;
} else {
    echo 'ERROR: ' . $conn->error . PHP_EOL;
}
$conn->close();
