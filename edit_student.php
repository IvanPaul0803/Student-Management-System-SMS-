<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
require_once 'db.php';

$success = '';
$error = '';

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: view_students.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim(htmlspecialchars($_POST['fullname']));
    $gender = trim(htmlspecialchars($_POST['gender']));
    $course = trim(htmlspecialchars($_POST['course']));
    $phone = trim(htmlspecialchars($_POST['phone']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);

    if (!$fullname || !$gender || !$course || !$phone) {
        $error = "All fields are required.";
    } elseif (!$email) {
        $error = "Please enter a valid email address.";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE students SET fullname=?, gender=?, course=?, email=?, phone=?
             WHERE id=?"
        );
        $stmt->execute([$fullname, $gender, $course, $email, $phone, $id]);
        $success = "Student record updated successfully!";

        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        $student = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student — SMS</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="edit_student.css?v=<?= filemtime(__DIR__ . '/edit_student.css') ?>">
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
        <div class="breadcrumb">
            <a href="view_students.php">← Back to Students</a>
        </div>
        <div class="page-title">Edit Student</div>
        <div class="page-sub">Update the information for this student record.</div>

        <div class="card">
            <div class="student-id-badge">Student ID: #<?= $student['id'] ?></div>

            <?php if ($success): ?>
                <div class="success-box">✅ <?= $success ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error-box">⚠️ <?= $error ?></div>
            <?php endif; ?>

            <form method="POST" action="edit_student.php?id=<?= $student['id'] ?>">
                <div class="form-grid">

                    <div class="form-group full">
                        <label class="form-label">Full Name</label>
                        <input class="form-input" type="text" name="fullname"
                            value="<?= htmlspecialchars($student['fullname']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Gender</label>
                        <select class="form-select" name="gender" required>
                            <option value="">Select gender</option>
                            <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                                <option value="<?= $g ?>" <?= $student['gender'] === $g ? 'selected' : '' ?>>
                                    <?= $g ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Course</label>
                        <input class="form-input" type="text" name="course"
                            value="<?= htmlspecialchars($student['course']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input class="form-input" type="email" name="email"
                            value="<?= htmlspecialchars($student['email']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input class="form-input" type="tel" name="phone"
                            value="<?= htmlspecialchars($student['phone']) ?>" required>
                    </div>

                </div>

                <div class="btn-row">
                    <button type="submit" class="btn-primary">Update Student</button>
                    <a href="view_students.php" class="btn-secondary">Cancel</a>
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