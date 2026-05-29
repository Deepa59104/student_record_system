<?php
// ============================================================
// FILE: teacher_dashboard.php
// MODULE: Grade & Result Tracking
// PROJECT: EduTeam - Student Record System
// DEVELOPER: Binu Karki
// LAYER: Presentation Layer
// DESCRIPTION: Teacher dashboard with strong validation
//              Uses Grade class for all business logic
// ============================================================

session_start();

// Security: redirect if not teacher
if (!isset($_SESSION['grade_user']) || $_SESSION['grade_role'] !== 'teacher') {
    header("Location: grade_login.php");
    exit();
}

// DATA LAYER: database connection
require_once '../../db.php';

// MIDDLE LAYER: Grade class
require_once 'Grade.php';
$gradeObj = new Grade($conn);

$success      = '';
$error        = '';
$field_errors = []; // Stores per-field validation errors

// ============================================================
// HANDLE ADD GRADE
// ============================================================
if (isset($_POST['action']) && $_POST['action'] === 'add') {

    $student_id = trim($_POST['student_id']);
    $course_id  = trim($_POST['course_id']);
    $mid_term   = trim($_POST['mid_term']);
    $final_term = trim($_POST['final_term']);

    // MIDDLE LAYER: Validate using Grade class
    $field_errors = $gradeObj->validateInput($student_id, $course_id, $mid_term, $final_term);

    if (empty($field_errors)) {
        // MIDDLE LAYER: Check for duplicate student_id + course_id before inserting
        if ($gradeObj->checkDuplicate(intval($student_id), $course_id)) {
            $error = "A grade for Student ID " . intval($student_id) . " in course " . htmlspecialchars($course_id) . " already exists. You can edit the existing record instead.";
        } else {
            // No duplicate - safe to add grade
            if ($gradeObj->addGrade(intval($student_id), $course_id, floatval($mid_term), floatval($final_term))) {
                $success = "Grade added successfully!";
            } else {
                $error = "Failed to add grade. Please try again.";
            }
        }
    } else {
        $error = "Please fix the errors below before submitting.";
    }
}

// ============================================================
// HANDLE EDIT GRADE
// ============================================================
if (isset($_POST['action']) && $_POST['action'] === 'edit') {

    $grade_id   = intval($_POST['grade_id']);
    $student_id = trim($_POST['student_id']);
    $course_id  = trim($_POST['course_id']);
    $mid_term   = trim($_POST['mid_term']);
    $final_term = trim($_POST['final_term']);

    // MIDDLE LAYER: Validate using Grade class
    $field_errors = $gradeObj->validateInput($student_id, $course_id, $mid_term, $final_term);

    if (empty($field_errors)) {
        if ($gradeObj->updateGrade($grade_id, intval($student_id), $course_id, floatval($mid_term), floatval($final_term))) {
            $success = "Grade updated successfully!";
        } else {
            $error = "Failed to update grade.";
        }
    } else {
        $error = "Please fix the errors below before submitting.";
    }
}

// ============================================================
// HANDLE DELETE GRADE
// ============================================================
if (isset($_GET['delete'])) {
    $grade_id = intval($_GET['delete']);
    if ($gradeObj->deleteGrade($grade_id)) {
        $success = "Grade deleted successfully!";
    } else {
        $error = "Failed to delete grade.";
    }
}

// Fetch data
$search        = isset($_GET['search'])        ? trim($_GET['search'])        : '';
$filter_course = isset($_GET['filter_course']) ? trim($_GET['filter_course']) : '';
$grades        = $gradeObj->getAllGrades($search, $filter_course);
$chart_data    = $gradeObj->getChartData();
$courses       = $gradeObj->getAllCourses();
// Get all students from Deepa's student table for dropdown
$students      = $gradeObj->getAllStudents();
$edit_grade    = null;

if (isset($_GET['edit'])) {
    $edit_grade = $gradeObj->getGradeById(intval($_GET['edit']));
}

