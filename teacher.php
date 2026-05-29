<?php
class Teacher {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Get all teachers with separate search and status filter
    public function getAllTeachers($search = '', $status = '') {
        $search = mysqli_real_escape_string($this->conn, $search);
        $status = mysqli_real_escape_string($this->conn, $status);

        $sql = "SELECT t.*, c.course_name
                FROM teacher t
                LEFT JOIN course c ON t.course_id = c.course_id
                WHERE 1=1";

        // Search by name, email, subject, phone, or assigned course
        if($search != '') {
            $sql .= " AND (
                        t.first_name LIKE '%$search%' OR
                        t.last_name LIKE '%$search%' OR
                        t.email LIKE '%$search%' OR
                        t.subject LIKE '%$search%' OR
                        t.phone LIKE '%$search%' OR
                        c.course_name LIKE '%$search%'
                      )";
        }

        // Filter by active / inactive
        if($status !== '') {
            $sql .= " AND t.is_active = '$status'";
        }

        $sql .= " ORDER BY t.teacher_id DESC";

        return mysqli_query($this->conn, $sql);
    }

    public function getTeacherById($id) {
        $id = intval($id);

        $sql = "SELECT t.*, c.course_name
                FROM teacher t
                LEFT JOIN course c ON t.course_id = c.course_id
                WHERE t.teacher_id = $id";

        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function addTeacher($data) {
        $first_name    = mysqli_real_escape_string($this->conn, $data['first_name']);
        $last_name     = mysqli_real_escape_string($this->conn, $data['last_name']);
        $email         = mysqli_real_escape_string($this->conn, $data['email']);
        $subject       = mysqli_real_escape_string($this->conn, $data['subject']);
        $phone         = mysqli_real_escape_string($this->conn, $data['phone']);
        $qualification = mysqli_real_escape_string($this->conn, $data['qualification'] ?? '');
        $password      = md5($data['password']);
        $course_id     = !empty($data['course_id']) ? intval($data['course_id']) : 'NULL';
        $is_active     = intval($data['is_active'] ?? 1);

        $sql = "INSERT INTO teacher 
                (first_name, last_name, email, password, subject, phone, qualification, course_id, is_active)
                VALUES 
                ('$first_name', '$last_name', '$email', '$password', '$subject', '$phone', '$qualification', $course_id, $is_active)";

        return mysqli_query($this->conn, $sql);
    }

    public function updateTeacher($id, $data) {
        $id            = intval($id);
        $first_name    = mysqli_real_escape_string($this->conn, $data['first_name']);
        $last_name     = mysqli_real_escape_string($this->conn, $data['last_name']);
        $email         = mysqli_real_escape_string($this->conn, $data['email']);
        $subject       = mysqli_real_escape_string($this->conn, $data['subject']);
        $phone         = mysqli_real_escape_string($this->conn, $data['phone']);
        $qualification = mysqli_real_escape_string($this->conn, $data['qualification'] ?? '');
        $course_id     = !empty($data['course_id']) ? intval($data['course_id']) : 'NULL';
        $is_active     = intval($data['is_active'] ?? 1);

        $sql = "UPDATE teacher SET 
                first_name='$first_name',
                last_name='$last_name',
                email='$email',
                subject='$subject',
                phone='$phone',
                qualification='$qualification',
                course_id=$course_id,
                is_active=$is_active
                WHERE teacher_id=$id";

        return mysqli_query($this->conn, $sql);
    }

    public function deleteTeacher($id) {
        $id = intval($id);
        $sql = "DELETE FROM teacher WHERE teacher_id = $id";
        return mysqli_query($this->conn, $sql);
    }

    public function countTeachers() {
        $result = mysqli_query(
            $this->conn,
            "SELECT COUNT(*) as total FROM teacher WHERE is_active=1"
        );

        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }

    public function getAllCourses() {
        $check = mysqli_query($this->conn, "SHOW TABLES LIKE 'course'");

        if(mysqli_num_rows($check) === 0) {
            return null;
        }

        return mysqli_query(
            $this->conn,
            "SELECT course_id, course_name FROM course ORDER BY course_name ASC"
        );
    }
}
?>