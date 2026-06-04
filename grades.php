<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
require_once 'db.php';

$success = '';
$error = '';

// Handle add grade
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])
    && $_POST['action'] === 'add'
) {
    $student_id = intval($_POST['student_id']);
    $subject = trim(htmlspecialchars($_POST['subject']));
    $grade = floatval($_POST['grade']);
    $semester = trim(htmlspecialchars($_POST['semester']));

    if (!$student_id || !$subject || !$semester) {
        $error = "All fields are required.";
    } elseif ($grade < 0 || $grade > 100) {
        $error = "Grade must be between 0 and 100.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO grades (student_id, subject, grade, semester)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$student_id, $subject, $grade, $semester]);
        $success = "Grade added successfully!";
    }
}

// Handle delete grade
if (isset($_GET['delete_grade'])) {
    $grade_id = intval($_GET['delete_grade']);
    $stmt = $pdo->prepare("DELETE FROM grades WHERE id = ?");
    $stmt->execute([$grade_id]);
    header("Location: grades.php");
    exit;
}

// Fetch all students
$students = $pdo->query(
    "SELECT * FROM students ORDER BY fullname ASC"
)->fetchAll();

// Fetch selected student
$selected_id = intval($_GET['student_id'] ?? 0);
$selected_student = null;
$student_grades = [];
$gpa = 0;

if ($selected_id) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$selected_id]);
    $selected_student = $stmt->fetch();

    $stmt = $pdo->prepare(
        "SELECT * FROM grades WHERE student_id = ?
         ORDER BY semester ASC, subject ASC"
    );
    $stmt->execute([$selected_id]);
    $student_grades = $stmt->fetchAll();

    // Calculate GPA on 5.0 scale
    if (count($student_grades) > 0) {
        $total = array_sum(array_column($student_grades, 'grade'));
        $avg = $total / count($student_grades);
        // Convert percentage to 5.0 scale
        if ($avg >= 70)
            $gpa = 5.0;
        elseif ($avg >= 60)
            $gpa = 4.5;
        elseif ($avg >= 50)
            $gpa = 4.0;
        elseif ($avg >= 40)
            $gpa = 3.0;
        elseif ($avg >= 30)
            $gpa = 2.0;
        else
            $gpa = 1.0;
    }
}

// Grade to letter function
function gradeToLetter($grade)
{
    if ($grade >= 70)
        return ['A', 'badge-a'];
    elseif ($grade >= 60)
        return ['B+', 'badge-bplus'];
    elseif ($grade >= 50)
        return ['B', 'badge-b'];
    elseif ($grade >= 40)
        return ['C', 'badge-c'];
    else
        return ['F', 'badge-f'];
}

