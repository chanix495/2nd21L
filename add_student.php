<?php
require_once 'functions.php';
require_once 'db.php';

require_login();
$csrf_token = ensure_csrf_token();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid form submission.';
    } else {
        $student_id = trim($_POST['student_id'] ?? '');
        $fullname = trim($_POST['fullname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $course = trim($_POST['course'] ?? '');
        $course_description = trim($_POST['course_description'] ?? '');

        if (!validate_text($student_id, 50) || !validate_text($fullname, 100) || !validate_email($email) || !validate_text($course, 100) || !validate_text($course_description, 255)) {
            $error = 'Please provide valid student information.';
        } else {
            $conn->begin_transaction();
            try {
                $sql = 'SELECT id FROM courses WHERE name = ? LIMIT 1';
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('s', $course);
                $stmt->execute();
                $result = $stmt->get_result();
                $course_row = $result->fetch_assoc();
                $stmt->close();

                if ($course_row) {
                    $course_id = $course_row['id'];
                } else {
                    $sql = 'INSERT INTO courses (name, description) VALUES (?, ?)';
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param('ss', $course, $course_description);
                    $stmt->execute();
                    $course_id = $stmt->insert_id;
                    $stmt->close();
                }

                $sql = 'INSERT INTO students (student_id, fullname, email, course_id) VALUES (?, ?, ?, ?)';
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('sssi', $student_id, $fullname, $email, $course_id);
                $stmt->execute();
                $stmt->close();

                $conn->commit();
                header('Location: dashboard.php');
                exit();
            } catch (Exception $e) {
                $conn->rollback();
                error_log('Add student failed: ' . $e->getMessage());
                $error = 'Unable to add student. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
</head>
<body>

<h2>Add Student</h2>
<?php if (!empty($error)): ?>
    <p style="color: red;"><?php echo sanitize($error); ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo sanitize($csrf_token); ?>">
    Student ID: <input type="text" name="student_id" value="<?php echo sanitize($_POST['student_id'] ?? ''); ?>"><br>
    Full Name: <input type="text" name="fullname" value="<?php echo sanitize($_POST['fullname'] ?? ''); ?>"><br>
    Email: <input type="text" name="email" value="<?php echo sanitize($_POST['email'] ?? ''); ?>"><br>
    Course: <input type="text" name="course" value="<?php echo sanitize($_POST['course'] ?? ''); ?>"><br>
    Course Description: <input type="text" name="course_description" value="<?php echo sanitize($_POST['course_description'] ?? ''); ?>"><br>
    <button type="submit">Add</button>
</form>

</body>
</html>
