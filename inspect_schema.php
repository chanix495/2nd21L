<?php
$conn = mysqli_connect('localhost','root','','infosec_lab');
if (!$conn) {
    echo 'CONNECT FAIL: ' . mysqli_connect_error() . PHP_EOL;
    exit(1);
}
$res = $conn->query('SHOW TABLES');
while ($row = $res->fetch_array()) {
    echo $row[0] . PHP_EOL;
}
$res = $conn->query('DESCRIBE students');
if ($res) {
    echo '\nSTUDENTS STRUCTURE:\n';
    while ($row = $res->fetch_assoc()) {
        echo $row['Field'] . ' ' . $row['Type'] . ' ' . $row['Null'] . ' ' . $row['Key'] . PHP_EOL;
    }
}
$res = $conn->query('DESCRIBE users');
if ($res) {
    echo '\nUSERS STRUCTURE:\n';
    while ($row = $res->fetch_assoc()) {
        echo $row['Field'] . ' ' . $row['Type'] . ' ' . $row['Null'] . ' ' . $row['Key'] . PHP_EOL;
    }
}
$conn->close();
