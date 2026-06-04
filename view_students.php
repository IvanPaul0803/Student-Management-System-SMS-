<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
require_once 'db.php';

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare(
        "SELECT * FROM students WHERE fullname LIKE ? OR id = ? ORDER BY id DESC"
    );
    $stmt->execute(['%' . $search . '%', intval($search)]);
} else {
    $stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
}

$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students — SMS</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="view_students.css?v=<?= filemtime(__DIR__ . '/view_students.css') ?>">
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
                <div class="page-title">
                    All Students
                    <span class="count-badge"><?= count($students) ?> records</span>
                </div>
                <div class="page-sub">View, search, edit or delete student records.</div>
            </div>
            <div style="display:flex; gap:10px; align-items:center;">
                <a href="generate_pdf.php" style="background:#166534;color:#fff;padding:10px 20px;
              border-radius:8px;text-decoration:none;font-size:13px;
              font-weight:500; display:inline-flex; align-items:center; gap:6px;">
                    📄 Download PDF
                </a>
                <a href="add_student.php" class="add-btn">+ Add New Student</a>
            </div>
        </div>

        <!-- SEARCH FORM -->
        <form method="GET" action="view_students.php" class="search-wrap">
            <input class="search-input" type="text" name="search" placeholder="Search by name or student ID..."
                value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="search-btn">Search</button>
            <?php if ($search): ?>
                <a href="view_students.php" class="clear-btn">Clear</a>
            <?php endif; ?>
        </form>

        <?php if ($search): ?>
            <div class="search-info">
                Showing results for: <span>"<?= htmlspecialchars($search) ?>"</span>
            </div>
        <?php endif; ?>

        <!-- TABLE -->
        <div class="table-card">
            <div class="table-wrap">
                <?php if (count($students) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Gender</th>
                                <th>Course</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $s): ?>
                                <tr>
                                    <td>
                                        <?php if ($s['photo']): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($s['photo']); ?>"
                                                style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid #1a56a0;">
                                        <?php else: ?>
                                            <div
                                                style="width:40px;height:40px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:18px;">
                                                👤</div>
                                        <?php endif; ?>
                                    </td>
                                    <td>#<?= htmlspecialchars($s['id']) ?></td>
                                    <td><strong><?= htmlspecialchars($s['fullname']) ?></strong></td>
                                    <td>
                                        <?php
                                        $g = htmlspecialchars($s['gender']);
                                        $bc = $g === 'Male' ? 'badge-male' : ($g === 'Female' ? 'badge-female' : 'badge-other');
                                        ?>
                                        <span class="badge <?= $bc ?>"><?= $g ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($s['course']) ?></td>
                                    <td><?= htmlspecialchars($s['email']) ?></td>
                                    <td><?= htmlspecialchars($s['phone']) ?></td>
                                    <td>
                                        <div class="action-wrap">
                                            <a class="btn-edit" href="edit_student.php?id=<?= $s['id'] ?>">✏️ Edit</a>
                                            <a class="btn-delete" href="delete_student.php?id=<?= $s['id'] ?>">🗑️ Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">🎓</div>
                        <div class="empty-title">No students found</div>
                        <div class="empty-sub">
                            <?= $search ? "No results for \"" . htmlspecialchars($search) . "\". Try a different search." : "No students have been added yet." ?>
                        </div>
                        <?php if (!$search): ?>
                            <a href="add_student.php" class="empty-btn">+ Add First Student</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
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