// GPA color
function gpaColor($gpa)
{
    if ($gpa >= 3.5)
        return '#166534';
    elseif ($gpa >= 2.0)
        return '#92400e';
    else
        return '#991b1b';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades &amp; GPA — SMS</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="grades.css?v=<?= filemtime(__DIR__ . '/grades.css') ?>">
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
        <div class="page-title">📊 Grades &amp; GPA</div>
        <div class="page-sub">
            Add subject grades and view GPA for each student.
        </div>

        <!-- STUDENT SELECTOR -->
        <form method="GET" action="grades.php" class="selector-card">
            <div class="selector-label">👤 Select Student:</div>
            <select class="selector-select" name="student_id">
                <option value="">-- Choose a student --</option>
                <?php foreach ($students as $s): ?>
                    <option value="<?php echo $s['id']; ?>" <?php echo $selected_id == $s['id'] ? 'selected' : ''; ?>>
                        #<?php echo $s['id']; ?> —
                        <?php echo htmlspecialchars($s['fullname']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="selector-btn">View Grades</button>
        </form>

        <?php if ($selected_student): ?>

            <?php if ($success): ?>
                <div class="success-box">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="error-box">⚠️ <?php echo $error; ?></div>
            <?php endif; ?>

            <div class="two-col">

                <!-- LEFT: GPA CARD -->
                <div>
                    <div class="gpa-card">
                        <div class="gpa-card-title">Student GPA</div>

                        <div class="student-profile">
                            <?php if ($selected_student['photo']): ?>
                                <img class="profile-photo"
                                    src="uploads/<?php echo htmlspecialchars($selected_student['photo']); ?>" alt="">
                            <?php else: ?>
                                <div class="profile-avatar">👤</div>
                            <?php endif; ?>
                            <div>
                                <div class="profile-name">
                                    <?php echo htmlspecialchars($selected_student['fullname']); ?>
                                </div>
                                <div class="profile-course">
                                    <?php echo htmlspecialchars($selected_student['course']); ?>
                                </div>
                            </div>
                        </div>

                        <div class="gpa-display">
                            <div class="gpa-number" style="color:<?php echo gpaColor($gpa); ?>">
                                <?php echo number_format($gpa, 1); ?>
                            </div>
                            <div class="gpa-label">GPA out of 4.0</div>
                            <div class="gpa-bar">
                                <div class="gpa-fill" style="width:<?php echo ($gpa / 4) * 100; ?>%;
                                           background:<?php echo gpaColor($gpa); ?>;">
                                </div>
                            </div>
                        </div>

                        <div class="mini-stats">
                            <div class="mini-stat">
                                <div class="mini-stat-num"><?php echo count($student_grades); ?></div>
                                <div class="mini-stat-lbl">Subjects</div>
                            </div>
                            <div class="mini-stat">
                                <div class="mini-stat-num">
                                    <?php
                                    if (count($student_grades) > 0) {
                                        $avg = array_sum(array_column($student_grades, 'grade')) / count($student_grades);
                                        echo number_format($avg, 1) . '%';
                                    } else {
                                        echo 'N/A';
                                    }
                                    ?>
                                </div>
                                <div class="mini-stat-lbl">Avg Score</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: ADD GRADE FORM -->
                <div>
                    <div class="add-grade-card">
                        <div class="card-title">➕ Add Grade</div>
                        <form method="POST" action="grades.php?student_id=<?php echo $selected_id; ?>">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="student_id" value="<?php echo $selected_id; ?>">

                            <div class="form-group">
                                <label class="form-label">Subject</label>
                                <input class="form-input" type="text" name="subject" placeholder="e.g. Mathematics"
                                    required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Grade (%)</label>
                                <input class="form-input" type="number" name="grade" min="0" max="100" step="0.1"
                                    placeholder="0 – 100" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Semester</label>
                                <select class="form-select" name="semester" required>
                                    <option value="">-- Select Semester --</option>
                                    <option value="Semester 1">Semester 1</option>
                                    <option value="Semester 2">Semester 2</option>
                                    <option value="Semester 3">Semester 3</option>
                                    <option value="Semester 4">Semester 4</option>
                                    <option value="Semester 5">Semester 5</option>
                                    <option value="Semester 6">Semester 6</option>
                                </select>
                            </div>

                            <button type="submit" class="btn-add">💾 Save Grade</button>
                        </form>
                    </div>
                </div>

            </div><!-- /.two-col -->

            <!-- GRADES TABLE -->
            <div class="grades-table-card">
                <div class="grades-table-header">
                    📋 Grade Records —
                    <?php echo htmlspecialchars($selected_student['fullname']); ?>
                </div>
                <?php if (count($student_grades) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Semester</th>
                                <th>Score</th>
                                <th>Letter</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($student_grades as $g):
                                [$letter, $badgeClass] = gradeToLetter($g['grade']);
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($g['subject']); ?></td>
                                    <td><?php echo htmlspecialchars($g['semester']); ?></td>
                                    <td><?php echo number_format($g['grade'], 1); ?>%</td>
                                    <td>
                                        <span class="badge <?php echo $badgeClass; ?>">
                                            <?php echo $letter; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a class="btn-del"
                                            href="grades.php?student_id=<?php echo $selected_id; ?>&delete_grade=<?php echo $g['id']; ?>"
                                            onclick="return confirm('Delete this grade?')">
                                            🗑️ Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div style="font-size:40px;margin-bottom:10px;">📝</div>
                        <div>No grades recorded yet. Add one above.</div>
                    </div>
                <?php endif; ?>
            </div><!-- /.grades-table-card -->

        <?php endif; ?>

    </div><!-- /.container -->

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