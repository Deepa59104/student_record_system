<?php
// ============================================================
// FILE:        delete_grade.php
// MODULE:      Grade & Result Tracking
// DEVELOPER:   Binu Karki | SRS-91
// PROJECT:     Edu Team - Student Record System
// LAYER:       Presentation Layer
// DESCRIPTION: Handles deletion of a grade record by grade_id.
//              Validates session and input before deleting.
// ============================================================

// PRESENTATION LAYER: Start session to check login status
session_start();

// DATA LAYER: Include shared database connection ($conn)
include '../../db.php';

// MIDDLE LAYER: Security check — only teachers can delete grades
// If no teacher session found, redirect to login page
if (!isset($_SESSION['teacher_id'])) {
    header('Location: ../../isha/login.php');
    exit();
}

// MIDDLE LAYER: Validate that a grade ID has been provided in the URL
// If no ID is given, redirect back to grade list
if (!isset($_GET['id'])) {
    header('Location: grade_list.php');
    exit();
}

// MIDDLE LAYER: Sanitise the grade ID to prevent SQL injection
// intval() converts the input to a safe integer
$id = intval($_GET['id']);

// DATA LAYER: Delete the grade record from the database
// Uses the sanitised grade_id to find and remove the correct record
$conn->query("DELETE FROM grade WHERE grade_id = '$id'");

// PRESENTATION LAYER: Redirect back to grade list with success message
header('Location: grade_list.php?success=Grade deleted successfully!');
exit();
?>