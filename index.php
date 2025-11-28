<?php
// index.php - simplified version without login

// Load DB connection
require_once __DIR__ . '/includes/db.php';

// Initialize students to an empty array so count() is safe even on errors
$students = [];

try {
    // fetch students - if no students exist this will return an empty array
    $stmt = $conn->query('SELECT * FROM students ORDER BY name'); // use $conn from db.php
    if ($stmt) {
        $students = $stmt->fetch_all(MYSQLI_ASSOC);
    }
} catch (Exception $e) {
    // Optional: show error for debugging
    // echo 'DB error: ' . htmlspecialchars($e->getMessage());
    $students = [];
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Attendance App - Home</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <header>
      <h1>Student Attendance Tracker</h1>
      <nav>
        <a href="index.php">Home</a>
        <a href="add_student.php">Add Student</a>
        <a href="take_attendance.php">Take Attendance</a>
        <a href="view_attendance.php">View Attendance</a>
      </nav>
    </header>

    <main>
      <section class="card">
        <h2>Students</h2>
        <?php if (count($students) === 0): ?>
          <p>No students yet. <a href="add_student.php">Add a student</a>.</p>
        <?php else: ?>
          <table>
            <thead>
              <tr><th>Name</th><th>Course</th><th>Added</th></tr>
            </thead>
            <tbody>
              <?php foreach ($students as $s): ?>
                <tr>
                  <td><?= htmlspecialchars($s['name']) ?></td>
                  <td><?= htmlspecialchars($s['course']) ?></td>
                  <td><?= htmlspecialchars($s['created_at']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </section>
    </main>

    <footer>
      <small>Simple attendance app BY: jeuz jephte Nalogoc • PHP + MySQL • Local XAMPP</small>
    </footer>
  </div>
</body>
</html>
