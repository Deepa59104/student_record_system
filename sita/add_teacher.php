<?php
<<<<<<< HEAD
// add_teacher.php - Add New Teacher Page
// Developer: Sita | SRS-96
// Project: Edu Team - Student Record System

session_start();

// Redirect to login if not logged in
=======
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

>>>>>>> 9e434659fadfcfe0f30169927622b054dd62be8b
if(!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

// Include database connection and Teacher class
include '../db.php';
include 'Teacher.php';

<<<<<<< HEAD
$success = '';
$error   = '';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Create Teacher object
    $teacher = new Teacher($conn);

    // Collect form data
    $data = [
        'first_name'    => trim($_POST['first_name']    ?? ''),
        'last_name'     => trim($_POST['last_name']     ?? ''),
        'email'         => trim($_POST['email']         ?? ''),
        'password'      => trim($_POST['password']      ?? ''),
        'subject'       => trim($_POST['subject']       ?? ''),
        'phone'         => trim($_POST['phone']         ?? ''),
        'qualification' => trim($_POST['qualification'] ?? ''),
        'course_id'     => intval($_POST['course_id']   ?? 0),
        'is_active'     => intval($_POST['is_active']   ?? 1),
    ];

    // Validate required fields
    if(empty($data['first_name']) || empty($data['last_name']) || empty($data['email']) || empty($data['password'])) {
        $error = 'Please fill all required fields.';
    } else {
        // Try to add teacher to database
        if($teacher->addTeacher($data)) {
            $success = 'Teacher added successfully!';
        } else {
            $error = 'Error: ' . mysqli_error($conn);
        }
=======
$teacher = new Teacher($conn);
$error = '';
$courses = $teacher->getAllCourses();

if(isset($_POST['add'])) {
    $data = [
        'first_name'    => trim($_POST['first_name'] ?? ''),
        'last_name'     => trim($_POST['last_name'] ?? ''),
        'email'         => trim($_POST['email'] ?? ''),
        'subject'       => trim($_POST['subject'] ?? ''),
        'phone'         => trim($_POST['phone'] ?? ''),
        'qualification' => trim($_POST['qualification'] ?? ''),
        'password'      => trim($_POST['password'] ?? ''),
        'course_id'     => $_POST['course_id'] ?? null,
        'is_active'     => $_POST['is_active'] ?? 1,
    ];

    $result = $teacher->addTeacher($data);
    if($result) {
        header("Location: teacher_list.php?success=added");
        exit();
    } else {
        $error = "Failed to add teacher. Please try again.";
>>>>>>> 9e434659fadfcfe0f30169927622b054dd62be8b
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<<<<<<< HEAD
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Teacher — Edu Team SRS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0f0a1e; min-height: 100vh; color: white; }
        .sidebar { position: fixed; left: 0; top: 0; width: 240px; height: 100vh; background: rgba(255,255,255,0.03); border-right: 1px solid rgba(255,255,255,0.07); padding: 24px 16px; display: flex; flex-direction: column; gap: 4px; }
        .sidebar-logo { display: flex; align-items: center; gap: 10px; padding: 0 8px 24px; border-bottom: 1px solid rgba(255,255,255,0.07); margin-bottom: 8px; }
        .logo-icon { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #7c3aed, #a855f7); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; }
        .logo-text { font-weight: 700; font-size: 15px; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 10px; color: rgba(255,255,255,0.5); font-size: 14px; text-decoration: none; font-weight: 500; transition: all 0.2s; }
        .nav-item:hover { background: rgba(255,255,255,0.05); color: white; }
        .nav-item.active { background: rgba(124,58,237,0.2); color: #a855f7; }
        .main { margin-left: 240px; padding: 32px; max-width: 700px; }
        .page-header { margin-bottom: 28px; }
        .page-title { font-size: 22px; font-weight: 800; }
        .page-sub { font-size: 13px; color: rgba(255,255,255,0.4); margin-top: 4px; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; color: rgba(255,255,255,0.4); font-size: 13px; text-decoration: none; margin-bottom: 16px; }
        .back-link:hover { color: white; }
        .card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.07); border-radius: 16px; padding: 28px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { margin-bottom: 18px; }
        .form-group.full { grid-column: 1 / -1; }
        label { display: block; font-size: 13px; color: rgba(255,255,255,0.6); font-weight: 500; margin-bottom: 7px; }
        label span { color: #f87171; }
        input, select { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 11px 14px; color: white; font-size: 14px; font-family: inherit; outline: none; transition: border-color 0.2s; }
        input::placeholder { color: rgba(255,255,255,0.2); }
        input:focus, select:focus { border-color: rgba(168,85,247,0.6); }
        select option { background: #1a1030; }
        .alert-success { background: rgba(34,197,94,0.12); border: 1px solid rgba(34,197,94,0.3); color: #4ade80; padding: 12px 16px; border-radius: 12px; font-size: 13px; margin-bottom: 20px; }
        .alert-error { background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.3); color: #f87171; padding: 12px 16px; border-radius: 12px; font-size: 13px; margin-bottom: 20px; }
        .form-actions { display: flex; gap: 12px; margin-top: 8px; }
        .btn-save { background: linear-gradient(135deg, #7c3aed, #a855f7); color: white; border: none; padding: 12px 28px; border-radius: 10px; font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; box-shadow: 0 4px 15px rgba(124,58,237,0.4); }
        .btn-save:hover { opacity: 0.88; }
        .btn-cancel { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.6); padding: 12px 28px; border-radius: 10px; font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; }
    </style>
=======
<meta charset="UTF-8">
<title>Add Teacher</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
*{ margin:0; padding:0; box-sizing:border-box; }
body{ font-family:'Plus Jakarta Sans',sans-serif; background:#f5f3ff; color:#1e1b4b; min-height:100vh; }

.sidebar{ position:fixed; left:0; top:0; width:220px; height:100vh; background:#ffffff; border-right:1px solid #ede9fe; padding:32px 16px; display:flex; flex-direction:column; gap:6px; }
.sidebar-title{ font-size:16px; font-weight:800; color:#1e1b4b; padding:0 14px 24px; }
.nav-item{ display:flex; align-items:center; gap:10px; padding:12px 14px; border-radius:10px; color:#6b7280; text-decoration:none; font-size:14px; font-weight:600; transition:all 0.2s; }
.nav-item:hover{ background:#f3effe; color:#7c3aed; }
.nav-item.active{ background:#ede9fe; color:#7c3aed; }
.logout{ margin-top:auto; color:#6b7280; text-decoration:none; font-size:14px; font-weight:600; padding:12px 14px; border-radius:10px; display:block; transition:all 0.2s; }
.logout:hover{ background:#f3effe; color:#7c3aed; }

.main{ margin-left:220px; padding:36px 40px; }
.page-title{ font-size:28px; font-weight:800; color:#1e1b4b; margin-bottom:6px; }
.sub{ color:#9b8bb8; font-size:14px; margin-bottom:28px; }

.form-card{ background:#ffffff; border:1px solid #ddd6fe; border-radius:18px; padding:36px; max-width:740px; box-shadow:0 2px 10px rgba(0,0,0,.04); }
.form-grid{ display:grid; grid-template-columns:1fr 1fr; gap:20px; }
.form-group{ display:flex; flex-direction:column; gap:6px; }
.form-group.full{ grid-column:1/-1; }

label{ font-size:13px; font-weight:700; color:#1e1b4b; }
.required{ color:#ef4444; }

input, select{
    padding:13px; border:1.5px solid #ddd6fe; border-radius:10px;
    font-size:14px; color:#111827; font-family:inherit;
    background:#fff; transition:border-color 0.2s; width:100%;
}
input:focus, select:focus{ outline:none; border-color:#7c3aed; box-shadow:0 0 0 3px rgba(124,58,237,.08); }
input::placeholder{ color:#c4b5fd; }

.error-msg{ color:#ef4444; font-size:12px; margin-top:3px; }

.btn-row{ display:flex; gap:12px; margin-top:26px; }
.btn-save{ background:linear-gradient(135deg,#7c3aed,#a855f7); color:#fff; border:none; padding:13px 32px; border-radius:10px; font-size:15px; font-weight:700; cursor:pointer; font-family:inherit; transition:opacity 0.2s; }
.btn-save:hover{ opacity:0.88; }
.btn-cancel{ background:#f3f4f6; color:#374151; padding:13px 24px; border-radius:10px; text-decoration:none; font-weight:700; font-size:15px; border:1.5px solid #e5e7eb; transition:background 0.2s; }
.btn-cancel:hover{ background:#e5e7eb; }

.alert-error{ background:#fee2e2; color:#991b1b; padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:14px; border:1px solid #fecaca; }
</style>
>>>>>>> 9e434659fadfcfe0f30169927622b054dd62be8b
</head>
<body>

<div class="sidebar">
    <div class="sidebar-title">🏫 Edu Team</div>
    <a href="../deepa/dashboard.php" class="nav-item">🏠 Main Dashboard</a>
    <a href="teacher_list.php" class="nav-item active">👩‍🏫 Teacher Dashboard</a>
    <a href="view_students.php" class="nav-item">👨‍🎓 Students</a>
    <a href="teacher_logout.php" class="logout">🚪 Logout</a>
</div>

<div class="main">
    <div class="page-title">Add Teacher</div>
    <div class="sub">Fill in the details to add a new teacher.</div>

<<<<<<< HEAD
        <!-- Success message -->
        <?php if($success): ?>
            <div class="alert-success">✅ <?php echo $success; ?> <a href="teacher_list.php" style="color:#4ade80;">View List →</a></div>
        <?php endif; ?>

        <!-- Error message -->
        <?php if($error): ?>
            <div class="alert-error">❌ <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <form method="POST" action="add_teacher.php">
                <div class="form-row">

                    <!-- First Name -->
                    <div class="form-group">
                        <label>First Name <span>*</span></label>
                        <input type="text" name="first_name" placeholder="e.g. John" required
                               value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                    </div>

                    <!-- Last Name -->
                    <div class="form-group">
                        <label>Last Name <span>*</span></label>
                        <input type="text" name="last_name" placeholder="e.g. Smith" required
                               value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label>Email Address <span>*</span></label>
                        <input type="email" name="email" placeholder="teacher@edu.com" required
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label>Password <span>*</span></label>
                        <input type="password" name="password" placeholder="Set login password" required>
                    </div>

                    <!-- Phone -->
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" placeholder="e.g. 9800000000"
                               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>

                    <!-- Subject -->
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" placeholder="e.g. Mathematics"
                               value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
                    </div>

                    <!-- Qualification -->
                    <div class="form-group">
                        <label>Qualification</label>
                        <input type="text" name="qualification" placeholder="e.g. M.Sc Computer Science"
                               value="<?php echo htmlspecialchars($_POST['qualification'] ?? ''); ?>">
                    </div>

                    <!-- Assign Course dropdown -->
                    <div class="form-group">
                        <label>Assign Course</label>
                        <select name="course_id">
                            <option value="0">— Select Course —</option>
                            <?php while($course = mysqli_fetch_assoc($courses)): ?>
                                <option value="<?php echo $course['course_id']; ?>"
                                    <?php echo (($_POST['course_id'] ?? 0) == $course['course_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($course['course_name'] . ' (' . $course['course_code'] . ')'); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Active / Inactive status -->
                    <div class="form-group">
                        <label>Status</label>
                        <select name="is_active">
                            <option value="1" <?php echo (($_POST['is_active'] ?? 1) == 1) ? 'selected' : ''; ?>>Active</option>
                            <option value="0" <?php echo (($_POST['is_active'] ?? 1) == 0) ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

=======
    <?php if($error): ?>
        <div class="alert-error">❌ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" onsubmit="return validateForm()">
            <div class="form-grid">

                <div class="form-group">
                    <label>First Name <span class="required">*</span></label>
                    <input type="text" name="first_name" id="first_name" placeholder="Enter first name" required>
                    <div class="error-msg" id="first_name_err"></div>
>>>>>>> 9e434659fadfcfe0f30169927622b054dd62be8b
                </div>

                <div class="form-group">
                    <label>Last Name <span class="required">*</span></label>
                    <input type="text" name="last_name" id="last_name" placeholder="Enter last name" required>
                    <div class="error-msg" id="last_name_err"></div>
                </div>

                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" id="email" placeholder="Enter email address" required>
                    <div class="error-msg" id="email_err"></div>
                </div>

                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" placeholder="e.g. Mathematics">
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" id="phone" placeholder="Enter phone number">
                    <div class="error-msg" id="phone_err"></div>
                </div>

                <div class="form-group">
                    <label>Qualification</label>
                    <input type="text" name="qualification" placeholder="e.g. M.Sc Computer Science">
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <select name="course_id">
                        <option value="">Not Assigned</option>
                        <?php if($courses): while($c = mysqli_fetch_assoc($courses)): ?>
                        <option value="<?php echo $c['course_id']; ?>">
                            <?php echo htmlspecialchars($c['course_name']); ?>
                        </option>
                        <?php endwhile; endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="is_active">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Password <span class="required">*</span></label>
                    <input type="password" name="password" id="password" placeholder="Enter password" required>
                    <div class="error-msg" id="password_err"></div>
                </div>

            </div>

            <div class="btn-row">
                <button type="submit" name="add" class="btn-save">+ Add Teacher</button>
                <a href="teacher_list.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function validateForm() {
    let valid = true;

    const firstName = document.getElementById('first_name').value.trim();
    if(!firstName) {
        document.getElementById('first_name_err').textContent = 'First name is required.';
        valid = false;
    } else {
        document.getElementById('first_name_err').textContent = '';
    }

    const lastName = document.getElementById('last_name').value.trim();
    if(!lastName) {
        document.getElementById('last_name_err').textContent = 'Last name is required.';
        valid = false;
    } else {
        document.getElementById('last_name_err').textContent = '';
    }

    const email = document.getElementById('email').value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailRegex.test(email)) {
        document.getElementById('email_err').textContent = 'Please enter a valid email address.';
        valid = false;
    } else {
        document.getElementById('email_err').textContent = '';
    }

    const phone = document.getElementById('phone').value.trim();
    if(phone && !/^\d+$/.test(phone)) {
        document.getElementById('phone_err').textContent = 'Phone number must contain numbers only.';
        valid = false;
    } else {
        document.getElementById('phone_err').textContent = '';
    }

    const password = document.getElementById('password').value.trim();
    if(!password) {
        document.getElementById('password_err').textContent = 'Password is required.';
        valid = false;
    } else {
        document.getElementById('password_err').textContent = '';
    }

    return valid;
}
</script>
</body>
</html>