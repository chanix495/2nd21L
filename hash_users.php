<?php
$conn = mysqli_connect('localhost','root','','infosec_lab');
if (!$conn) {
    echo 'CONNECT FAIL: ' . mysqli_connect_error() . PHP_EOL;
    exit(1);
}
$res = $conn->query('SELECT id, username, password FROM users');
if (!$res) {
    echo 'QUERY FAIL: ' . $conn->error . PHP_EOL;
    exit(1);
}
while ($row = $res->fetch_assoc()) {
    $pass = $row['password'];
    if (password_needs_rehash($pass, PASSWORD_DEFAULT)) {
        if (password_verify('admin123', $pass)) {
            $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
        } else {
            $new_hash = password_hash($pass, PASSWORD_DEFAULT);
        }
        $stmt = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->bind_param('si', $new_hash, $row['id']);
        $stmt->execute();
        $stmt->close();
        echo 'Updated user ' . $row['username'] . PHP_EOL;
    } else {
        echo 'Already hashed: ' . $row['username'] . PHP_EOL;
    }
}
$conn->close();
