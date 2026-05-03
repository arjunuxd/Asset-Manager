<?php
// ============================================
// index.php - Login Page
// ============================================
// Hardcoded credentials for simplicity.
// Username: admin | Password: admin123
// ============================================

session_start(); // Start session to track login state

// Handle logout FIRST — before the already-logged-in redirect
// (otherwise the redirect fires before logout can run)
if (isset($_GET['logout'])) {
    session_unset();    // Clear all session variables
    session_destroy();  // Destroy the session
    header("Location: index.php");
    exit();
}

// If already logged in, redirect to dashboard
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}

$error = ""; // Holds error message if login fails

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs to prevent XSS
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Hardcoded credentials check
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['logged_in'] = true;
        $_SESSION['username']  = 'admin';
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password. Try admin / admin123";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Asset Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

    <div class="login-box">

        <!-- Logo / Title -->
        <div class="login-logo">
            <span class="logo-icon">📦</span>
            <h1>Asset Manager</h1>
            <p>College Mini Project</p>
        </div>

        <!-- Show error message if login failed -->
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="index.php">

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter username"
                    required
                    autocomplete="off"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                🔐 Login
            </button>

        </form>

        <p class="login-hint">Hint: admin / admin123</p>

    </div>

</body>
</html>