<?php
// view_attendance.php - view student attendance with search

require_once __DIR__ . '/includes/db.php';

$search = trim($_GET['search'] ?? '');

// Prepare the SQL query
if ($search !== '') {
    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare(
        "SELECT a.id, s.name, s.course, a.status, a.date_taken
         FROM attendance a
         JOIN students s ON a.student_id = s.id
         WHERE s.name LIKE ?
         ORDER BY a.date_taken DESC, s.name ASC"
    );
    $search_param = "%$search%";
    $stmt->bind_param("s", $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query(
        "SELECT a.id, s.name, s.course, a.status, a.date_taken
         FROM attendance a
         JOIN students s ON a.student_id = s.id
         ORDER BY a.date_taken DESC, s.name ASC"
    );
}

$attendance_records = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Attendance</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>View Attendance</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="add_student.php">Add Student</a>
            <a href="take_attendance.php">Take Attendance</a>
            <a href="view_attendance.php">View Attendance</a>
        </nav>
    </header>

    <main>
        <section class="card">
            <!-- Search form -->
            <form method="GET" action="" style="margin-bottom: 20px;">
                <input type="text" name="search" placeholder="Search by student name" value="<?= htmlspecialchars($search) ?>">
                <button type="submit">Search</button>
                <?php if ($search !== ''): ?>
                    <a href="view_attendance.php">Reset</a>
                <?php endif; ?>
            </form>

            <?php if (count($attendance_records) === 0): ?>
                <p>No attendance records found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance_records as $record): ?>
                            <tr>
                                <td><?= htmlspecialchars($record['name']) ?></td>
                                <td><?= htmlspecialchars($record['course']) ?></td>
                                <td><?= htmlspecialchars($record['status']) ?></td>
                                <td><?= htmlspecialchars($record['date_taken']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
