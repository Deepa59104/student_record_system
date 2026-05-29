<?php
// ============================================================
// FILE:        student_profile.php
// MODULE:      Student Profile Management
// DEVELOPER:   Deepa Thapa | SRS-84
// PROJECT:     Edu Team – Student Record System
// LAYER:       Presentation Layer
// DESCRIPTION: Full student profile page showing student details,
//              grade summary, and performance stats.
//              FK link: students → teachers, grade tables
// ============================================================

// MIDDLE LAYER: Session check
session_start();
if (!isset($_SESSION['student_teacher_id']) && !isset($_SESSION['student_logged_in'])) {
    header('Location: student_login.php');
    exit();
}
$is_teacher = isset($_SESSION['student_teacher_id']);

// DATA LAYER: DB connection
require_once '../db.php';

// MIDDLE LAYER: Get student ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// DATA LAYER: Fetch student + teacher name via FK
$student = null;
if ($id > 0) {
    $res = mysqli_query($conn,
        "SELECT s.*, CONCAT(t.first_name,' ',t.last_name) AS teacher_name,
                t.subject AS teacher_subject, t.email AS teacher_email
         FROM students s
         LEFT JOIN teachers t ON s.teacher_id = t.teacher_id
         WHERE s.student_id = $id LIMIT 1"
    );
    $student = $res ? mysqli_fetch_assoc($res) : null;
}

if (!$student) { header('Location: student_list.php'); exit(); }

// DATA LAYER: Fetch grades from Binu's grade table (FK: student_id)
$grades_res = mysqli_query($conn,
    "SELECT * FROM grade WHERE student_id = $id ORDER BY grade_id ASC"
);
$grades = $grades_res ? mysqli_fetch_all($grades_res, MYSQLI_ASSOC) : [];

// MIDDLE LAYER: Calculate stats
$total_grades   = count($grades);
$passed         = count(array_filter($grades, fn($g) => $g['is_passed']));
$failed         = $total_grades - $passed;
$avg_pct        = $total_grades > 0 ? round(array_sum(array_column($grades,'percentage')) / $total_grades, 1) : 0;
$avg_mid        = $total_grades > 0 ? round(array_sum(array_column($grades,'mid_term')) / $total_grades, 1) : 0;
$avg_final      = $total_grades > 0 ? round(array_sum(array_column($grades,'final_term')) / $total_grades, 1) : 0;
$pass_rate      = $total_grades > 0 ? round(($passed / $total_grades) * 100) : 0;

// Avatar
$parts    = explode(' ', $student['full_name']);
$initials = strtoupper(substr($parts[0],0,1).(isset($parts[1])?substr($parts[1],0,1):''));
$colors   = ['#7c3aed','#3b82f6','#10b981','#f59e0b','#ef4444','#ec4899','#8b5cf6','#06b6d4'];
$color    = $colors[$id % count($colors)];

