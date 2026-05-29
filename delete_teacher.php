<?php
// Start the session to access stored session variables
session_start();

// Check if the teacher is logged in; redirect to login page if not authenticated
if(!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

// Include the database connection and Teacher class
include '../db.php';
include 'Teacher.php';

// Create a new Teacher object using the database connection
$teacher = new Teacher($conn);

// Get the teacher ID to delete from the URL query string (e.g. ?id=5)
// Default to empty string if not provided
$id = $_GET['id'] ?? '';

// If no ID was provided, redirect back to the teacher list
if(!$id) {
    header("Location: teacher_list.php");
    exit();
}

// Prevent a teacher from deleting their own account
// Comparing the target ID against the currently logged-in teacher's session ID
if($id == $_SESSION['teacher_id']) {
    header("Location: teacher_list.php?error=cannot_delete_self");
    exit();
}

// Attempt to delete the teacher record from the database
$result = $teacher->deleteTeacher($id);

// Redirect with success or error message depending on the result
if($result) {
    // Deletion was successful
    header("Location: teacher_list.php?success=deleted");
} else {
    // Deletion failed (e.g. DB error or record not found)
    header("Location: teacher_list.php?error=failed");
}

// Always exit after a redirect to stop further script execution
exit();
?>