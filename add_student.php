<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
require_once 'db.php';
require_once 'mailer.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim(htmlspecialchars($_POST['fullname']));
    $gender = trim(htmlspecialchars($_POST['gender']));
    $course = trim(htmlspecialchars($_POST['course']));
    $phone = trim(htmlspecialchars($_POST['phone']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $photo = NULL;

    if (!$fullname || !$gender || !$course || !$phone) {
        $error = "All fields are required.";
    } elseif (!$email) {
        $error = "Please enter a valid email address.";
    } else {
        // Handle photo upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $maxSize = 2 * 1024 * 1024; // 2MB
            $fileExt = strtolower(
                pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION)
            );
            $fileSize = $_FILES['photo']['size'];
            $checkImage = getimagesize($_FILES['photo']['tmp_name']);

            if (!in_array($fileExt, $allowed)) {
                $error = "Only JPG, JPEG, PNG and GIF files are allowed.";
            } elseif ($fileSize > $maxSize) {
                $error = "Photo must be smaller than 2MB.";
            } elseif (!$checkImage) {
                $error = "Uploaded file is not a valid image.";
            } else {
                $filename = uniqid('student_') . '.' . $fileExt;
                move_uploaded_file(
                    $_FILES['photo']['tmp_name'],
                    "uploads/" . $filename
                );
                $photo = $filename;
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare(
                "INSERT INTO students
                 (fullname, gender, course, email, phone, photo)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $fullname,
                $gender,
                $course,
                $email,
                $phone,
                $photo
            ]);
            $success = "Student '$fullname' has been added successfully!";
            sendWelcomeEmail($fullname, $email, $_POST['course']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student — SMS</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="add_student.css?v=<?= filemtime(__DIR__ . '/add_student.css') ?>">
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
        <div class="page-title">Add New Student</div>
        <div class="page-sub">Fill in the form below to register a new student.</div>

        <div class="card">
            <?php if ($success): ?>
                <div class="success-box">✅ <?= $success ?></div><?php endif; ?>
            <?php if ($error): ?>
                <div class="error-box">⚠️ <?= $error ?></div><?php endif; ?>

            <form method="POST" action="add_student.php" enctype="multipart/form-data">
                <div class="form-grid">

                    <div class="form-group full">
                        <label class="form-label">Full Name</label>
                        <input class="form-input" type="text" name="fullname" placeholder="e.g. John Mwangi" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Gender</label>
                        <select class="form-select" name="gender" required>
                            <option value="">Select gender</option>
                            <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                                <option value="<?= $g ?>"><?= $g ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Course</label>
                        <input class="form-input" type="text" name="course" placeholder="e.g. Computer Science"
                            required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input class="form-input" type="email" name="email" placeholder="e.g. john@email.com" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input class="form-input" type="tel" name="phone" placeholder="e.g. 0712345678" required>
                    </div>

                    <div class="form-group full">
                        <label class="form-label">
                            Profile Photo <span>(optional — max 2MB)</span>
                        </label>
                        <div class="photo-upload-area" id="uploadArea">
                            <input type="file" name="photo" accept="image/*" id="photoInput">
                            <img class="photo-preview" id="photoPreview" src="" alt="Preview">
                            <div class="upload-icon" id="uploadIcon">📷</div>
                            <div class="upload-text" id="uploadText">
                                <strong>Click to upload</strong> or drag and drop
                            </div>
                            <div class="upload-hint">JPG, PNG or GIF up to 2MB</div>
                        </div>
                    </div>

                </div>

                <div class="btn-row">
                    <button type="submit" class="btn-primary">
                        Add Student
                    </button>
                    <a href="dashboard.php" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('photoInput').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                const preview = document.getElementById('photoPreview');
                preview.src = ev.target.result;
                preview.style.display = 'block';
                document.getElementById('uploadIcon').style.display = 'none';
                document.getElementById('uploadText').textContent = file.name;
            };
            reader.readAsDataURL(file);
        });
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