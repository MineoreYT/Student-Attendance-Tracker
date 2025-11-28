<?php
// take_attendance.php - mark students present/absent

// Load DB connection
require_once __DIR__ . '/includes/db.php';

$success = '';
$error = '';

// Fetch all students
$students = [];
$result = $conn->query("SELECT * FROM students ORDER BY name");
if ($result) {
    $students = $result->fetch_all(MYSQLI_ASSOC);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $attendance = $_POST['attendance'] ?? [];

    $stmt = $conn->prepare("INSERT INTO attendance (student_id, status, date_taken) VALUES (?, ?, CURDATE())");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    foreach ($students as $student) {
        $status = isset($attendance[$student['id']]) ? 'Present' : 'Absent';
        $stmt->bind_param("is", $student['id'], $status);
        $stmt->execute();
    }

    $stmt->close();
    $success = "Attendance recorded successfully!";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Take Attendance</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Take Attendance</h1>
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

            <?php if (count($students) === 0): ?>
                <p>No students found. <a href="add_student.php">Add students first</a>.</p>
            <?php else: ?>
                <form method="POST" action="">
                    <table>
                        <thead>
                            <tr><th>Name</th><th>Course</th><th>Present</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?= htmlspecialchars($student['name']) ?></td>
                                    <td><?= htmlspecialchars($student['course']) ?></td>
                                    <td>
                                        <input type="checkbox" name="attendance[<?= $student['id'] ?>]" value="1">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <button type="submit">Save Attendance</button>
                </form>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
