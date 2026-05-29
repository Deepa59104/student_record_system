<?php
// ============================================================
// FILE: Grade.php
// MODULE: Grade & Result Tracking
// PROJECT: EduTeam - Student Record System
// DEVELOPER: Binu Karki
// LAYER: Middle Layer (Business Logic Class)
// DESCRIPTION: Grade class containing all database operations
//              and validation for the Grade & Result Tracking module
// ============================================================

class Grade {

    // Private database connection - only accessible within class
    private $conn;

    // -----------------------------------------------
    // CONSTRUCTOR
    // Receives $conn from presentation layer
    // -----------------------------------------------
    public function __construct($conn) {
        $this->conn = $conn;
    }

    // ============================================================
    // METHOD: login()
    // Checks username and password against grade_users table
    // Returns user array if found, false if not
    // ============================================================
    public function login($username, $password) {
        $stmt = mysqli_prepare($this->conn,
            "SELECT * FROM grade_users WHERE username = ? AND password = ?"
        );
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) === 1) {
            return mysqli_fetch_assoc($result);
        }
        return false;
    }

    // ============================================================
    // METHOD: validateInput()
    // VALIDATION - checks all grade form inputs
    // Returns array of error messages (empty if all valid)
    // Called by: teacher_dashboard.php before add/edit
    // ============================================================
    public function validateInput($student_id, $course_id, $mid_term, $final_term) {

        // Array to store all validation errors
        $errors = [];

        // ---- Validate Student ID ----
        if (empty($student_id) || $student_id === '') {
            $errors['student_id'] = "Student ID is required.";
        } elseif (!is_numeric($student_id)) {
            $errors['student_id'] = "Student ID must be a number.";
        } elseif ($student_id <= 0) {
            $errors['student_id'] = "Student ID must be greater than 0.";
        } elseif ($student_id > 99999) {
            $errors['student_id'] = "Student ID must be less than 99999.";
        }

        // ---- Validate Course ID ----
        if (empty(trim($course_id))) {
            $errors['course_id'] = "Course ID is required.";
        } elseif (strlen(trim($course_id)) < 2) {
            $errors['course_id'] = "Course ID must be at least 2 characters.";
        } elseif (strlen(trim($course_id)) > 20) {
            $errors['course_id'] = "Course ID must be less than 20 characters.";
        } elseif (!preg_match('/^[a-zA-Z0-9\s]+$/', trim($course_id))) {
            $errors['course_id'] = "Course ID must contain only letters and numbers.";
        }

        // ---- Validate Mid Term ----
        if ($mid_term === '' || $mid_term === null) {
            $errors['mid_term'] = "Mid Term mark is required.";
        } elseif (!is_numeric($mid_term)) {
            $errors['mid_term'] = "Mid Term must be a number.";
        } elseif ($mid_term < 0) {
            $errors['mid_term'] = "Mid Term cannot be negative.";
        } elseif ($mid_term > 100) {
            $errors['mid_term'] = "Mid Term cannot be more than 100.";
        }

        // ---- Validate Final Term ----
        if ($final_term === '' || $final_term === null) {
            $errors['final_term'] = "Final Term mark is required.";
        } elseif (!is_numeric($final_term)) {
            $errors['final_term'] = "Final Term must be a number.";
        } elseif ($final_term < 0) {
            $errors['final_term'] = "Final Term cannot be negative.";
        } elseif ($final_term > 100) {
            $errors['final_term'] = "Final Term cannot be more than 100.";
        }

        // Return errors array (empty if all valid)
        return $errors;
    }

    // ============================================================
    // METHOD: getAllGrades()
    // Fetches all grades with optional search and filter
    // ============================================================
    public function getAllGrades($search = '', $filter_course = '') {
        $query  = "SELECT * FROM grade WHERE 1=1";
        $params = [];
        $types  = '';

        if (!empty($search)) {
            $query   .= " AND student_id LIKE ?";
            $params[] = "%$search%";
            $types   .= 's';
        }

        if (!empty($filter_course)) {
            $query   .= " AND course_id = ?";
            $params[] = $filter_course;
            $types   .= 's';
        }

        $query .= " ORDER BY grade_id DESC";
        $stmt = mysqli_prepare($this->conn, $query);

        if (!empty($params)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // ============================================================
    // METHOD: getGradeById()
    // Fetches a single grade record for editing
    // ============================================================
    public function getGradeById($grade_id) {
        $stmt = mysqli_prepare($this->conn,
            "SELECT * FROM grade WHERE grade_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $grade_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // ============================================================
    // METHOD: getStudentGrades()
    // Fetches grades for a specific student only
    // ============================================================
    public function getStudentGrades($student_id) {
        $stmt = mysqli_prepare($this->conn,
            "SELECT * FROM grade WHERE student_id = ? ORDER BY grade_id DESC"
        );
        mysqli_stmt_bind_param($stmt, "i", $student_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // ============================================================
    // METHOD: checkDuplicate()
    // Checks if a grade already exists for same student_id AND course_id
    // Returns true if duplicate found, false if not
    // Called by: teacher_dashboard.php before adding a new grade
    // ============================================================
    public function checkDuplicate($student_id, $course_id) {

        // DATA LAYER: Query to check for existing record
        $stmt = mysqli_prepare($this->conn,
            "SELECT grade_id FROM grade WHERE student_id = ? AND course_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "is", $student_id, $course_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // If any row found, it is a duplicate
        if (mysqli_num_rows($result) > 0) {
            return true; // Duplicate exists
        }
        return false; // No duplicate
    }

    // ============================================================
    // METHOD: addGrade()
    // Inserts new grade - calculates total, percentage, is_passed
    // ============================================================
    public function addGrade($student_id, $course_id, $mid_term, $final_term) {
        $total_grade = $mid_term + $final_term;
        $percentage  = ($total_grade / 200) * 100;
        $is_passed   = ($percentage >= 50) ? 1 : 0;

        $stmt = mysqli_prepare($this->conn,
            "INSERT INTO grade (student_id, course_id, mid_term, final_term, total_grade, percentage, is_passed)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "isddddi",
            $student_id, $course_id, $mid_term, $final_term, $total_grade, $percentage, $is_passed
        );
        return mysqli_stmt_execute($stmt);
    }

    // ============================================================
    // METHOD: updateGrade()
    // Updates existing grade - recalculates all values
    // ============================================================
    public function updateGrade($grade_id, $student_id, $course_id, $mid_term, $final_term) {
        $total_grade = $mid_term + $final_term;
        $percentage  = ($total_grade / 200) * 100;
        $is_passed   = ($percentage >= 50) ? 1 : 0;

        $stmt = mysqli_prepare($this->conn,
            "UPDATE grade SET student_id=?, course_id=?, mid_term=?, final_term=?,
             total_grade=?, percentage=?, is_passed=? WHERE grade_id=?"
        );
        mysqli_stmt_bind_param($stmt, "isddddii",
            $student_id, $course_id, $mid_term, $final_term, $total_grade, $percentage, $is_passed, $grade_id
        );
        return mysqli_stmt_execute($stmt);
    }

    // ============================================================
    // METHOD: deleteGrade()
    // Deletes a grade record by grade_id
    // ============================================================
    public function deleteGrade($grade_id) {
        $stmt = mysqli_prepare($this->conn,
            "DELETE FROM grade WHERE grade_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $grade_id);
        return mysqli_stmt_execute($stmt);
    }

    // ============================================================
    // METHOD: getChartData()
    // Returns aggregate pass/fail counts for teacher chart
    // ============================================================
    public function getChartData() {
        $result = mysqli_query($this->conn,
            "SELECT
                SUM(CASE WHEN mid_term >= 50 THEN 1 ELSE 0 END)   AS mid_passed,
                SUM(CASE WHEN mid_term < 50 THEN 1 ELSE 0 END)    AS mid_failed,
                SUM(CASE WHEN final_term >= 50 THEN 1 ELSE 0 END) AS final_passed,
                SUM(CASE WHEN final_term < 50 THEN 1 ELSE 0 END)  AS final_failed,
                SUM(CASE WHEN is_passed = 1 THEN 1 ELSE 0 END)    AS overall_passed,
                SUM(CASE WHEN is_passed = 0 THEN 1 ELSE 0 END)    AS overall_failed
             FROM grade"
        );
        return mysqli_fetch_assoc($result);
    }

    // ============================================================
    // METHOD: getStudentChartData()
    // Returns chart data for a specific student
    // ============================================================
    public function getStudentChartData($student_id) {
        $stmt = mysqli_prepare($this->conn,
            "SELECT course_id, mid_term, final_term, percentage, is_passed
             FROM grade WHERE student_id = ? ORDER BY course_id"
        );
        mysqli_stmt_bind_param($stmt, "i", $student_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // ============================================================
    // METHOD: getAllCourses()
    // Returns distinct course list for filter dropdown
    // ============================================================
    public function getAllCourses() {
        $result = mysqli_query($this->conn,
            "SELECT DISTINCT course_id FROM grade ORDER BY course_id"
        );
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // ============================================================
    // METHOD: getAllStudents()
    // Returns all students from Deepa's student table
    // Used to populate the student dropdown in Add Grade form
    // Links grade module with student module
    // ============================================================
    public function getAllStudents() {
        $result = mysqli_query($this->conn,
            "SELECT student_id, full_name, course_id FROM student ORDER BY student_id ASC"
        );
        // Return empty array if student table doesn't exist yet
        if (!$result) {
            return [];
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
?>
