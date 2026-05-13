<?php
// dashboard.php - Main Dashboard
// Developer: Deepa Thapa | SRS-84
// Project: Edu Team - Student Record System

session_start();

// Redirect to login if not logged in
if(!isset($_SESSION['teacher_id'])) {
    header('Location: ../isha/login.php');
    exit();
}

$teacher_name = $_SESSION['teacher_name'] ?? 'Teacher';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edu Team - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        /* Light purple page background */
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f5f4ff; min-height: 100vh; position: relative; overflow-x: hidden; }

        /* Navbar - white with subtle border */
        .navbar { position: sticky; top: 0; z-index: 100; padding: 0 40px; height: 62px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e0daf5; background: #ffffff; }

        /* Brand logo and text */
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-logo { width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #7c3aed, #a855f7); display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800; color: white; box-shadow: 0 4px 16px rgba(124,58,237,0.25); }
        .brand-text { color: #2d1f6e; font-size: 15px; font-weight: 700; letter-spacing: -0.3px; }

        /* Nav links */
        .nav-links { display: flex; align-items: center; gap: 28px; }
        .nav-links a { color: #7c6fa8; font-size: 13px; text-decoration: none; font-weight: 500; transition: color 0.2s; }
        .nav-links a:hover { color: #2d1f6e; }
        .nav-links a.active { color: #7c3aed; font-weight: 600; }

        /* Main content area */
        .content { position: relative; z-index: 1; max-width: 1100px; margin: 0 auto; padding: 60px 32px; }

        /* Page header */
        .page-header { margin-bottom: 52px; }
        .page-title { font-size: 38px; font-weight: 800; color: #2d1f6e; letter-spacing: -1px; margin-bottom: 12px; line-height: 1.2; }
        .page-title span { color: #7c3aed; }
        .page-sub { font-size: 15px; color: #9b8ec4; }

        /* Module cards grid */
        .modules-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }

        /* Individual module card */
        .module-card { background: #ffffff; border: 0.5px solid #e0daf5; border-radius: 20px; padding: 32px 24px; text-align: center; text-decoration: none; display: block; transition: all 0.3s ease; box-shadow: 0 2px 12px rgba(108,79,246,0.05); }
        .module-card:hover { background: #f0ecff; border-color: #c9bff5; transform: translateY(-6px); box-shadow: 0 16px 40px rgba(124,58,237,0.12); }

        /* Card icon */
        .card-icon { width: 68px; height: 68px; border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; font-size: 30px; transition: transform 0.3s; }
        .module-card:hover .card-icon { transform: scale(1.1); }

        /* Icon background colours - soft tints */
        .icon-t { background: #ede9ff; }
        .icon-s { background: #e0f0ff; }
        .icon-c { background: #e0f7f0; }
        .icon-g { background: #fef3e0; }
        .icon-a { background: #ffe8e8; }

        /* Card name and description */
        .card-name { font-size: 17px; font-weight: 600; color: #2d1f6e; margin-bottom: 8px; }
        .card-desc { font-size: 13px; color: #9b8ec4; margin-bottom: 16px; }

        /* Card arrow */
        .card-arrow { font-size: 18px; color: #c9bff5; transition: all 0.3s; }
        .module-card:hover .card-arrow { transform: translateX(6px); color: #7c3aed; }

        /* Bottom row for Grades and Attendance */
        .bottom-row { display: flex; justify-content: center; gap: 20px; margin-top: 20px; }
        .bottom-row .module-card { width: calc(33.333% - 10px); }
    </style>
</head>
<body>
    <nav class="navbar">
        <a class="brand" href="dashboard.php">
            <div class="brand-logo">E</div>
            <span class="brand-text">Edu Team – Student Record System</span>
        </a>
        <div class="nav-links">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="../isha/logout.php">Logout</a>
        </div>
    </nav>

    <div class="content">
        <div class="page-header">
            <h1 class="page-title">Welcome to <span>Edu Team</span></h1>
            <p class="page-sub">Select a module below to manage your records</p>
        </div>

        <div class="modules-grid">
            <a href="../sita/teacher_list.php" class="module-card">
                <div class="card-icon icon-t">👨‍🏫</div>
                <p class="card-name">Teachers</p>
                <p class="card-desc">Manage teacher records</p>
                <div class="card-arrow">→</div>
            </a>
            <a href="student_list.php" class="module-card">
                <div class="card-icon icon-s">👨‍🎓</div>
                <p class="card-name">Students</p>
                <p class="card-desc">Manage student profiles</p>
                <div class="card-arrow">→</div>
            </a>
            <a href="../isha/course_list.php" class="module-card">
                <div class="card-icon icon-c">📚</div>
                <p class="card-name">Courses</p>
                <p class="card-desc">Manage course records</p>
                <div class="card-arrow">→</div>
            </a>
        </div>

        <div class="bottom-row">
            <a href="../binu/grade_list.php" class="module-card">
                <div class="card-icon icon-g">📝</div>
                <p class="card-name">Grades</p>
                <p class="card-desc">Track student results</p>
                <div class="card-arrow">→</div>
            </a>
            <a href="../satinder/attendance_list.php" class="module-card">
                <div class="card-icon icon-a">📅</div>
                <p class="card-name">Attendance</p>
                <p class="card-desc">Monitor attendance records</p>
                <div class="card-arrow">→</div>
            </a>
        </div>
    </div>
</body>
</html>