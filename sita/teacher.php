<?php
// Teacher.php - Teacher Class
// Developer: Sita | SRS-92
// Project: Edu Team - Student Record System

class Teacher {

    private $conn;

    // Constructor - accepts database connection
    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Get all teachers with optional search
    public function getAllTeachers($search = '') {
        $search = mysqli_real_escape_string($this->conn, $search);

        $query = "SELECT * FROM teacher WHERE 1=1";

        if (!empty($search)) {
            $query .= " AND (
                first_name LIKE '%$search%' OR
                last_name  LIKE '%$search%' OR
                email      LIKE '%$search%' OR
                subject    LIKE '%$search%' OR
                phone      LIKE '%$search%'
            )";
        }

        $query .= " ORDER BY teacher_id ASC";

        return mysqli_query($this->conn, $query);
    }

    // Count total active teachers
    public function countTeachers() {
        $result = mysqli_query($this->conn, "SELECT COUNT(*) as total FROM teacher WHERE is_active = 1");
        $row = mysqli_fetch_assoc($result);
        return $row['total'] ?? 0;
    }

    // Get a single teacher by ID
    public function getTeacherById($id) {
        $id = (int)$id;
        $result = mysqli_query($this->conn, "SELECT * FROM teacher WHERE teacher_id = $id");
        return mysqli_fetch_assoc($result);
    }

    // Add a new teacher
    public function addTeacher($data) {
        $first_name = mysqli_real_escape_string($this->conn, $data['first_name']);
        $last_name  = mysqli_real_escape_string($this->conn, $data['last_name']);
        $email      = mysqli_real_escape_string($this->conn, $data['email']);
        $password   = md5($data['password']);
        $subject    = mysqli_real_escape_string($this->conn, $data['subject'] ?? '');
        $phone      = mysqli_real_escape_string($this->conn, $data['phone'] ?? '');
        $course_id  = !empty($data['course_id']) ? (int)$data['course_id'] : 'NULL';
        $is_active  = isset($data['is_active']) ? 1 : 0;

        $query = "INSERT INTO teacher (first_name, last_name, email, password, subject, phone, course_id, is_active)
                  VALUES ('$first_name', '$last_name', '$email', '$password', '$subject', '$phone', $course_id, $is_active)";

        return mysqli_query($this->conn, $query);
    }

    // Update an existing teacher
    public function updateTeacher($id, $data) {
        $id         = (int)$id;
        $first_name = mysqli_real_escape_string($this->conn, $data['first_name']);
        $last_name  = mysqli_real_escape_string($this->conn, $data['last_name']);
        $email      = mysqli_real_escape_string($this->conn, $data['email']);
        $subject    = mysqli_real_escape_string($this->conn, $data['subject'] ?? '');
        $phone      = mysqli_real_escape_string($this->conn, $data['phone'] ?? '');
        $course_id  = !empty($data['course_id']) ? (int)$data['course_id'] : 'NULL';
        $is_active  = isset($data['is_active']) ? 1 : 0;

        $query = "UPDATE teacher SET
                    first_name = '$first_name',
                    last_name  = '$last_name',
                    email      = '$email',
                    subject    = '$subject',
                    phone      = '$phone',
                    course_id  = $course_id,
                    is_active  = $is_active
                  WHERE teacher_id = $id";

        // Update password only if provided
        if (!empty($data['password'])) {
            $password = md5($data['password']);
            $query = "UPDATE teacher SET
                        first_name = '$first_name',
                        last_name  = '$last_name',
                        email      = '$email',
                        password   = '$password',
                        subject    = '$subject',
                        phone      = '$phone',
                        course_id  = $course_id,
                        is_active  = $is_active
                      WHERE teacher_id = $id";
        }

        return mysqli_query($this->conn, $query);
    }

    // Delete a teacher by ID
    public function deleteTeacher($id) {
        $id = (int)$id;
        return mysqli_query($this->conn, "DELETE FROM teacher WHERE teacher_id = $id");
    }

    // Check if email already exists (for validation)
    public function emailExists($email, $excludeId = null) {
        $email = mysqli_real_escape_string($this->conn, $email);
        $query = "SELECT teacher_id FROM teacher WHERE email = '$email'";
        if ($excludeId) {
            $query .= " AND teacher_id != " . (int)$excludeId;
        }
        $result = mysqli_query($this->conn, $query);
        return mysqli_num_rows($result) > 0;
    }
}
?>