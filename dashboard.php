<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
require_once 'db.php';

$stmt = $pdo->query("SELECT COUNT(*) as total FROM students");
$row = $stmt->fetch();
$total = $row['total'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Student Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="dashboard.css">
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
        <div class="welcome-text">Welcome back, <?php echo htmlspecialchars($_SESSION['user']); ?>!</div>
        <div class="welcome-sub">Here is what is happening in your system today.</div>

        <div class="stat-card">
            <div class="stat-icon">🎓</div>
            <div>
                <div class="stat-num"><?php echo $total; ?></div>
                <div class="stat-label">Total Students Enrolled</div>
            </div>
        </div>

        <div class="menu-title">Quick Actions</div>
        <div class="menu-grid">
            <a class="menu-card" href="add_student.php">
                <div class="menu-icon">➕</div>
                <div class="menu-label">Add Student</div>
                <div class="menu-desc">Register a new student</div>
            </a>
            <a class="menu-card" href="view_students.php">
                <div class="menu-icon">👥</div>
                <div class="menu-label">View Students</div>
                <div class="menu-desc">Browse all records</div>
            </a>
            <a class="menu-card" href="view_students.php">
                <div class="menu-icon">🔍</div>
                <div class="menu-label">Search Students</div>
                <div class="menu-desc">Find by name or ID</div>
            </a>
            <a class="menu-card" href="logout.php">
                <div class="menu-icon">🚪</div>
                <div class="menu-label">Logout</div>
                <div class="menu-desc">End your session</div>
            </a>
            <a class="menu-card" href="generate_pdf.php">
                <div class="menu-icon">📄</div>
                <div class="menu-label">Download Report</div>
                <div class="menu-desc">Export all students as PDF</div>
            </a>
            <a class="menu-card" href="attendance.php">
                <div class="menu-icon">📅</div>
                <div class="menu-label">Attendance</div>
                <div class="menu-desc">Mark daily attendance</div>
            </a>

            <a class="menu-card" href="attendance_report.php">
                <div class="menu-icon">📈</div>
                <div class="menu-label">Attendance Report</div>
                <div class="menu-desc">View attendance summaries</div>
            </a>
            <a class="menu-card" href="grades.php">
                <div class="menu-icon">📊</div>
                <div class="menu-label">Grades & GPA</div>
                <div class="menu-desc">Manage student grades</div>
            </a>
        </div>
    </div>

    <div class="footer">Student Management System © 2026</div>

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