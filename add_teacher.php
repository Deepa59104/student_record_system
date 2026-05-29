<?php
// Enable full error reporting for development/debugging purposes
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start the PHP session to access session variables
session_start();

// Check if the teacher is logged in; if not, redirect to the login page
if(!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

// Include the database connection and the Teacher class
include '../db.php';
include 'Teacher.php';

// Create a new Teacher object using the database connection
$teacher = new Teacher($conn);

// Initialize error message as empty
$error = '';

// Fetch all available courses to populate the course dropdown
$courses = $teacher->getAllCourses();

// Handle form submission when the "Add Teacher" button is clicked
if(isset($_POST['add'])) {

    // Collect and sanitize form input data into an associative array
    $data = [
        'first_name'    => trim($_POST['first_name'] ?? ''),       // Teacher's first name
        'last_name'     => trim($_POST['last_name'] ?? ''),        // Teacher's last name
        'email'         => trim($_POST['email'] ?? ''),            // Teacher's email address
        'subject'       => trim($_POST['subject'] ?? ''),          // Subject the teacher teaches
        'phone'         => trim($_POST['phone'] ?? ''),            // Teacher's phone number
        'qualification' => trim($_POST['qualification'] ?? ''),    // Teacher's academic qualification
        'password'      => trim($_POST['password'] ?? ''),         // Teacher's login password
        'course_id'     => $_POST['course_id'] ?? null,            // Assigned course ID (nullable)
        'is_active'     => $_POST['is_active'] ?? 1,               // Account status: 1=Active, 0=Inactive
    ];

    // Attempt to add the teacher using the Teacher model
    $result = $teacher->addTeacher($data);

    if($result) {
        // On success, redirect to the teacher list with a success query parameter
        header("Location: teacher_list.php?success=added");
        exit();
    } else {
        // On failure, set an error message to display on the form
        $error = "Failed to add teacher. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Teacher</title>

<!-- Google Font: Plus Jakarta Sans for modern, clean typography -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
/* ── Reset & Base ──────────────────────────────────────────── */
*{ margin:0; padding:0; box-sizing:border-box; }
body{ font-family:'Plus Jakarta Sans',sans-serif; background:#f5f3ff; color:#1e1b4b; min-height:100vh; }

/* ── Sidebar Navigation ────────────────────────────────────── */
.sidebar{ position:fixed; left:0; top:0; width:220px; height:100vh; background:#ffffff; border-right:1px solid #ede9fe; padding:32px 16px; display:flex; flex-direction:column; gap:6px; }
.sidebar-title{ font-size:16px; font-weight:800; color:#1e1b4b; padding:0 14px 24px; }
.nav-item{ display:flex; align-items:center; gap:10px; padding:12px 14px; border-radius:10px; color:#6b7280; text-decoration:none; font-size:14px; font-weight:600; transition:all 0.2s; }
.nav-item:hover{ background:#f3effe; color:#7c3aed; }
.nav-item.active{ background:#ede9fe; color:#7c3aed; }   /* Highlight the currently active nav link */
.logout{ margin-top:auto; color:#6b7280; text-decoration:none; font-size:14px; font-weight:600; padding:12px 14px; border-radius:10px; display:block; transition:all 0.2s; }
.logout:hover{ background:#f3effe; color:#7c3aed; }

/* ── Main Content Area ─────────────────────────────────────── */
/* Offset content to the right to avoid overlapping the fixed sidebar */
.main{ margin-left:220px; padding:36px 40px; }
.page-title{ font-size:28px; font-weight:800; color:#1e1b4b; margin-bottom:6px; }
.sub{ color:#9b8bb8; font-size:14px; margin-bottom:28px; }   /* Subtitle / helper text */

/* ── Form Card ─────────────────────────────────────────────── */
.form-card{ background:#ffffff; border:1px solid #ddd6fe; border-radius:18px; padding:36px; max-width:740px; box-shadow:0 2px 10px rgba(0,0,0,.04); }

/* Two-column grid layout for form fields */
.form-grid{ display:grid; grid-template-columns:1fr 1fr; gap:20px; }
.form-group{ display:flex; flex-direction:column; gap:6px; }
.form-group.full{ grid-column:1/-1; }   /* Span both columns for full-width fields (e.g. password) */

/* ── Labels & Inputs ───────────────────────────────────────── */
label{ font-size:13px; font-weight:700; color:#1e1b4b; }
.required{ color:#ef4444; }   /* Red asterisk for required fields */

input, select{
    padding:13px; border:1.5px solid #ddd6fe; border-radius:10px;
    font-size:14px; color:#111827; font-family:inherit;
    background:#fff; transition:border-color 0.2s; width:100%;
}
/* Highlight focused input with purple border and subtle glow */
input:focus, select:focus{ outline:none; border-color:#7c3aed; box-shadow:0 0 0 3px rgba(124,58,237,.08); }
input::placeholder{ color:#c4b5fd; }   /* Light purple placeholder text */

/* ── Inline Validation Error Message ──────────────────────── */
.error-msg{ color:#ef4444; font-size:12px; margin-top:3px; }

/* ── Action Buttons ────────────────────────────────────────── */
.btn-row{ display:flex; gap:12px; margin-top:26px; }

/* Primary submit button with purple gradient */
.btn-save{ background:linear-gradient(135deg,#7c3aed,#a855f7); color:#fff; border:none; padding:13px 32px; border-radius:10px; font-size:15px; font-weight:700; cursor:pointer; font-family:inherit; transition:opacity 0.2s; }
.btn-save:hover{ opacity:0.88; }

/* Secondary cancel button — neutral grey style */
.btn-cancel{ background:#f3f4f6; color:#374151; padding:13px 24px; border-radius:10px; text-decoration:none; font-weight:700; font-size:15px; border:1.5px solid #e5e7eb; transition:background 0.2s; }
.btn-cancel:hover{ background:#e5e7eb; }

/* ── Error Alert Banner ────────────────────────────────────── */
.alert-error{ background:#fee2e2; color:#991b1b; padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:14px; border:1px solid #fecaca; }
</style>
</head>
<body>

<!-- ── Sidebar Navigation ──────────────────────────────────── -->
<div class="sidebar">
    <div class="sidebar-title">🏫 Edu Team</div>

    <!-- Navigation links; "active" class marks the current page -->
    <a href="../deepa/dashboard.php" class="nav-item">🏠 Main Dashboard</a>
    <a href="teacher_list.php" class="nav-item active">👩‍🏫 Teacher Dashboard</a>
    <a href="view_students.php" class="nav-item">👨‍🎓 Students</a>

    <!-- Logout link pushed to the bottom via margin-top:auto in CSS -->
    <a href="teacher_logout.php" class="logout">🚪 Logout</a>
</div>

<!-- ── Main Content ─────────────────────────────────────────── -->
<div class="main">
    <div class="page-title">Add Teacher</div>
    <div class="sub">Fill in the details to add a new teacher.</div>

    <!-- Show error banner if the PHP form submission failed -->
    <?php if($error): ?>
        <div class="alert-error">❌ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- ── Add Teacher Form Card ─────────────────────────── -->
    <div class="form-card">
        <!-- onsubmit calls JS validateForm() before allowing submission -->
        <form method="POST" onsubmit="return validateForm()">
            <div class="form-grid">

                <!-- First Name -->
                <div class="form-group">
                    <label>First Name <span class="required">*</span></label>
                    <input type="text" name="first_name" id="first_name" placeholder="Enter first name" required>
                    <div class="error-msg" id="first_name_err"></div>  <!-- JS validation message -->
                </div>

                <!-- Last Name -->
                <div class="form-group">
                    <label>Last Name <span class="required">*</span></label>
                    <input type="text" name="last_name" id="last_name" placeholder="Enter last name" required>
                    <div class="error-msg" id="last_name_err"></div>
                </div>

                <!-- Email (validated by both HTML type="email" and JS regex) -->
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" id="email" placeholder="Enter email address" required>
                    <div class="error-msg" id="email_err"></div>
                </div>

                <!-- Subject (optional free-text field) -->
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" placeholder="e.g. Mathematics">
                </div>

                <!-- Phone (optional; JS validates digits-only if provided) -->
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" id="phone" placeholder="Enter phone number">
                    <div class="error-msg" id="phone_err"></div>
                </div>

                <!-- Qualification (optional free-text field) -->
                <div class="form-group">
                    <label>Qualification</label>
                    <input type="text" name="qualification" placeholder="e.g. M.Sc Computer Science">
                </div>

                <!-- Course dropdown — populated dynamically from DB -->
                <div class="form-group">
                    <label>Course</label>
                    <select name="course_id">
                        <option value="">Not Assigned</option>  <!-- Default: no course assigned -->
                        <?php if($courses): while($c = mysqli_fetch_assoc($courses)): ?>
                        <option value="<?php echo $c['course_id']; ?>">
                            <?php echo htmlspecialchars($c['course_name']); ?>
                        </option>
                        <?php endwhile; endif; ?>
                    </select>
                </div>

                <!-- Status toggle: Active (1) or Inactive (0) -->
                <div class="form-group">
                    <label>Status</label>
                    <select name="is_active">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <!-- Password — full-width (spans both grid columns) -->
                <div class="form-group full">
                    <label>Password <span class="required">*</span></label>
                    <input type="password" name="password" id="password" placeholder="Enter password" required>
                    <div class="error-msg" id="password_err"></div>
                </div>

            </div><!-- /.form-grid -->

            <!-- Form action buttons -->
            <div class="btn-row">
                <!-- name="add" is used in PHP (isset($_POST['add'])) to detect submission -->
                <button type="submit" name="add" class="btn-save">+ Add Teacher</button>
                <a href="teacher_list.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div><!-- /.form-card -->
</div><!-- /.main -->

<!-- ── Client-Side Form Validation ─────────────────────────── -->
<script>
function validateForm() {
    let valid = true;  // Tracks overall form validity

    // Validate First Name — must not be empty
    const firstName = document.getElementById('first_name').value.trim();
    if(!firstName) {
        document.getElementById('first_name_err').textContent = 'First name is required.';
        valid = false;
    } else {
        document.getElementById('first_name_err').textContent = '';  // Clear previous error
    }

    // Validate Last Name — must not be empty
    const lastName = document.getElementById('last_name').value.trim();
    if(!lastName) {
        document.getElementById('last_name_err').textContent = 'Last name is required.';
        valid = false;
    } else {
        document.getElementById('last_name_err').textContent = '';
    }

    // Validate Email — must match standard email format
    const email = document.getElementById('email').value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailRegex.test(email)) {
        document.getElementById('email_err').textContent = 'Please enter a valid email address.';
        valid = false;
    } else {
        document.getElementById('email_err').textContent = '';
    }

    // Validate Phone — optional, but if provided must contain digits only
    const phone = document.getElementById('phone').value.trim();
    if(phone && !/^\d+$/.test(phone)) {
        document.getElementById('phone_err').textContent = 'Phone number must contain numbers only.';
        valid = false;
    } else {
        document.getElementById('phone_err').textContent = '';
    }

    // Validate Password — must not be empty
    const password = document.getElementById('password').value.trim();
    if(!password) {
        document.getElementById('password_err').textContent = 'Password is required.';
        valid = false;
    } else {
        document.getElementById('password_err').textContent = '';
    }

    // Return false to prevent form submission if any validation failed
    return valid;
}
</script>
</body>
</html>