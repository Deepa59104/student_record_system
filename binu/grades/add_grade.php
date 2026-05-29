<?php
// ============================================================
// FILE: add_grade.php
// MODULE: Grade & Result Tracking
// PROJECT: EduTeam - Student Record System
// DEVELOPER: Binu Karki
// LAYER: Middle Layer + Presentation Layer
// DESCRIPTION: Add new grade form for teacher
//              Validates input and inserts into grade table
// ============================================================

// MIDDLE LAYER: Start session to access teacher login data
session_start();

// DATA LAYER: Include shared database connection file
include '../../db.php';

// MIDDLE LAYER: Redirect to login if teacher not logged in
if(!isset($_SESSION['teacher_id'])) {
    header('Location: ../../isha/login.php');
    exit();
}

// MIDDLE LAYER: Array to store validation error messages
$errors = [];

// ============================================================
// MIDDLE LAYER: Handle Form Submission
// Validates all inputs before inserting into database
// ============================================================
if($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Sanitize inputs by removing whitespace
    $student_id = trim($_POST['student_id']);
    $teacher_id = $_SESSION['teacher_id']; // Get teacher ID from session
    $subject    = trim($_POST['subject']);
    $grade      = trim($_POST['grade']);
    $remarks    = trim($_POST['remarks']);

    // MIDDLE LAYER: Validate - check required fields are not empty
    if($student_id == '') $errors[] = 'Student ID is required.';
    if($subject == '')    $errors[] = 'Subject is required.';
    if($grade == '')      $errors[] = 'Grade is required.';

    // DATA LAYER: Only insert if no validation errors
    if(empty($errors)) {

        // DATA LAYER: SQL query to insert new grade record
        $query = "INSERT INTO grade (student_id, teacher_id, subject, grade, remarks) 
                  VALUES ('$student_id', '$teacher_id', '$subject', '$grade', '$remarks')";

        // Execute query and redirect on success
        if($conn->query($query)) {
            header('Location: grade_list.php?success=Grade added successfully!');
            exit();
        } else {
            $errors[] = 'Failed to add grade.';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edu Team - Add Grade</title>

    <!-- PRESENTATION LAYER: CSS Styles - EduTeam Purple Theme -->
    <style>
        /* Reset browser default styles */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        /* Page background */
        body { font-family: Arial, sans-serif; background: #f0f0f5; }

        /* Purple navbar - EduTeam brand colour */
        .navbar { background: #4a235a; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .navbar-left { color: white; font-size: 16px; font-weight: 500; }
        .navbar-right { display: flex; align-items: center; gap: 20px; }
        .navbar-right a { color: #ddd; font-size: 13px; text-decoration: none; }

        /* Main content area */
        .content { padding: 24px; max-width: 600px; }
        .page-title { font-size: 20px; font-weight: 500; color: #333; margin-bottom: 20px; }

        /* White form card */
        .card { background: white; border: 1px solid #eee; border-radius: 12px; padding: 24px; }

        /* Form labels */
        label { display: block; font-size: 13px; font-weight: 500; color: #333; margin-bottom: 6px; }

        /* Form inputs */
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 13px; margin-bottom: 16px; outline: none; }

        /* Purple focus border on inputs */
        input:focus, select:focus, textarea:focus { border-color: #4a235a; }

        /* Button row */
        .btn-row { display: flex; gap: 10px; }

        /* Purple save button */
        .save-btn { background: #4a235a; color: white; padding: 10px 24px; border: none; border-radius: 8px; font-size: 13px; cursor: pointer; }

        /* Grey cancel button */
        .cancel-btn { background: #f5f5f5; color: #333; padding: 10px 24px; border: none; border-radius: 8px; font-size: 13px; cursor: pointer; text-decoration: none; }

        /* Red error message box */
        .error { background: #fce4ec; color: #c62828; padding: 10px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }

        /* Developer footer */
        .developer { text-align: center; margin-top: 24px; font-size: 12px; color: #bbb; }
    </style>
</head>
<body>

    <!-- PRESENTATION LAYER: Navbar with links to all modules -->
    <div class="navbar">
        <span class="navbar-left">Edu Team - Student Record System</span>
        <div class="navbar-right">
            <a href="../../sita/dashboard.php">Dashboard</a>
            <a href="../../sita/teacher_list.php">Teachers</a>
            <a href="../../deepa/student_list.php">Students</a>
            <a href="../../isha/course_list.php">Courses</a>
            <a href="grade_list.php">Grades</a>
            <a href="../../satinder/attendance_list.php">Attendance</a>
            <a href="../../isha/logout.php">Logout</a>
        </div>
    </div>

    <div class="content">
        <p class="page-title">Add New Grade</p>

        <!-- PRESENTATION LAYER: Show validation error messages if any -->
        <?php if(!empty($errors)) { foreach($errors as $error) { echo '<div class="error">' . $error . '</div>'; } } ?>

        <!-- PRESENTATION LAYER: Add Grade Form -->
        <div class="card">
            <!-- POST method sends data securely to same page -->
            <form method="POST">

                <!-- Student ID input field -->
                <label>Student ID:</label>
                <input type="number" name="student_id" placeholder="Enter student ID" value="<?php echo isset($_POST['student_id']) ? $_POST['student_id'] : ''; ?>">

                <!-- Subject input field -->
                <label>Subject:</label>
                <input type="text" name="subject" placeholder="e.g. Mathematics" value="<?php echo isset($_POST['subject']) ? $_POST['subject'] : ''; ?>">

                <!-- Grade dropdown selection -->
                <label>Grade:</label>
                <select name="grade">
                    <option value="">Select Grade</option>
                    <option value="A+" <?php echo (isset($_POST['grade']) && $_POST['grade']=='A+') ? 'selected' : ''; ?>>A+</option>
                    <option value="A" <?php echo (isset($_POST['grade']) && $_POST['grade']=='A') ? 'selected' : ''; ?>>A</option>
                    <option value="B+" <?php echo (isset($_POST['grade']) && $_POST['grade']=='B+') ? 'selected' : ''; ?>>B+</option>
                    <option value="B" <?php echo (isset($_POST['grade']) && $_POST['grade']=='B') ? 'selected' : ''; ?>>B</option>
                    <option value="C+" <?php echo (isset($_POST['grade']) && $_POST['grade']=='C+') ? 'selected' : ''; ?>>C+</option>
                    <option value="C" <?php echo (isset($_POST['grade']) && $_POST['grade']=='C') ? 'selected' : ''; ?>>C</option>
                    <option value="D" <?php echo (isset($_POST['grade']) && $_POST['grade']=='D') ? 'selected' : ''; ?>>D</option>
                    <option value="F" <?php echo (isset($_POST['grade']) && $_POST['grade']=='F') ? 'selected' : ''; ?>>F</option>
                </select>

                <!-- Remarks textarea -->
                <label>Remarks:</label>
                <textarea name="remarks" placeholder="Enter remarks..." rows="3"><?php echo isset($_POST['remarks']) ? $_POST['remarks'] : ''; ?></textarea>

                <!-- Form action buttons -->
                <div class="btn-row">
                    <button type="submit" class="save-btn">Save Grade</button>
                    <a href="grade_list.php" class="cancel-btn">Cancel</a>
                </div>
            </form>
        </div>

        <!-- Developer credit -->
        <p class="developer">Developer: Binu | EduTeam</p>
    </div>
</body>
</html>
