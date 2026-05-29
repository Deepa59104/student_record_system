<?php
// ============================================================
// FILE: grade_list.php
// MODULE: Grade & Result Tracking
// PROJECT: EduTeam - Student Record System
// DEVELOPER: Binu Karki
// LAYER: Data Layer + Middle Layer
// DESCRIPTION: Fetches all grades from database and returns
//              JSON response for grade_list.html
// ============================================================

// DATA LAYER: Include shared database connection
include '../../db.php';

// Set response header to JSON
header('Content-Type: application/json');

// Get search and filter values from GET parameters
$search        = isset($_GET['search'])  ? trim($_GET['search'])  : '';
$filter_course = isset($_GET['filter'])  ? trim($_GET['filter'])  : '';

// Base query - fetch all grades
$query  = "SELECT * FROM grade WHERE 1=1";
$params = [];
$types  = '';

// MIDDLE LAYER: Add search condition if provided
if (!empty($search)) {
    $query   .= " AND (student_id LIKE ? OR course_id LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types   .= 'ss';
}

// MIDDLE LAYER: Add filter condition if selected
if (!empty($filter_course)) {
    $query   .= " AND course_id = ?";
    $params[] = $filter_course;
    $types   .= 's';
}

$query .= " ORDER BY grade_id DESC";

// DATA LAYER: Execute query
$stmt = mysqli_prepare($conn, $query);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$grades = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

// Return grades as JSON
echo json_encode($grades);
?>
