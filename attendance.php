<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
require_once 'db.php';

$success = '';
$error = '';

// Get selected date or default to today
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Handle attendance submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $attendances = $_POST['attendance'] ?? [];

    if (empty($attendances)) {
        $error = "No attendance data submitted.";
    } else {
        // Delete existing records for this date first
        $stmt = $pdo->prepare("DELETE FROM attendance WHERE date = ?");
        $stmt->execute([$date]);

        // Insert new records
        $stmt = $pdo->prepare(
            "INSERT INTO attendance (student_id, date, status)
             VALUES (?, ?, ?)"
        );
        foreach ($attendances as $student_id => $status) {
            $stmt->execute([intval($student_id), $date, $status]);
        }
        $success = "Attendance for " . date('F j, Y', strtotime($date)) .
            " saved successfully!";
    }
}

// Fetch all students
$students = $pdo->query(
    "SELECT * FROM students ORDER BY fullname ASC"
)->fetchAll();

// Fetch existing attendance for selected date
$stmt = $pdo->prepare(
    "SELECT student_id, status FROM attendance WHERE date = ?"
);
$stmt->execute([$date]);
$existing = [];
foreach ($stmt->fetchAll() as $row) {
    $existing[$row['student_id']] = $row['status'];
}

// Count stats for selected date
$presentCount = count(array_filter(
    $existing,
    fn($s) => $s === 'Present'
));
$absentCount = count(array_filter(
    $existing,
    fn($s) => $s === 'Absent'
));
$lateCount = count(array_filter(
    $existing,
    fn($s) => $s === 'Late'
));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance — SMS</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="attendance.css?v=<?= filemtime(__DIR__ . '/attendance.css') ?>">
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
        <div class="page-header">
            <div>
                <div class="page-title">📅 Attendance Management</div>
                <div class="page-sub">
                    Mark attendance for
                    <?php echo date('l, F j, Y', strtotime($date)); ?>
                </div>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="success-box">✅
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error-box">⚠️
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- DATE SELECTOR -->
        <form method="GET" action="attendance.php" class="date-card">
            <div class="date-label">📆 Select Date:</div>
            <input class="date-input" type="date" name="date" value="<?php echo htmlspecialchars($date); ?>">
            <button type="submit" class="date-btn">Load</button>
            <a href="attendance.php" class="date-btn" style="background:#6b7280;">Today</a>
            <a href="attendance_report.php" class="date-btn" style="background:#166534;">📊 View Reports</a>
        </form>

        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-box stat-total">
                <div class="stat-num">
                    <?php echo count($students); ?>
                </div>
                <div class="stat-lbl">Total Students</div>
            </div>
            <div class="stat-box stat-present">
                <div class="stat-num">
                    <?php echo $presentCount; ?>
                </div>
                <div class="stat-lbl">Present</div>
            </div>
            <div class="stat-box stat-absent">
                <div class="stat-num">
                    <?php echo $absentCount; ?>
                </div>
                <div class="stat-lbl">Absent</div>
            </div>
            <div class="stat-box stat-late">
                <div class="stat-num">
                    <?php echo $lateCount; ?>
                </div>
                <div class="stat-lbl">Late</div>
            </div>
        </div>

        <?php if (count($students) > 0): ?>

            <!-- MARK ALL BAR -->
            <div class="mark-all-bar">
                <span class="mark-all-label">Mark all as:</span>
                <button type="button" class="mark-btn mark-present" onclick="markAll('Present')">
                    ✅ All Present
                </button>
                <button type="button" class="mark-btn mark-absent" onclick="markAll('Absent')">
                    ❌ All Absent
                </button>
                <button type="button" class="mark-btn mark-late" onclick="markAll('Late')">
                    ⏰ All Late
                </button>
            </div>

            <!-- ATTENDANCE FORM -->
            <form method="POST" action="attendance.php" id="attendanceForm">
                <input type="hidden" name="date" value="<?php echo htmlspecialchars($date); ?>">

                <div class="table-card">
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student</th>
                                    <th>Course</th>
                                    <th>Attendance Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $i => $s):
                                    $currentStatus = $existing[$s['id']] ?? 'Present';
                                    ?>
                                    <tr>
                                        <td>
                                            <?php echo $i + 1; ?>
                                        </td>
                                        <td>
                                            <div class="student-info">
                                                <?php if ($s['photo']): ?>
                                                    <img class="student-photo"
                                                        src="uploads/<?php echo htmlspecialchars($s['photo']); ?>" alt="">
                                                <?php else: ?>
                                                    <div class="student-avatar">👤</div>
                                                <?php endif; ?>
                                                <div>
                                                    <div class="student-name">
                                                        <?php echo htmlspecialchars($s['fullname']); ?>
                                                    </div>
                                                    <div class="student-course">
                                                        ID: #
                                                        <?php echo $s['id']; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($s['course']); ?>
                                        </td>
                                        <td>
                                            <div class="status-options">
                                                <label class="status-label present">
                                                    <input type="radio" name="attendance[<?php echo $s['id']; ?>]"
                                                        value="Present" <?php echo $currentStatus === 'Present' ? 'checked' : ''; ?>>
                                                    ✅ Present
                                                </label>
                                                <label class="status-label absent">
                                                    <input type="radio" name="attendance[<?php echo $s['id']; ?>]"
                                                        value="Absent" <?php echo $currentStatus === 'Absent' ? 'checked' : ''; ?>>
                                                    ❌ Absent
                                                </label>
                                                <label class="status-label late">
                                                    <input type="radio" name="attendance[<?php echo $s['id']; ?>]" value="Late"
                                                        <?php echo $currentStatus === 'Late' ? 'checked' : ''; ?>>
                                                    ⏰ Late
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="submit-bar">
                    <div class="submit-info">
                        Saving attendance for
                        <strong>
                            <?php echo date('F j, Y', strtotime($date)); ?>
                        </strong>
                        —
                        <?php echo count($students); ?> students
                    </div>
                    <button type="submit" class="btn-submit">
                        💾 Save Attendance
                    </button>
                </div>
            </form>

        <?php else: ?>
            <div class="table-card">
                <div class="empty-state">
                    <div class="empty-icon">🎓</div>
                    <div class="empty-title">No students found</div>
                    <p style="font-size:13px;margin-top:8px;">
                        <a href="add_student.php" style="color:#1a56a0;">Add students first</a>
                    </p>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script>
        function markAll(status) {
            const radios = document.querySelectorAll(
                'input[type="radio"][value="' + status + '"]'
            );
            radios.forEach(r => r.checked = true);
        }

    </script>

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