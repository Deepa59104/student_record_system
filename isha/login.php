<?php
// login.php - Login Page
// Developer: Isha | SRS-86
// Project: Edu Team - Student Record System

// Start the session to store teacher login data
session_start();

// If teacher is already logged in redirect to dashboard
if(isset($_SESSION['teacher_id'])) {
    header('Location: ../deepa/dashboard.php');
    exit();
}

// Initialise error variable
$error = '';

// Handle form submission via POST
if($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Connect to the MySQL database
    $conn = mysqli_connect('localhost', 'root', '', 'student_record_system');

    // Stop script if database connection fails
    if(!$conn) die('Connection failed: ' . mysqli_connect_error());

    // Get and clean email input - escape to prevent SQL injection
    $email    = trim(mysqli_real_escape_string($conn, $_POST['email'] ?? ''));

    // Get password input
    $password = trim($_POST['password'] ?? '');

    // Validate that both fields are filled in
    if(empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {

        // Hash the password using MD5 to match stored password in database
        $hashed = md5($password);

        // Query the teacher table - check email, hashed password and active status
        $query  = "SELECT * FROM teacher WHERE email='$email' AND password='$hashed' AND is_active=1";
        $result = mysqli_query($conn, $query);

        // If a matching teacher is found log them in
        if($result && mysqli_num_rows($result) > 0) {

            // Fetch the teacher's data from the database
            $teacher = mysqli_fetch_assoc($result);

            // Store teacher details in session for use across all pages
            $_SESSION['teacher_id']    = $teacher['teacher_id'];
            $_SESSION['teacher_name']  = $teacher['first_name'] . ' ' . $teacher['last_name'];
            $_SESSION['teacher_email'] = $teacher['email'];

            // Redirect to dashboard after successful login
            header('Location: ../deepa/dashboard.php');
            exit();
        } else {
            // Show error if email or password is incorrect or account is inactive
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Edu Team SRS</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Reset default browser styles */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        /* Main body - light purple background, centred content */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f5f4ff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            color: #2d1f6e;
        }

        /* Login wrapper - centres the form */
        .login-wrap {
            position: relative; z-index: 1;
            width: 100%; max-width: 440px;
            padding: 32px;
        }

        /* Logo and title section above the card */
        .logo-section {
            text-align: center;
            margin-bottom: 36px;
        }

        /* Purple gradient logo square */
        .logo-icon {
            width: 60px; height: 60px; border-radius: 16px;
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; font-weight: 800; color: white;
            margin: 0 auto 16px;
            box-shadow: 0 8px 32px rgba(124,58,237,0.3);
        }

        /* System title and subtitle */
        .logo-title { font-size: 22px; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 6px; color: #2d1f6e; }
        .logo-sub { font-size: 13px; color: #7c6fa8; }

        /* Login form card - white background */
        .login-card {
            background: #ffffff;
            border: 0.5px solid #e0daf5;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 2px 16px rgba(108,79,246,0.07);
        }

        /* Card heading and subtitle */
        .card-title { font-size: 20px; font-weight: 700; margin-bottom: 6px; color: #2d1f6e; }
        .card-sub { font-size: 13px; color: #7c6fa8; margin-bottom: 28px; }

        /* Error alert box - shown when login fails */
        .alert-error {
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.25);
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Spacing between form fields */
        .form-group { margin-bottom: 18px; }

        /* Form field labels */
        label { display: block; font-size: 13px; color: #4a3b8c; font-weight: 500; margin-bottom: 7px; }

        /* Input fields for email and password */
        input {
            width: 100%;
            background: #f5f2ff;
            border: 1px solid #c9bff5;
            border-radius: 10px;
            padding: 12px 14px;
            color: #2d1f6e;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        /* Placeholder text colour */
        input::placeholder { color: #a99dd4; }

        /* Purple glow border when input is focused */
        input:focus { border-color: rgba(124,58,237,0.5); box-shadow: 0 0 0 3px rgba(124,58,237,0.08); }

        /* Sign In button - purple gradient */
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            color: white;
            border: none;
            padding: 13px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(124,58,237,0.3);
            transition: opacity 0.2s;
            margin-top: 8px;
        }
        .btn-login:hover { opacity: 0.88; }

        /* Footer text below the card */
        .login-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #9b8ec4;
        }

        /* Highlighted developer name in footer */
        .login-footer span { color: #7c3aed; }
    </style>
</head>
<body>

    <div class="login-wrap">

        <!-- Logo and system title -->
        <div class="logo-section">
            <div class="logo-icon">E</div>
            <div class="logo-title">Edu Team</div>
            <div class="logo-sub">Student Record System</div>
        </div>

        <!-- Login form card -->
        <div class="login-card">
            <h1 class="card-title">Welcome 👋</h1>
            <p class="card-sub">Sign in to access your dashboard</p>

            <!-- Error alert - shown if login fails -->
            <?php if($error): ?>
                <div class="alert-error">
                    <!-- Warning icon -->
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <!-- Error message from PHP -->
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Login form - submits via POST to login.php -->
            <form method="POST" action="login.php">

                <!-- Email input field -->
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email"
                           placeholder="your@email.com"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                           required autofocus>
                </div>

                <!-- Password input field -->
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                           placeholder="Enter your password" required>
                </div>

                <!-- Submit button to sign in -->
                <button type="submit" class="btn-login">Sign In →</button>
            </form>
        </div>

        <!-- Footer with developer info -->
        <div class="login-footer">
            Developer: <span>Isha</span> | SRS-86 | Edu Team
        </div>
    </div>
</body>
</html>