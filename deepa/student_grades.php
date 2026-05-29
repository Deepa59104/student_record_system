<?php
// ============================================================
// FILE:        student_grades.php
// MODULE:      Student Profile Management
// DEVELOPER:   Deepa Thapa | SRS-84
// PROJECT:     Edu Team – Student Record System
// LAYER:       Presentation + Middle + Data Layer
// DESCRIPTION: Shows grades for a specific student.
//              Teacher sees all grades for that student.
//              Linked via student_id FK to grades table.
// ============================================================

// MIDDLE LAYER: Start session
session_start();

// MIDDLE LAYER: Access control
if (!isset($_SESSION['student_teacher_id']) && !isset($_SESSION['student_logged_in'])) {
    header('Location: student_login.php');
    exit();
}

$is_teacher = isset($_SESSION['student_teacher_id']);

// DATA LAYER: Database connection
require_once '../db.php';

// MIDDLE LAYER: Get student ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: student_list.php');
    exit();
}

// DATA LAYER: Get student details with teacher name JOIN
$student_result = mysqli_query($conn,
    "SELECT s.*, CONCAT(t.first_name, ' ', t.last_name) AS teacher_name
     FROM students s
     LEFT JOIN teachers t ON s.teacher_id = t.teacher_id
     WHERE s.student_id = $id LIMIT 1"
);
$student = mysqli_fetch_assoc($student_result);

if (!$student) {
    header('Location: student_list.php');
    exit();
}

// DATA LAYER: Get grades from Binu's grade table — FK link via student_id
$grades_result = mysqli_query($conn,
    "SELECT g.grade_id, g.student_id, g.course_id AS subject,
            g.mid_term, g.final_term, g.total_grade, g.percentage,
            g.is_passed,
            CASE
                WHEN g.percentage >= 85 THEN 'A'
                WHEN g.percentage >= 70 THEN 'B'
                WHEN g.percentage >= 55 THEN 'C'
                WHEN g.percentage >= 40 THEN 'D'
                ELSE 'F'
            END AS grade_value,
            g.percentage AS score,
            'Current Semester' AS semester,
            NULL AS remarks
     FROM grade g
     WHERE g.student_id = $id
     ORDER BY g.course_id ASC"
);
$grades = $grades_result ? mysqli_fetch_all($grades_result, MYSQLI_ASSOC) : [];

// MIDDLE LAYER: Calculate average score
$avg_score = 0;
$total_score = 0;
if (count($grades) > 0) {
    $total_score = array_sum(array_column($grades, 'percentage'));
    $avg_score   = round($total_score / count($grades), 1);
}

// Avatar initials
$parts    = explode(' ', $student['full_name']);
$initials = strtoupper(substr($parts[0],0,1).(isset($parts[1])?substr($parts[1],0,1):''));
$avatar_colors = ['#7c3aed','#3b82f6','#10b981','#f59e0b','#ef4444','#ec4899'];
$av_color = $avatar_colors[$id % count($avatar_colors)];

// MIDDLE LAYER: Grade colour helper
function gradeColor($score) {
    if ($score >= 85) return ['bg'=>'#d1fae5','color'=>'#065f46','border'=>'#6ee7b7','bar'=>'#10b981'];
    if ($score >= 70) return ['bg'=>'#dbeafe','color'=>'#1e40af','border'=>'#93c5fd','bar'=>'#3b82f6'];
    if ($score >= 55) return ['bg'=>'#fef3c7','color'=>'#92400e','border'=>'#fcd34d','bar'=>'#f59e0b'];
    return ['bg'=>'#fff1f2','color'=>'#9f1239','border'=>'#fda4af','bar'=>'#ef4444'];
}

