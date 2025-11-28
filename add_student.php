<?php
// add_student.php - add new student

// Load DB connection
require_once __DIR__ . '/includes/db.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $course = trim($_POST['course']);

    if ($name === '' || $course === '') {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $conn->prepare("INSERT INTO students (name, course) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $course);

        if ($stmt->execute()) {
            $success = 'Student added successfully!';
        } else {
            $error = 'Database error: ' . $conn->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Add Student</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="add_student.php">Add Student</a>
            <a href="take_attendance.php">Take Attendance</a>
            <a href="view_attendance.php">View Attendance</a>
        </nav>
    </header>

    <main>
        <section class="card">
            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <?php if ($success): ?>
                <p class="success"><?= htmlspecialchars($success) ?></p>
            <?php endif; ?>

            <form method="POST" action="">
                <label>Name</label>
                <input type="text" name="name" required>

                <label>Course</label>
                <input type="text" name="course" required>

                <button type="submit">Add Student</button>
            </form>
        </section>
    </main>
</div>
</body>
</html>
