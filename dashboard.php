<?php
require_once 'functions.php';
require_once 'db.php';

require_login();
$csrf_token = ensure_csrf_token();

$sql = 'SELECT id, student_id, fullname, email, course FROM students';
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Welcome <?php echo sanitize($_SESSION['user']); ?></h2>

<a href="add_student.php">Add Student</a> |
<a href="logout.php">Logout</a>

<h3>Student List</h3>

<table border="1">
<tr>
    <th>ID</th>
    <th>Student ID</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo sanitize($row['id']); ?></td>
    <td><?php echo sanitize($row['student_id']); ?></td>
    <td><?php echo sanitize($row['fullname']); ?></td>
    <td><?php echo sanitize($row['email']); ?></td>
    <td><?php echo sanitize($row['course']); ?></td>
    <td>
        <form method="POST" action="delete_student.php" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo sanitize($csrf_token); ?>">
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
