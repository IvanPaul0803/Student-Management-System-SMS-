<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
require_once 'db.php';

// Fetch attendance summary per student
$stmt = $pdo->query("
    SELECT
        s.id,
        s.fullname,
        s.course,
        s.photo,
        COUNT(CASE WHEN a.status='Present' THEN 1 END) as present_count,
        COUNT(CASE WHEN a.status='Absent'  THEN 1 END) as absent_count,
        COUNT(CASE WHEN a.status='Late'    THEN 1 END) as late_count,
        COUNT(a.id) as total_days
    FROM students s
    LEFT JOIN attendance a ON s.id = a.student_id
    GROUP BY s.id
    ORDER BY s.fullname ASC
");
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report — SMS</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="attendance_report.css?v=<?= filemtime(__DIR__ . '/attendance_report.css') ?>">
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
        <div class="page-title">📊 Attendance Report</div>
        <div class="page-sub">
            Summary of attendance for all students across all recorded days.
        </div>

        <div class="table-card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Present</th>
                            <th>Absent</th>
                            <th>Late</th>
                            <th>Total Days</th>
                            <th>Attendance %</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $r):
                            $pct = $r['total_days'] > 0
                                ? round(($r['present_count'] / $r['total_days']) * 100)
                                : 0;
                            $pctColor = $pct >= 75
                                ? '#166534'
                                : ($pct >= 50 ? '#92400e' : '#991b1b');
                            ?>
                            <tr>
                                <td>
                                    <div class="student-info">
                                        <?php if ($r['photo']): ?>
                                            <img class="student-photo"
                                                src="uploads/<?php echo htmlspecialchars($r['photo']); ?>" alt="">
                                        <?php else: ?>
                                            <div class="student-avatar">👤</div>
                                        <?php endif; ?>
                                        <div>
                                            <div style="font-weight:500;">
                                                <?php echo htmlspecialchars($r['fullname']); ?>
                                            </div>
                                            <div style="font-size:12px;color:#6b7280;">
                                                ID: #
                                                <?php echo $r['id']; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($r['course']); ?>
                                </td>
                                <td>
                                    <span class="badge badge-present">
                                        <?php echo $r['present_count']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-absent">
                                        <?php echo $r['absent_count']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-late">
                                        <?php echo $r['late_count']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo $r['total_days']; ?> days
                                </td>
                                <td>
                                    <div class="attendance-pct" style="color:<?php echo $pctColor; ?>">
                                        <?php echo $pct; ?>%
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width:<?php echo $pct; ?>%;
                                        background:<?php echo $pctColor; ?>;">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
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