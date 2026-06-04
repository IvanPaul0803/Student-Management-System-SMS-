<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
require_once 'db.php';
require_once 'mailer.php';

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: view_students.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    sendDeleteEmail(
        $student['fullname'],
        $student['email'],
        $student['course']
    );
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: view_students.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student — SMS</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="delete_student.css?v=<?= filemtime(__DIR__ . '/delete_student.css') ?>">
</head>

<body>

    <nav class="navbar">
        <a class="navbar-brand" href="dashboard.php">🎓 SMS Admin</a>

        <!-- Hamburger button — shows on mobile only -->
        <button class="hamburger" onclick="toggleMenu()" aria-label="Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Nav links -->
        <div class="nav-menu" id="navMenu">
            <a class="nav-link" href="dashboard.php">Dashboard</a>
            <a class="nav-link" href="view_students.php">Students</a>
            <a class="nav-link" href="add_student.php">Add Student</a>
            <a class="nav-link" href="attendance.php">Attendance</a>
            <a class="nav-link" href="grades.php">Grades</a>
            <a class="nav-link" href="generate_pdf.php">PDF Report</a>
            <a class="logout-btn" href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <div class="warning-icon">🗑️</div>
            <div class="card-title">Delete Student Record</div>
            <div class="card-sub">
                You are about to permanently delete this student.<br>
                This action <strong>cannot be undone.</strong>
            </div>

            <div class="student-info">
                <div class="info-row">
                    <span class="info-label">Student ID</span>
                    <span class="info-value">#<?= $student['id'] ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Full Name</span>
                    <span class="info-value"><?= htmlspecialchars($student['fullname']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Course</span>
                    <span class="info-value"><?= htmlspecialchars($student['course']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value"><?= htmlspecialchars($student['email']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone</span>
                    <span class="info-value"><?= htmlspecialchars($student['phone']) ?></span>
                </div>
            </div>

            <div class="warning-text">
                ⚠️ This will permanently remove all data for this student
                from the database.
            </div>

            <form method="POST" action="delete_student.php?id=<?= $student['id'] ?>">
                <div class="btn-row">
                    <a href="view_students.php" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-danger">🗑️ Yes, Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('navMenu');
            const hamburger = document.querySelector('.hamburger');
            if (menu) menu.classList.toggle('open');
            if (hamburger) hamburger.classList.toggle('open');
        }
        // Close menu when clicking outside
        document.addEventListener('click', function (e) {
            const menu = document.getElementById('navMenu');
            const hamburger = document.querySelector('.hamburger');
            if (menu && hamburger && !menu.contains(e.target) && !hamburger.contains(e.target)) {
                menu.classList.remove('open');
                hamburger.classList.remove('open');
            }
        });
    </script>

</body>

</html>