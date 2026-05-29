<?php
// ============================================================
// FILE:        change_password.php
// MODULE:      Student Profile Management
// DEVELOPER:   Deepa Thapa | SRS-84
// PROJECT:     Edu Team – Student Record System
// LAYER:       Presentation + Middle + Data Layer
// DESCRIPTION: Allows logged-in students to change their password
// ============================================================

// MIDDLE LAYER: Session check
session_start();
if (!isset($_SESSION['student_logged_in'])) {
    header('Location: student_login.php');
    exit();
}

// DATA LAYER: DB connection
require_once '../db.php';

$sid     = (int)$_SESSION['student_id'];
$success = '';
$error   = '';

// MIDDLE LAYER: Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_password     = trim($_POST['old_password'] ?? '');
    $new_password     = trim($_POST['new_password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    // INPUT VALIDATION
    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'All fields are required.';
    } elseif (strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters.';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New password and confirm password do not match.';
    } else {
        // DATA LAYER: Verify old password
        $hashed_old = md5($old_password);
        $res = mysqli_query($conn,
            "SELECT student_id FROM students WHERE student_id = $sid AND password = '$hashed_old' LIMIT 1"
        );
        if ($res && mysqli_num_rows($res) > 0) {
            // PASSWORD SECURITY: Hash new password with MD5
            $hashed_new = md5($new_password);
            mysqli_query($conn,
                "UPDATE students SET password = '$hashed_new' WHERE student_id = $sid"
            );
            $success = 'Password changed successfully!';
        } else {
            $error = 'Current password is incorrect.';
        }
    }
}

// Get student name
$student_res  = mysqli_query($conn, "SELECT full_name FROM students WHERE student_id = $sid LIMIT 1");
$student      = mysqli_fetch_assoc($student_res);
$student_name = $student['full_name'] ?? 'Student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password – Edu Team</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f3effe; min-height: 100vh; display: flex; flex-direction: column; }

        .navbar { height: 62px; background: #3b1f6e; display: flex; align-items: center; padding: 0 40px; justify-content: space-between; position: sticky; top: 0; z-index: 100; }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-logo { width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .brand-text { color: #fff; font-size: 15px; font-weight: 700; }
        .nav-links { display: flex; gap: 20px; align-items: center; }
        .nav-links a { color: rgba(255,255,255,0.65); font-size: 13px; text-decoration: none; font-weight: 500; }
        .nav-links a:hover { color: white; }
        .nav-links a.danger { color: #f87171; }

        .main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 24px; }

        .card {
            background: white; border-radius: 18px;
            padding: 40px; width: 100%; max-width: 460px;
            border: 1.5px solid #e2d9f3;
            box-shadow: 0 4px 24px rgba(59,31,110,0.08);
        }

        .card-icon { width: 60px; height: 60px; border-radius: 50%; background: #3b1f6e; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 20px; }
        h1 { font-size: 22px; font-weight: 800; color: #2d1657; text-align: center; margin-bottom: 4px; }
        .subtitle { font-size: 13px; color: #9b8bb8; text-align: center; margin-bottom: 28px; }

        .success-msg { background: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; text-align: center; font-weight: 600; }
        .error-msg   { background: #fff1f2; border: 1px solid #fda4af; color: #9f1239; padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; }

        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #2d1657; margin-bottom: 8px; }
        input { width: 100%; padding: 12px 14px; border: 1.5px solid #e2d9f3; border-radius: 10px; font-size: 14px; font-family: inherit; outline: none; background: #faf8ff; color: #2d1657; transition: border-color 0.2s; }
        input:focus { border-color: #3b1f6e; background: white; }

        .btn-submit { width: 100%; padding: 13px; background: #3b1f6e; color: white; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; font-family: inherit; cursor: pointer; margin-top: 8px; transition: background 0.2s; }
        .btn-submit:hover { background: #4e2b8f; }

        .back-link { display: block; text-align: center; margin-top: 16px; font-size: 13px; color: #7c3aed; text-decoration: none; font-weight: 500; }
        .back-link:hover { text-decoration: underline; }

        .hint { font-size: 11px; color: #9b8bb8; margin-top: 5px; }
    </style>
</head>
<body>

<nav class="navbar">
    <a class="brand" href="dashboard.php">
        <div class="brand-logo">🎓</div>
        <span class="brand-text">EduTeam</span>
    </a>
    <div class="nav-links">
        <a href="student_list.php">← My Profile</a>
        <a href="student_logout.php" class="danger">Logout</a>
    </div>
</nav>

<div class="main">
    <div class="card">
        <div class="card-icon">🔒</div>
        <h1>Change Password</h1>
        <p class="subtitle">Welcome, <?= htmlspecialchars($student_name) ?> — Update your password below</p>

        <?php if ($success): ?>
        <div class="success-msg">✅ <?= $success ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="error-msg">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="change_password.php">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="old_password" placeholder="Enter current password" required>
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_password" placeholder="Enter new password" required>
                <div class="hint">Minimum 6 characters</div>
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" placeholder="Re-enter new password" required>
            </div>
            <button type="submit" class="btn-submit">🔒 Change Password</button>
        </form>

        <a href="student_list.php" class="back-link">← Back to My Profile</a>
    </div>
</div>

</body>
</html>