// Overall grade color
$avg_c = gradeColor($avg_score);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grades – Edu Team SRS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f3effe; min-height: 100vh; }

        /* ── Navbar ── */
        .navbar { position: sticky; top: 0; z-index: 100; padding: 0 40px; height: 62px; display: flex; align-items: center; justify-content: space-between; background: #3b1f6e; }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-logo { width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .brand-text { color: #fff; font-size: 15px; font-weight: 700; }
        .nav-links { display: flex; align-items: center; gap: 20px; }
        .nav-links a { color: rgba(255,255,255,0.65); font-size: 13px; text-decoration: none; font-weight: 500; transition: color 0.2s; }
        .nav-links a:hover { color: #fff; }
        .nav-links a.danger { color: #f87171; }

        /* ── Content ── */
        .content { max-width: 1000px; margin: 0 auto; padding: 36px 32px 60px; }

        /* ── Breadcrumb ── */
        .breadcrumb { margin-bottom: 24px; }
        .breadcrumb a { font-size: 13px; color: #7c3aed; text-decoration: none; font-weight: 500; }
        .breadcrumb a:hover { text-decoration: underline; }

        /* ── Profile card ── */
        .profile-card {
            background: #fff; border: 1.5px solid #3b1f6e;
            border-radius: 18px; padding: 28px 32px;
            margin-bottom: 24px;
            box-shadow: 0 4px 24px rgba(59,31,110,0.1);
        }
        .profile-header { display: flex; align-items: center; gap: 20px; margin-bottom: 24px; }
        .avatar { width: 64px; height: 64px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 800; color: #fff; }
        .profile-name { font-size: 22px; font-weight: 800; color: #2d1657; margin-bottom: 4px; }
        .profile-sub  { font-size: 13px; color: #9b8bb8; }

        /* ── Detail boxes ── */
        .detail-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 28px; }
        .detail-box { background: #f3effe; border-radius: 12px; padding: 14px 16px; }
        .detail-lbl { font-size: 11px; color: #9b8bb8; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; }
        .detail-val { font-size: 14px; font-weight: 700; color: #2d1657; }

        /* ── Average score highlight ── */
        .avg-box {
            border-radius: 12px; padding: 14px 16px;
            border: 1.5px solid;
        }

        /* ── FK note ── */
        .fk-note {
            background: #ede9f6; border: 1px solid #d8cff0;
            border-radius: 10px; padding: 10px 16px;
            font-size: 12px; color: #7c6e9a;
            margin-bottom: 20px;
        }

        /* ── Grades section ── */
        .grades-header {
            font-size: 16px; font-weight: 700; color: #2d1657;
            margin-bottom: 16px; padding-bottom: 12px;
            border-bottom: 1.5px solid #f0eaf8;
            display: flex; align-items: center; gap: 8px;
        }

        /* ── Grade cards grid ── */
        .grades-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }

        .grade-card {
            background: #fff; border: 1.5px solid #e2d9f3;
            border-radius: 14px; padding: 20px;
            box-shadow: 0 2px 8px rgba(59,31,110,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .grade-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(59,31,110,0.1); }

        .grade-card-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px; }
        .subject-name { font-size: 15px; font-weight: 700; color: #2d1657; margin-bottom: 3px; }
        .semester-name { font-size: 12px; color: #9b8bb8; }

        .grade-badge { display: inline-block; padding: 5px 14px; border-radius: 20px; font-size: 14px; font-weight: 800; border: 1.5px solid; }

        /* Score bar */
        .score-label { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
        .score-text { font-size: 22px; font-weight: 800; color: #2d1657; }
        .score-max  { font-size: 12px; color: #9b8bb8; }
        .score-bar-bg { height: 8px; background: #f0eaf8; border-radius: 4px; overflow: hidden; }
        .score-bar    { height: 8px; border-radius: 4px; transition: width 0.5s ease; }

        .remarks { margin-top: 10px; font-size: 12px; color: #9b8bb8; font-style: italic; }

        /* ── Empty state ── */
        .empty-state { text-align: center; padding: 48px; color: #c4b8e0; }
        .empty-icon  { font-size: 48px; margin-bottom: 12px; }

        @media (max-width: 600px) {
            .detail-grid { grid-template-columns: 1fr 1fr; }
            .grades-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <a class="brand" href="dashboard.php">
        <div class="brand-logo">🎓</div>
        <span class="brand-text">EduTeam</span>
    </a>
    <div class="nav-links">
        <a href="student_list.php">← Students</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="student_logout.php" class="danger">Logout</a>
    </div>
</nav>

<div class="content">

    <div class="breadcrumb">
        <a href="student_list.php">← Back to Students</a>
    </div>

    <!-- Student Profile Card -->
    <div class="profile-card">

        <div class="profile-header">
            <div class="avatar" style="background:<?= $av_color ?>">
                <?= $initials ?>
            </div>
            <div>
                <div class="profile-name"><?= htmlspecialchars($student['full_name']) ?></div>
                <div class="profile-sub">Student Profile Management — Developer: Deepa Thapa | SRS-84</div>
            </div>
        </div>

        <!-- Details -->
        <div class="detail-grid">
            <div class="detail-box">
                <div class="detail-lbl">Student ID</div>
                <div class="detail-val">#<?= $student['student_id'] ?></div>
            </div>
            <div class="detail-box">
                <div class="detail-lbl">Email</div>
                <div class="detail-val" style="font-size:13px"><?= htmlspecialchars($student['email']) ?></div>
            </div>
            <div class="detail-box">
                <div class="detail-lbl">Course</div>
                <div class="detail-val"><?= htmlspecialchars($student['course']) ?></div>
            </div>
            <div class="detail-box">
                <div class="detail-lbl">Teacher</div>
                <div class="detail-val"><?= htmlspecialchars($student['teacher_name'] ?? '—') ?></div>
            </div>
            <div class="detail-box">
                <div class="detail-lbl">Enrolled Date</div>
                <div class="detail-val"><?= $student['enrolled_date'] ? date('d M Y', strtotime($student['enrolled_date'])) : '—' ?></div>
            </div>
            <!-- Average score -->
            <div class="avg-box" style="background:<?= $avg_c['bg'] ?>;border-color:<?= $avg_c['border'] ?>">
                <div class="detail-lbl" style="color:<?= $avg_c['color'] ?>">Average Score</div>
                <div class="detail-val" style="font-size:22px;color:<?= $avg_c['color'] ?>"><?= count($grades) > 0 ? $avg_score.'%' : '—' ?></div>
            </div>
        </div>

        <!-- FK note -->
        <div class="fk-note">
            🔗 Grades linked via <strong>student_id = <?= $id ?></strong> (Foreign Key → grades table | Developer: Deepa Thapa | SRS-84)
        </div>

        <!-- Grades -->
        <div class="grades-header">
            📊 Grade Records
            <span style="font-size:12px;color:#9b8bb8;font-weight:400"><?= count($grades) ?> subject<?= count($grades) !== 1 ? 's' : '' ?></span>
        </div>

        <?php if (empty($grades)): ?>
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <p>No grades recorded yet for this student.</p>
            </div>
        <?php else: ?>
            <div class="grades-grid">
                <?php foreach ($grades as $g):
                    $c = gradeColor($g['percentage']);
                ?>
                <div class="grade-card">
                    <div class="grade-card-top">
                        <div>
                            <div class="subject-name"><?= htmlspecialchars($g['subject']) ?></div>
                            <div class="semester-name">Mid: <?= $g['mid_term'] ?> | Final: <?= $g['final_term'] ?></div>
                        </div>
                        <span class="grade-badge" style="background:<?= $c['bg'] ?>;color:<?= $c['color'] ?>;border-color:<?= $c['border'] ?>">
                            <?= htmlspecialchars($g['grade_value']) ?>
                        </span>
                    </div>
                    <div class="score-label">
                        <span class="score-text"><?= $g['percentage'] ?>%</span>
                        <span class="score-max">Total: <?= $g['total_grade'] ?></span>
                    </div>
                    <div class="score-bar-bg">
                        <div class="score-bar" style="width:<?= min($g['percentage'], 100) ?>%;background:<?= $c['bar'] ?>"></div>
                    </div>
                    <div class="remarks" style="margin-top:8px">
                        <?= $g['is_passed'] ? '✅ Pass' : '❌ Fail' ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

</div>
</body>
</html>