<?php
$conn = mysqli_connect('localhost','root','','infosec_lab');
if (!$conn) {
    echo 'CONNECT FAIL: ' . mysqli_connect_error() . PHP_EOL;
    exit(1);
}
$res = $conn->query('SELECT id, username, password FROM users');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        echo $row['id'] . ' | ' . $row['username'] . ' | ' . $row['password'] . PHP_EOL;
    }
} else {
    echo 'QUERY FAIL: ' . $conn->error . PHP_EOL;
}
$conn->close();