function gradeLetter($p) {
    if ($p >= 85) return 'A';
    if ($p >= 70) return 'B';
    if ($p >= 55) return 'C';
    if ($p >= 40) return 'D';
    return 'F';
}
function gradeC($p) {
    if ($p >= 85) return ['bg'=>'#d1fae5','c'=>'#065f46','bar'=>'#10b981'];
    if ($p >= 70) return ['bg'=>'#dbeafe','c'=>'#1e40af','bar'=>'#3b82f6'];
    if ($p >= 55) return ['bg'=>'#fef3c7','c'=>'#92400e','bar'=>'#f59e0b'];
    return ['bg'=>'#fff1f2','c'=>'#9f1239','bar'=>'#ef4444'];
}
$overall_c = gradeC($avg_pct);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($student['full_name']) ?> – Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f3effe; min-height: 100vh; }

        .navbar { position: sticky; top: 0; z-index: 100; padding: 0 40px; height: 62px; display: flex; align-items: center; justify-content: space-between; background: #3b1f6e; }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-logo { width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .brand-text { color: #fff; font-size: 15px; font-weight: 700; }
        .nav-links { display: flex; align-items: center; gap: 20px; }
        .nav-links a { color: rgba(255,255,255,0.65); font-size: 13px; text-decoration: none; font-weight: 500; }
        .nav-links a:hover { color: #fff; }
        .nav-links a.danger { color: #f87171; }

        .content { max-width: 1000px; margin: 0 auto; padding: 32px; }

        .breadcrumb { margin-bottom: 20px; }
        .breadcrumb a { font-size: 13px; color: #7c3aed; text-decoration: none; font-weight: 500; }
        .breadcrumb a:hover { text-decoration: underline; }

        /* Hero card */
        .hero { background: #3b1f6e; border-radius: 18px; padding: 32px; margin-bottom: 20px; display: flex; align-items: center; gap: 24px; }
        .hero-avatar { width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 800; color: #fff; flex-shrink: 0; border: 3px solid rgba(255,255,255,0.3); }
        .hero-name { font-size: 24px; font-weight: 800; color: #fff; margin-bottom: 4px; }
        .hero-sub  { font-size: 13px; color: rgba(255,255,255,0.65); margin-bottom: 10px; }
        .hero-badges { display: flex; gap: 8px; flex-wrap: wrap; }
        .hero-badge { font-size: 12px; padding: 4px 12px; border-radius: 20px; font-weight: 600; background: rgba(255,255,255,0.15); color: #fff; }
        .hero-actions { margin-left: auto; display: flex; gap: 10px; }
        .btn-white { background: #fff; color: #3b1f6e; padding: 9px 18px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; font-family: inherit; }
        .btn-outline { background: rgba(255,255,255,0.15); color: #fff; padding: 9px 18px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; border: 1px solid rgba(255,255,255,0.3); }

        /* Grid */
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .grid4 { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 16px; }

        /* Card */
        .card { background: #fff; border: 1.5px solid #e2d9f3; border-radius: 16px; padding: 22px; }
        .card-title { font-size: 14px; font-weight: 700; color: #2d1657; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid #f0eaf8; }

        /* Detail rows */
        .detail-row { display: flex; justify-content: space-between; align-items: center; padding: 9px 0; border-bottom: 1px solid #f5f0fb; font-size: 13px; }
        .detail-row:last-child { border-bottom: none; }
        .detail-lbl { color: #9b8bb8; font-weight: 500; }
        .detail-val { color: #2d1657; font-weight: 600; }

        /* Stat boxes */
        .stat-box { background: #fff; border: 1.5px solid #e2d9f3; border-radius: 14px; padding: 18px; text-align: center; }
        .stat-num { font-size: 28px; font-weight: 800; margin-bottom: 4px; }
        .stat-lbl { font-size: 12px; color: #9b8bb8; font-weight: 500; }

        /* Grade cards */
        .grade-card { background: #fff; border: 1.5px solid #e2d9f3; border-radius: 14px; padding: 18px; }
        .grade-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
        .grade-course { font-size: 14px; font-weight: 700; color: #2d1657; }
        .grade-badge { padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 800; border: 1.5px solid; }
        .grade-score { font-size: 24px; font-weight: 800; color: #2d1657; margin-bottom: 4px; }
        .grade-detail { font-size: 12px; color: #9b8bb8; margin-bottom: 10px; }
        .bar-bg { height: 7px; background: #f0eaf8; border-radius: 4px; overflow: hidden; margin-bottom: 8px; }
        .bar { height: 7px; border-radius: 4px; }
        .result-pill { font-size: 12px; font-weight: 600; padding: 3px 10px; border-radius: 20px; }

        /* Overall badge */
        .overall { border-radius: 14px; padding: 18px; border: 1.5px solid; }

        .empty { text-align: center; padding: 40px; color: #c4b8e0; }

        @media (max-width: 640px) {
            .grid2, .grid4 { grid-template-columns: 1fr; }
            .hero { flex-direction: column; text-align: center; }
            .hero-actions { margin-left: 0; }
        }
    </style>
</head>
<body>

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

    <!-- Hero -->
    <div class="hero">
        <div class="hero-avatar" style="background:<?= $color ?>">
            <?= $initials ?>
        </div>
        <div>
            <div class="hero-name"><?= htmlspecialchars($student['full_name']) ?></div>
            <div class="hero-sub"><?= htmlspecialchars($student['email']) ?></div>
            <div class="hero-badges">
                <span class="hero-badge">📚 <?= htmlspecialchars($student['course']) ?></span>
                <span class="hero-badge">👤 ID #<?= $student['student_id'] ?></span>
                <?php if ($avg_pct > 0): ?>
                <span class="hero-badge" style="background:<?= $overall_c['bar'] ?>">
                    <?= gradeLetter($avg_pct) ?> Grade — <?= $avg_pct ?>%
                </span>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($is_teacher): ?>
        <div class="hero-actions">
            <a href="edit_student.php?id=<?= $id ?>" class="btn-white">✏️ Edit</a>
            <a href="../binu/grades/grade_list.php?student_id=<?= $id ?>" class="btn-outline">📊 Grades</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Stats row -->
    <div class="grid4" style="margin-bottom:16px">
        <div class="stat-box">
            <div class="stat-num" style="color:#3b1f6e"><?= $total_grades ?></div>
            <div class="stat-lbl">Total Subjects</div>
        </div>
        <div class="stat-box">
            <div class="stat-num" style="color:#10b981"><?= $passed ?></div>
            <div class="stat-lbl">Passed</div>
        </div>
        <div class="stat-box">
            <div class="stat-num" style="color:#ef4444"><?= $failed ?></div>
            <div class="stat-lbl">Failed</div>
        </div>
        <div class="overall" style="background:<?= $overall_c['bg'] ?>;border-color:<?= $overall_c['bar'] ?>">
            <div class="stat-num" style="color:<?= $overall_c['c'] ?>"><?= $avg_pct ?>%</div>
            <div class="stat-lbl" style="color:<?= $overall_c['c'] ?>">Average Score</div>
        </div>
    </div>

    <!-- Details + Teacher -->
    <div class="grid2" style="margin-bottom:16px">
        <div class="card">
            <div class="card-title">👤 Student Details</div>
            <div class="detail-row"><span class="detail-lbl">Student ID</span><span class="detail-val">#<?= $student['student_id'] ?></span></div>
            <div class="detail-row"><span class="detail-lbl">Full Name</span><span class="detail-val"><?= htmlspecialchars($student['full_name']) ?></span></div>
            <div class="detail-row"><span class="detail-lbl">Email</span><span class="detail-val"><?= htmlspecialchars($student['email']) ?></span></div>
            <div class="detail-row"><span class="detail-lbl">Course</span><span class="detail-val"><?= htmlspecialchars($student['course']) ?></span></div>
            <div class="detail-row"><span class="detail-lbl">Enrolled Date</span><span class="detail-val"><?= $student['enrolled_date'] ? date('d M Y', strtotime($student['enrolled_date'])) : '—' ?></span></div>
            <div class="detail-row"><span class="detail-lbl">Pass Rate</span><span class="detail-val"><?= $pass_rate ?>%</span></div>
        </div>
        <div class="card">
            <div class="card-title">👨‍🏫 Assigned Teacher</div>
            <?php if ($student['teacher_name']): ?>
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px">
                <div style="width:48px;height:48px;border-radius:50%;background:#3b1f6e;display:flex;align-items:center;justify-content:center;font-size:18px;color:#fff;font-weight:700;flex-shrink:0">
                    <?= strtoupper(substr($student['teacher_name'],0,1)) ?>
                </div>
                <div>
                    <div style="font-size:15px;font-weight:700;color:#2d1657"><?= htmlspecialchars($student['teacher_name']) ?></div>
                    <div style="font-size:12px;color:#9b8bb8"><?= htmlspecialchars($student['teacher_subject'] ?? 'Teacher') ?></div>
                </div>
            </div>
            <div class="detail-row"><span class="detail-lbl">Teacher ID</span><span class="detail-val">#<?= $student['teacher_id'] ?></span></div>
            <div class="detail-row"><span class="detail-lbl">Email</span><span class="detail-val"><?= htmlspecialchars($student['teacher_email'] ?? '—') ?></span></div>
            <div class="detail-row"><span class="detail-lbl">FK Link</span><span class="detail-val" style="font-size:11px;color:#9b8bb8">students.teacher_id → teachers.teacher_id</span></div>
            <?php else: ?>
            <div class="empty">No teacher assigned</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Grade cards -->
    <div class="card" style="margin-bottom:16px">
        <div class="card-title">📊 Grade Records — FK: grade.student_id → students.student_id (Binu | SRS-85)</div>
        <?php if (empty($grades)): ?>
            <div class="empty">No grades recorded yet.</div>
        <?php else: ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px">
            <?php foreach ($grades as $g):
                $c   = gradeC($g['percentage']);
                $ltr = gradeLetter($g['percentage']);
            ?>
            <div class="grade-card">
                <div class="grade-top">
                    <div class="grade-course"><?= htmlspecialchars($g['course_id']) ?></div>
                    <span class="grade-badge" style="background:<?= $c['bg'] ?>;color:<?= $c['c'] ?>;border-color:<?= $c['bar'] ?>"><?= $ltr ?></span>
                </div>
                <div class="grade-score"><?= $g['percentage'] ?>%</div>
                <div class="grade-detail">Mid: <?= $g['mid_term'] ?> &nbsp;|&nbsp; Final: <?= $g['final_term'] ?> &nbsp;|&nbsp; Total: <?= $g['total_grade'] ?></div>
                <div class="bar-bg"><div class="bar" style="width:<?= min($g['percentage'],100) ?>%;background:<?= $c['bar'] ?>"></div></div>
                <span class="result-pill" style="background:<?= $g['is_passed']?'#d1fae5':'#fff1f2' ?>;color:<?= $g['is_passed']?'#065f46':'#9f1239' ?>">
                    <?= $g['is_passed'] ? '✅ Pass' : '❌ Fail' ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Performance bar chart (CSS) -->
    <?php if (!empty($grades)): ?>
    <div class="card">
        <div class="card-title">📈 Performance Overview</div>
        <div style="display:flex;flex-direction:column;gap:12px">
            <?php foreach ($grades as $g):
                $c = gradeC($g['percentage']);
            ?>
            <div>
                <div style="display:flex;justify-content:space-between;font-size:12px;color:#9b8bb8;margin-bottom:4px">
                    <span style="font-weight:600;color:#2d1657"><?= htmlspecialchars($g['course_id']) ?></span>
                    <span><?= $g['percentage'] ?>%</span>
                </div>
                <div class="bar-bg" style="height:10px">
                    <div class="bar" style="width:<?= min($g['percentage'],100) ?>%;background:<?= $c['bar'] ?>;height:10px;transition:width 0.5s"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>
</body>
</html>