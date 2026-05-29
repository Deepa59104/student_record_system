-- ============================================================
-- FILE:        stored_procedures.sql
-- MODULE:      Student Profile Management
-- DEVELOPER:   Deepa Thapa | SRS-84
-- ============================================================

DELIMITER //

CREATE PROCEDURE GetAllStudents()
BEGIN
    SELECT * FROM students ORDER BY student_id ASC;
END //

CREATE PROCEDURE GetStudentById(IN p_student_id INT)
BEGIN
    SELECT * FROM students WHERE student_id = p_student_id;
END //

CREATE PROCEDURE AddStudent(
    IN p_full_name VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_course VARCHAR(100),
    IN p_teacher_id INT,
    IN p_enrolled_date DATE,
    IN p_password VARCHAR(50)
)
BEGIN
    INSERT INTO students (full_name, email, course, teacher_id, enrolled_date, password)
    VALUES (p_full_name, p_email, p_course, p_teacher_id, p_enrolled_date, p_password);
END //

CREATE PROCEDURE UpdateStudent(
    IN p_student_id INT,
    IN p_full_name VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_course VARCHAR(100),
    IN p_teacher_id INT,
    IN p_enrolled_date DATE
)
BEGIN
    UPDATE students
    SET full_name=p_full_name, email=p_email, course=p_course,
        teacher_id=p_teacher_id, enrolled_date=p_enrolled_date
    WHERE student_id = p_student_id;
END //

CREATE PROCEDURE DeleteStudent(IN p_student_id INT)
BEGIN
    DELETE FROM students WHERE student_id = p_student_id;
END //

CREATE PROCEDURE SearchStudents(IN p_search VARCHAR(100))
BEGIN
    SELECT * FROM students
    WHERE full_name LIKE CONCAT('%', p_search, '%')
    ORDER BY student_id ASC;
END //

DELIMITER ;