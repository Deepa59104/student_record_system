<?php
// Start the session to store login state
session_start();

// Check if the form was submitted
if($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get username and password from the form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if credentials match the hardcoded admin credentials
    if($username == 'satinder' && $password == 'sat123') {
        // Set session variable to mark user as logged in
        $_SESSION['logged_in'] = true;
        // Redirect to dashboard page after successful login
        header('Location: dashboard.php');
        exit();
    } else {
        // Show error message if credentials are wrong
        $error = "❌ Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Attendance Login</title>
<style>
/* Reset default browser styles and apply global font */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }

/* Full height purple-tinted background with vertical flex layout */
body {
    background: #f0eef6;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* Top navigation bar — dark purple */
.navbar {
    background: #4a2c6e;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
/* Brand/logo link on the left side of the navbar */
.navbar .brand {
    color: white;
    font-size: 20px;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}
/* Circular icon badge next to the brand name */
.navbar .brand span {
    background: white;
    color: #4a2c6e;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: bold;
}
/* System name label on the right side of the navbar */
.navbar .system-label { color: #ccc; font-size: 14px; }

/* Flexbox wrapper that vertically and horizontally centers the login card */
.page-center {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
}

/* Circular graduation cap avatar above the login heading */
.avatar {
    background: #4a2c6e;
    color: white;
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    margin-bottom: 20px;
}

/* Main heading and subtitle above the login card */
.page-title { font-size: 28px; font-weight: bold; color: #2d2d2d; margin-bottom: 6px; }
.page-subtitle { color: #888; font-size: 14px; margin-bottom: 30px; }

/* White rounded card that wraps the login form */
.card {
    background: white;
    border-radius: 12px;
    padding: 35px 40px;
    width: 100%;
    max-width: 430px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
}

/* Bold label above each input field */
label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #444;
    margin-bottom: 6px;
    margin-top: 18px;
}
/* Remove top margin from the very first label */
label:first-of-type { margin-top: 0; }

/* Relative wrapper to position the icon inside the input */
.input-wrap { position: relative; }
/* Emoji icon absolutely positioned on the left inside the input */
.input-wrap .icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #aaa;
    font-size: 15px;
}
/* Input field with left padding to make room for the icon */
.input-wrap input {
    width: 100%;
    padding: 11px 12px 11px 36px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    color: #333;
    outline: none;
    transition: border 0.2s;
}
/* Purple border highlight when the input is focused */
.input-wrap input:focus { border-color: #4a2c6e; }

/* Full-width purple sign-in button */
.btn-login {
    width: 100%;
    margin-top: 24px;
    padding: 12px;
    background: #4a2c6e;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
/* Darker purple on hover for visual feedback */
.btn-login:hover { background: #3a1f58; }

/* Red-tinted error message box shown on failed login */
.error {
    background: #ffe5e5;
    color: #c0392b;
    border: 1px solid #f5c6cb;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 13px;
    margin-bottom: 16px;
    text-align: center;
}

/* Light purple hint box showing demo credentials at the bottom of the card */
.hint {
    margin-top: 20px;
    background: #f5f3fb;
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 12px;
    color: #666;
    line-height: 1.8;
}
.hint strong { color: #4a2c6e; }
</style>
</head>
<body>

<!-- Top navigation bar with brand logo and system label -->
<nav class="navbar">
    <a class="brand" href="#">
        <span>🎓</span> EduTeam
    </a>
    <span class="system-label">Student Record System</span>
</nav>

<!-- Centered login form section -->
<div class="page-center">
    <!-- Circular avatar icon above the heading -->
    <div class="avatar">🎓</div>
    <div class="page-title">Attendance Portal</div>
    <div class="page-subtitle">Sign in to access your attendance dashboard</div>

    <div class="card">
        <!-- Show error message if login failed on previous submission -->
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

        <!-- Login form — submits to the same page via POST -->
        <form method="POST">
            <label>Username</label>
            <!-- Username input with user icon inside the field -->
            <div class="input-wrap">
                <span class="icon">👤</span>
                <input type="text" name="username" placeholder="Enter your username" required>
            </div>

            <label>Password</label>
            <!-- Password input with lock icon inside the field -->
            <div class="input-wrap">
                <span class="icon">🔒</span>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

            <!-- Submit button to sign in -->
            <button type="submit" class="btn-login">➜ &nbsp;Sign In</button>
        </form>

        <!-- Demo credentials hint shown below the form for testing purposes -->
        <div class="hint">
            ℹ️ &nbsp;<strong>Credentials:</strong><br>
            Username: <strong>satinder</strong> &nbsp;/&nbsp; Password: <strong>sat123</strong>
        </div>
    </div>
</div>

</body>
</html>