// Keep old input values if validation failed
$old = $_POST;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard | EduTeam Grades</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* ============================================================
           PRESENTATION LAYER: CSS - EduTeam Purple Theme
        ============================================================ */
        :root {
            --primary:    #4a235a;
            --hover:      #6b3580;
            --bg:         #f0f0f5;
            --success:    #1e8449;
            --error:      #c0392b;
            --text:       #2c2c2c;
            --light-text: #7a7a9d;
            --border:     #e0e0ee;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); }

        /* NAVBAR */
        .navbar { background: var(--primary); padding: 15px 30px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 10px rgba(74,35,90,0.3); position: sticky; top: 0; z-index: 100; }
        .navbar-brand { color: white; font-family: 'Playfair Display', serif; font-size: 1.4rem; text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .navbar-right { display: flex; align-items: center; gap: 15px; }
        .navbar-user  { color: rgba(255,255,255,0.85); font-size: 0.9rem; }
        .btn-logout { background: rgba(255,255,255,0.15); color: white; border: 1px solid rgba(255,255,255,0.3); padding: 7px 16px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 0.85rem; cursor: pointer; text-decoration: none; transition: all 0.3s; display: flex; align-items: center; gap: 6px; }
        .btn-logout:hover { background: rgba(255,255,255,0.25); }

        .container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }

        .page-title { margin-bottom: 25px; }
        .page-title h1 { font-family: 'Playfair Display', serif; font-size: 1.9rem; color: var(--primary); }
        .page-title p  { color: var(--light-text); font-size: 0.9rem; margin-top: 4px; }

        /* ALERTS */
        .alert { padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #eafaf1; border-left: 4px solid var(--success); color: var(--success); }
        .alert-error   { background: #fdecea; border-left: 4px solid var(--error);   color: var(--error); }

        /* STATS */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .stat-card  { background: white; border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 2px 12px rgba(74,35,90,0.08); border-top: 4px solid var(--primary); }
        .stat-num   { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--primary); font-weight: 700; }
        .stat-label { font-size: 0.8rem; color: var(--light-text); margin-top: 4px; }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
        @media (max-width: 768px) { .grid-2 { grid-template-columns: 1fr; } }

        .card      { background: white; border-radius: 14px; padding: 25px; box-shadow: 0 2px 12px rgba(74,35,90,0.08); }
        .card-full { background: white; border-radius: 14px; padding: 25px; box-shadow: 0 2px 12px rgba(74,35,90,0.08); margin-bottom: 25px; }
        .card-title { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--primary); margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }

        /* FORM */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 500; color: var(--text); margin-bottom: 6px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        /* Input with validation states */
        .form-control {
            width: 100%;
            padding: 10px 13px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.3s;
            background: #fafafa;
        }
        .form-control:focus { border-color: var(--primary); background: white; }

        /* Red border when field has error */
        .form-control.is-invalid { border-color: var(--error) !important; background: #fff8f8; }

        /* Green border when field is valid */
        .form-control.is-valid { border-color: var(--success) !important; background: #f8fff9; }

        /* Error message under field */
        .field-error {
            color: var(--error);
            font-size: 0.78rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Valid message under field */
        .field-valid {
            color: var(--success);
            font-size: 0.78rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Helper text under field */
        .field-hint {
            color: var(--light-text);
            font-size: 0.75rem;
            margin-top: 4px;
        }

        /* BUTTONS */
        .btn { padding: 10px 20px; border: none; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 0.9rem; font-weight: 500; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 7px; text-decoration: none; }
        .btn-primary   { background: var(--primary); color: white; width: 100%; justify-content: center; margin-top: 5px; }
        .btn-primary:hover { background: var(--hover); box-shadow: 0 4px 15px rgba(74,35,90,0.3); }
        .btn-secondary { background: var(--bg); color: var(--text); width: 100%; justify-content: center; margin-top: 8px; }
        .btn-secondary:hover { background: #e0e0ee; }
        .btn-edit   { background: #eaf0fb; color: #2563eb; padding: 6px 12px; font-size: 0.8rem; }
        .btn-edit:hover   { background: #dce8f8; }
        .btn-delete { background: #fdecea; color: var(--error); padding: 6px 12px; font-size: 0.8rem; }
        .btn-delete:hover { background: #fbd5d2; }

        /* SEARCH BAR */
        .search-bar { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .search-bar input, .search-bar select { padding: 10px 13px; border: 2px solid var(--border); border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 0.9rem; outline: none; background: white; transition: border-color 0.3s; }
        .search-bar input:focus, .search-bar select:focus { border-color: var(--primary); }
        .search-bar input { flex: 1; min-width: 180px; }
        .btn-search { background: var(--primary); color: white; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-family: 'DM Sans', sans-serif; font-size: 0.9rem; display: flex; align-items: center; gap: 6px; transition: background 0.3s; }
        .btn-search:hover { background: var(--hover); }
        .btn-clear  { background: #f0f0f5; color: var(--text); border: none; padding: 10px 15px; border-radius: 8px; cursor: pointer; font-family: 'DM Sans', sans-serif; font-size: 0.9rem; text-decoration: none; display: flex; align-items: center; gap: 6px; }
        .btn-clear:hover { background: #e0e0ee; }

        /* TABLE */
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        thead { background: var(--primary); color: white; }
        thead th { padding: 12px 15px; text-align: left; font-weight: 500; font-size: 0.85rem; }
        tbody tr { border-bottom: 1px solid var(--border); transition: background 0.2s; }
        tbody tr:hover { background: #f7f4fa; }
        tbody td { padding: 11px 15px; }
        .badge      { padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 500; }
        .badge-pass { background: #eafaf1; color: #1e8449; }
        .badge-fail { background: #fdecea; color: var(--error); }
        .no-data    { text-align: center; padding: 30px; color: var(--light-text); }
        .chart-container { position: relative; height: 280px; }
        footer { text-align: center; padding: 20px; color: var(--light-text); font-size: 0.8rem; margin-top: 20px; }
    </style>
</head>
<body>

<!-- PRESENTATION LAYER: Navbar -->
<nav class="navbar">
    <a href="#" class="navbar-brand"><i class="fas fa-graduation-cap"></i> EduTeam — Grades</a>
    <div class="navbar-right">
        <span class="navbar-user"><i class="fas fa-chalkboard-teacher"></i> <?= htmlspecialchars($_SESSION['grade_user']) ?></span>
        <a href="grade_logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<div class="container">

    <div class="page-title">
        <h1><i class="fas fa-chart-bar" style="font-size:1.5rem; margin-right:8px;"></i>Teacher Dashboard</h1>
        <p>Manage all student grades — add, edit, delete, search and view analytics</p>
    </div>

    <!-- Alerts -->
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-num"><?= count($grades) ?></div><div class="stat-label">Records Shown</div></div>
        <div class="stat-card"><div class="stat-num"><?= $chart_data['overall_passed'] ?? 0 ?></div><div class="stat-label">Overall Passed</div></div>
        <div class="stat-card"><div class="stat-num"><?= $chart_data['overall_failed'] ?? 0 ?></div><div class="stat-label">Overall Failed</div></div>
        <div class="stat-card"><div class="stat-num"><?= count($courses) ?></div><div class="stat-label">Courses</div></div>
    </div>

    <!-- Form + Chart -->
    <div class="grid-2">

        <!-- PRESENTATION LAYER: Add/Edit Form with Validation -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-<?= $edit_grade ? 'edit' : 'plus-circle' ?>"></i>
                <?= $edit_grade ? 'Edit Grade' : 'Add New Grade' ?>
            </div>

            <form method="POST" action="" id="gradeForm" novalidate>
                <input type="hidden" name="action" value="<?= $edit_grade ? 'edit' : 'add' ?>">
                <?php if ($edit_grade): ?>
                    <input type="hidden" name="grade_id" value="<?= $edit_grade['grade_id'] ?>">
                <?php endif; ?>

                <div class="form-row">
                    <!-- Student Dropdown linked to Deepa student table -->
                    <div class="form-group">
                        <label>Select Student <span style="color:red;">*</span></label>
                        <?php if ($edit_grade): ?>
                            <input type="number" name="student_id" id="student_id"
                                   class="form-control <?= isset($field_errors['student_id']) ? 'is-invalid' : '' ?>"
                                   value="<?= $edit_grade['student_id'] ?>" min="1" max="99999" required>
                        <?php else: ?>
                            <select name="student_id" id="student_id" required
                                    class="form-control <?= isset($field_errors['student_id']) ? 'is-invalid' : '' ?>">
                                <option value="">-- Select a student --</option>
                                <?php foreach ($students as $s): ?>
                                    <option value="<?= $s['student_id'] ?>"
                                        <?= (isset($old['student_id']) && $old['student_id'] == $s['student_id']) ? 'selected' : '' ?>>
                                        <?= $s['student_id'] ?> — <?= htmlspecialchars($s['full_name']) ?> (<?= htmlspecialchars($s['course_id']) ?>)
                                    </option>
                                <?php endforeach; ?>
                                <?php if (empty($students)): ?>
                                    <option value="" disabled>No students found</option>
                                <?php endif; ?>
                            </select>
                        <?php endif; ?>
                        <?php if (isset($field_errors['student_id'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i> <?= $field_errors['student_id'] ?></div>
                        <?php else: ?>
                            <div class="field-hint">Select a student from Deepa's student list</div>
                        <?php endif; ?>
                    </div>

                    <!-- Course ID Field -->
                    <div class="form-group">
                        <label>Course ID <span style="color:red;">*</span></label>
                        <input type="text"
                               name="course_id"
                               id="course_id"
                               class="form-control <?= isset($field_errors['course_id']) ? 'is-invalid' : (isset($old['course_id']) && empty($field_errors) ? 'is-valid' : '') ?>"
                               placeholder="e.g. MATH"
                               value="<?= $edit_grade ? $edit_grade['course_id'] : (isset($old['course_id']) ? htmlspecialchars($old['course_id']) : '') ?>"
                               maxlength="20" required>
                        <?php if (isset($field_errors['course_id'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i> <?= $field_errors['course_id'] ?></div>
                        <?php else: ?>
                            <div class="field-hint">Letters and numbers only (max 20 chars)</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-row">
                    <!-- Mid Term Field -->
                    <div class="form-group">
                        <label>Mid Term <span style="color:red;">*</span></label>
                        <input type="number"
                               name="mid_term"
                               id="mid_term"
                               class="form-control <?= isset($field_errors['mid_term']) ? 'is-invalid' : (isset($old['mid_term']) && empty($field_errors) ? 'is-valid' : '') ?>"
                               placeholder="0 - 100"
                               value="<?= $edit_grade ? $edit_grade['mid_term'] : (isset($old['mid_term']) ? htmlspecialchars($old['mid_term']) : '') ?>"
                               step="0.01" min="0" max="100" required>
                        <?php if (isset($field_errors['mid_term'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i> <?= $field_errors['mid_term'] ?></div>
                        <?php else: ?>
                            <div class="field-hint">Enter marks between 0 and 100</div>
                        <?php endif; ?>
                    </div>

                    <!-- Final Term Field -->
                    <div class="form-group">
                        <label>Final Term <span style="color:red;">*</span></label>
                        <input type="number"
                               name="final_term"
                               id="final_term"
                               class="form-control <?= isset($field_errors['final_term']) ? 'is-invalid' : (isset($old['final_term']) && empty($field_errors) ? 'is-valid' : '') ?>"
                               placeholder="0 - 100"
                               value="<?= $edit_grade ? $edit_grade['final_term'] : (isset($old['final_term']) ? htmlspecialchars($old['final_term']) : '') ?>"
                               step="0.01" min="0" max="100" required>
                        <?php if (isset($field_errors['final_term'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i> <?= $field_errors['final_term'] ?></div>
                        <?php else: ?>
                            <div class="field-hint">Enter marks between 0 and 100</div>
                        <?php endif; ?>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-<?= $edit_grade ? 'save' : 'plus' ?>"></i>
                    <?= $edit_grade ? 'Update Grade' : 'Add Grade' ?>
                </button>

                <?php if ($edit_grade): ?>
                    <a href="teacher_dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel Edit
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Chart -->
        <div class="card">
            <div class="card-title"><i class="fas fa-chart-pie"></i> Pass / Fail Overview</div>
            <div class="chart-container"><canvas id="gradeChart"></canvas></div>
        </div>
    </div>

    <!-- Grade Table -->
    <div class="card-full">
        <div class="card-title"><i class="fas fa-list"></i> All Student Grades</div>

        <form method="GET" action="">
            <div class="search-bar">
                <input type="text" name="search" placeholder="Search by Student ID..." value="<?= htmlspecialchars($search) ?>">
                <select name="filter_course">
                    <option value="">All Courses</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= htmlspecialchars($c['course_id']) ?>" <?= $filter_course === $c['course_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['course_id']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-search"><i class="fas fa-search"></i> Search</button>
                <a href="teacher_dashboard.php" class="btn-clear"><i class="fas fa-times"></i> Clear</a>
            </div>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Student ID</th><th>Course</th><th>Mid Term</th>
                        <th>Final Term</th><th>Total</th><th>Percentage</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($grades)): ?>
                        <tr><td colspan="9" class="no-data"><i class="fas fa-inbox" style="font-size:2rem; display:block; margin-bottom:8px;"></i>No grades found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($grades as $i => $g): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($g['student_id']) ?></strong></td>
                                <td><?= htmlspecialchars($g['course_id']) ?></td>
                                <td><?= $g['mid_term'] ?></td>
                                <td><?= $g['final_term'] ?></td>
                                <td><?= $g['total_grade'] ?></td>
                                <td><?= $g['percentage'] ?>%</td>
                                <td><span class="badge <?= $g['is_passed'] ? 'badge-pass' : 'badge-fail' ?>"><?= $g['is_passed'] ? '✓ Pass' : '✗ Fail' ?></span></td>
                                <td>
                                    <a href="?edit=<?= $g['grade_id'] ?>" class="btn btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="?delete=<?= $g['grade_id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this grade?')"><i class="fas fa-trash"></i> Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<footer>&copy; 2026 EduTeam | Grade &amp; Result Tracking Module | Developed by Binu Karki</footer>

<!-- PRESENTATION LAYER: Chart.js + Front End Validation -->
<script>
    // ============================================================
    // PRESENTATION LAYER: Chart.js Bar Chart
    // ============================================================
    const ctx = document.getElementById('gradeChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Mid Term', 'Final Term', 'Overall'],
            datasets: [
                {
                    label: 'Passed',
                    data: [<?= $chart_data['mid_passed'] ?? 0 ?>, <?= $chart_data['final_passed'] ?? 0 ?>, <?= $chart_data['overall_passed'] ?? 0 ?>],
                    backgroundColor: '#1e8449', borderRadius: 6
                },
                {
                    label: 'Failed',
                    data: [<?= $chart_data['mid_failed'] ?? 0 ?>, <?= $chart_data['final_failed'] ?? 0 ?>, <?= $chart_data['overall_failed'] ?? 0 ?>],
                    backgroundColor: '#c0392b', borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // ============================================================
    // PRESENTATION LAYER: Front End Validation
    // Validates each field in real time as user types
    // Shows red/green border and error messages instantly
    // ============================================================

    // Validate Student ID field
    document.getElementById('student_id').addEventListener('input', function() {
        const val = parseInt(this.value);
        const hint = this.nextElementSibling;

        if (this.value === '') {
            setInvalid(this, hint, 'Student ID is required.');
        } else if (isNaN(val) || val <= 0) {
            setInvalid(this, hint, 'Student ID must be greater than 0.');
        } else if (val > 99999) {
            setInvalid(this, hint, 'Student ID must be less than 99999.');
        } else {
            setValid(this, hint, 'Student ID looks good!');
        }
    });

    // Validate Course ID field
    document.getElementById('course_id').addEventListener('input', function() {
        const val = this.value.trim();
        const hint = this.nextElementSibling;
        const pattern = /^[a-zA-Z0-9\s]+$/;

        if (val === '') {
            setInvalid(this, hint, 'Course ID is required.');
        } else if (val.length < 2) {
            setInvalid(this, hint, 'Course ID must be at least 2 characters.');
        } else if (val.length > 20) {
            setInvalid(this, hint, 'Course ID must be less than 20 characters.');
        } else if (!pattern.test(val)) {
            setInvalid(this, hint, 'Course ID must contain only letters and numbers.');
        } else {
            setValid(this, hint, 'Course ID looks good!');
        }
    });

    // Validate Mid Term field
    document.getElementById('mid_term').addEventListener('input', function() {
        const val = parseFloat(this.value);
        const hint = this.nextElementSibling;

        if (this.value === '') {
            setInvalid(this, hint, 'Mid Term mark is required.');
        } else if (isNaN(val)) {
            setInvalid(this, hint, 'Mid Term must be a number.');
        } else if (val < 0) {
            setInvalid(this, hint, 'Mid Term cannot be negative.');
        } else if (val > 100) {
            setInvalid(this, hint, 'Mid Term cannot be more than 100.');
        } else {
            setValid(this, hint, 'Mid Term mark looks good!');
        }
    });

    // Validate Final Term field
    document.getElementById('final_term').addEventListener('input', function() {
        const val = parseFloat(this.value);
        const hint = this.nextElementSibling;

        if (this.value === '') {
            setInvalid(this, hint, 'Final Term mark is required.');
        } else if (isNaN(val)) {
            setInvalid(this, hint, 'Final Term must be a number.');
        } else if (val < 0) {
            setInvalid(this, hint, 'Final Term cannot be negative.');
        } else if (val > 100) {
            setInvalid(this, hint, 'Final Term cannot be more than 100.');
        } else {
            setValid(this, hint, 'Final Term mark looks good!');
        }
    });

    // Helper: show red invalid state
    function setInvalid(input, hint, message) {
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        hint.className = 'field-error';
        hint.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + message;
    }

    // Helper: show green valid state
    function setValid(input, hint, message) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        hint.className = 'field-valid';
        hint.innerHTML = '<i class="fas fa-check-circle"></i> ' + message;
    }

    // Final form validation before submit
    document.getElementById('gradeForm').addEventListener('submit', function(e) {
        const fields = ['student_id', 'course_id', 'mid_term', 'final_term'];
        let hasError = false;

        fields.forEach(id => {
            const field = document.getElementById(id);
            if (!field.value.trim()) {
                field.dispatchEvent(new Event('input'));
                hasError = true;
            }
        });

        // Stop form if errors found
        if (hasError || document.querySelectorAll('.is-invalid').length > 0) {
            e.preventDefault();
            alert('Please fix all validation errors before submitting!');
        }
    });
</script>

</body>
</html>
