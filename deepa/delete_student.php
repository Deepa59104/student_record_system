<?php
/**
 * FILE:  delete_student.php
 * DEV:   Deepa Thapa | SRS-84
 * LAYER: Middle Layer + Data Layer
 * DESC:  Deletes student and their grades by ID and redirects back.
 */
session_start();
if (!isset($_SESSION['student_teacher_id']) && !isset($_SESSION['teacher_id'])) {
    header('Location: student_login.php'); exit();
}
require_once '../db.php';
$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    // DATA LAYER: Delete grades first (FK constraint)
    mysqli_query($conn, "DELETE FROM grade WHERE student_id=$id");
    mysqli_query($conn, "DELETE FROM grades WHERE student_id=$id");

    // DATA LAYER: Then delete student
    mysqli_query($conn, "DELETE FROM students WHERE student_id=$id");
    mysqli_query($conn, "DELETE FROM student WHERE student_id=$id");
}
header('Location: student_list.php?success=Student deleted successfully!');
exit();