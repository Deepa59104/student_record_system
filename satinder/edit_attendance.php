<?php
// Start session and check if user is logged in
session_start();
if(!isset($_SESSION['logged_in'])) {
    // Redirect to login page if the user is not authenticated
    header('Location: login.php');
    exit();
}

// Connect to the database
include '../db.php';

// Get the attendance ID from the URL and cast to integer for safety
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Redirect back to the list if no valid ID was provided in the URL
if($id === 0) {
    header('Location: attendance_list.php');
    exit();
}

// Fetch the existing attendance record along with the linked student and teacher info
// LEFT JOIN on teachers so the record still loads even if teacher_id is missing or 0
$record = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT a.*, s.student_name, s.course, t.teacher_name
     FROM attendance a
     JOIN students s ON a.student_id = s.student_id
     LEFT JOIN teachers t ON a.teacher_id = t.teacher_id
     WHERE a.attendance_id = '$id'"));

// If no matching record was found, redirect back to the attendance list
if(!$record) {
    header('Location: attendance_list.php');
    exit();
}

// Check if the edit form was submitted
if($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get updated values from the form and sanitize where needed
    $student_name    = mysqli_real_escape_string($conn, $_POST['student_name']);
    $course          = mysqli_real_escape_string($conn, $_POST['course']);
    $teacher_id      = $_POST['teacher_id'];
    $attendance_date = $_POST['attendance_date'];
    $status          = $_POST['status'];

    // Update the student's name and course in the students table
    mysqli_query($conn,
        "UPDATE students SET student_name='$student_name', course='$course'
         WHERE student_id='{$record['student_id']}'");

    // Update the attendance record with the new teacher, date, and status
    $sql = "UPDATE attendance
            SET teacher_id='$teacher_id', attendance_date='$attendance_date', status='$status'
            WHERE attendance_id='$id'";

    if(mysqli_query($conn, $sql)) {
        $success = "✅ Updated successfully!";
        // Re-fetch the updated record so the form reflects the newly saved values
        // LEFT JOIN used again for the same reason as above
        $record = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT a.*, s.student_name, s.course, t.teacher_name
             FROM attendance a
             JOIN students s ON a.student_id = s.student_id
             LEFT JOIN teachers t ON a.teacher_id = t.teacher_id
             WHERE a.attendance_id = '$id'"));
    } else {
        // Show the database error message if the update query failed
        $error = "❌ Error: " . mysqli_error($conn);
    }
}

// Fetch all teachers from the database to populate the teacher dropdown
$teachers = mysqli_query($conn, "SELECT * FROM teachers ORDER BY teacher_name");
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Attendance</title>
<style>
/* Reset default browser styles and apply global font */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
body { background: #f4f6f9; padding: 30px; }

/* Centered white card container for the edit form */
.container {
    max-width: 500px; margin: auto; background: white;
    padding: 30px; border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
/* Page heading */
h2 { margin-bottom: 20px; color: #333; text-align: center; }
/* Bold label above each input field */
label { font-weight: bold; display: block; margin-bottom: 5px; color: #555; }
/* Uniform styling for all inputs and dropdowns */
select, input {
    width: 100%; padding: 10px; margin-bottom: 15px;
    border: 1px solid #ccc; border-radius: 5px; font-size: 14px;
}

/* Blue update/save button */
.btn-save {
    background: #007bff; color: white; padding: 10px 20px;
    border: none; border-radius: 5px; cursor: pointer;
    font-size: 15px; width: 100%;
}
/* Darker blue on hover for visual feedback */
.btn-save:hover { background: #0056b3; }

/* Red cancel link centered below the button */
.btn-cancel { display: block; text-align: center; margin-top: 10px; color: #dc3545; text-decoration: none; }

/* Success message displayed in green after a successful update */
.success { color: green; text-align: center; margin-bottom: 10px; font-weight: bold; }
/* Error message displayed in red if the update query fails */
.error   { color: red;   text-align: center; margin-bottom: 10px; font-weight: bold; }
</style>
</head>
<body>
<div class="container">
    <h2>✏️ Edit Attendance</h2>

    <!-- Show success or error message if set after form submission -->
    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if(isset($error))   echo "<p class='error'>$error</p>"; ?>

    <!-- Edit form pre-filled with existing data — submits via POST to the same page -->
    <form method="POST">

        <!-- Student name input pre-filled with the current value -->
        <label>Student Name:</label>
        <input type="text" name="student_name"
               value="<?= htmlspecialchars($record['student_name']) ?>" required>

        <!-- Course input — shows empty string instead of 'N/A' for better UX -->
        <label>Enrolled Course:</label>
        <input type="text" name="course"
               value="<?= $record['course'] == 'N/A' ? '' : htmlspecialchars($record['course']) ?>"
               placeholder="e.g. Computer Science..." required>

        <!-- Teacher dropdown — marks the currently assigned teacher as selected -->
        <label>Teacher:</label>
        <select name="teacher_id" required>
            <option value="">-- Select Teacher --</option>
            <?php while($t = mysqli_fetch_assoc($teachers)): ?>
                <!-- Each option is selected if it matches the record's teacher_id -->
                <option value="<?= $t['teacher_id'] ?>"
                    <?= $t['teacher_id'] == $record['teacher_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($t['teacher_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <!-- Date picker pre-filled with the existing attendance date -->
        <label>Date:</label>
        <input type="date" name="attendance_date"
               value="<?= $record['attendance_date'] ?>" required>

        <!-- Status dropdown — marks the current status as selected -->
        <label>Status:</label>
        <select name="status" required>
            <?php foreach(['Present', 'Absent', 'Late'] as $opt): ?>
                <!-- Each option is selected if it matches the record's current status -->
                <option value="<?= $opt ?>"
                    <?= $opt == $record['status'] ? 'selected' : '' ?>>
                    <?= $opt ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Submit button to save the updated attendance record -->
        <button type="submit" class="btn-save">💾 Update Attendance</button>

        <!-- Cancel link returns to the attendance list without saving -->
        <a href="attendance_list.php" class="btn-cancel">Cancel</a>
    </form>
</div>
</body>
</html>