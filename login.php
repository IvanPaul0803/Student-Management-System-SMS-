<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(htmlspecialchars($_POST['username']));
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Student Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="login_style.css?v=<?= filemtime(__DIR__ . '/login_style.css') ?>">
</head>

<body>
    <div class="login-card">
        <div class="login-logo">🎓</div>
        <div class="login-title">Student Management System</div>
        <div class="login-sub">Sign in to your admin account</div>

        <?php if ($error): ?>
            <div class="error-box">⚠️ <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="field-wrap">
                <label class="field-label">Username</label>
                <input class="field-input" type="text" name="username" placeholder="Enter your username" required>
            </div>
            <div class="field-wrap">
                <label class="field-label">Password</label>
                <input class="field-input" type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="login-btn">Sign in →</button>
        </form>

        <div class="footer-note">Student Management System © 2026</div>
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