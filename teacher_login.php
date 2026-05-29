<?php
// Start the session so we can store login data in $_SESSION
session_start();

// Initialize error message as empty string
$error = "";

// Handle form submission when the Login button is clicked
if(isset($_POST['login'])) {

    // Retrieve and sanitize email and password from POST data
    $email    = trim($_POST['teacher_email'] ?? '');
    $password = trim($_POST['teacher_password'] ?? '');

    // Hardcoded credential check — replace with a DB query for production use
    if($email == "sita@email.com" && $password == "sita123") {

        // Store the teacher's ID and name in the session for use across pages
        $_SESSION['teacher_id']   = 1;
        $_SESSION['teacher_name'] = "Sita";

        // Redirect to the teacher dashboard on successful login
        header("Location: teacher_list.php");
        exit();

    } else {
        // Set error message to display on the form if credentials are wrong
        $error = "Wrong Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Login</title>

<!-- Google Font: Plus Jakarta Sans for clean, modern typography -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
/* ── Reset & Base ──────────────────────────────────────────── */
*{margin:0;padding:0;box-sizing:border-box;}

/* Center the login box both vertically and horizontally */
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#f5f3ff;
    font-family:'Plus Jakarta Sans',sans-serif;
}

/* ── Login Card ────────────────────────────────────────────── */
.box{
    width:430px;
    background:#ffffff;
    padding:42px;
    border-radius:24px;
    border:1px solid #ddd6fe;
    box-shadow:0 8px 24px rgba(0,0,0,0.08);
}

/* ── Branding & Headings ───────────────────────────────────── */
.logo{
    text-align:center;
    color:#7c3aed;
    font-weight:800;
    margin-bottom:10px;
    font-size:18px;
}

h1{
    text-align:center;
    color:#1e1b4b;
    margin-bottom:12px;
    font-size:42px;
    font-weight:800;
}

/* Subtitle / helper text below the heading */
.sub{
    text-align:center;
    color:#6b7280;
    margin-bottom:26px;
    font-size:14px;
}

/* ── Form Inputs ───────────────────────────────────────────── */
input{
    width:100%;
    padding:15px;
    margin-bottom:18px;
    border:1px solid #ddd6fe;
    border-radius:12px;
    font-size:16px;
    color:#111827;
}

/* ── Submit Button ─────────────────────────────────────────── */
/* Purple gradient button spanning full card width */
button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#7c3aed,#a855f7);
    color:white;
    font-size:18px;
    font-weight:800;
    cursor:pointer;
}

/* ── Error Alert Banner ────────────────────────────────────── */
.error{
    background:#fee2e2;
    color:#991b1b;
    padding:12px;
    border-radius:10px;
    text-align:center;
    margin-bottom:18px;
}
</style>
</head>

<body>

<!-- ── Login Card ───────────────────────────────────────────── -->
<div class="box">

    <!-- App branding / logo area -->
    <div class="logo">🎓 Edu Team</div>

    <h1>Teacher Login</h1>

    <div class="sub">Login using your teacher account</div>

    <!-- Show error banner if login credentials were incorrect -->
    <?php if($error != ""): ?>
    <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Login form — POST method; autocomplete off for security -->
    <form method="POST" autocomplete="off">

        <!-- Email input field -->
        <input type="text" name="teacher_email" placeholder="Enter Teacher Email" required>

        <!-- Password input field -->
        <input type="password" name="teacher_password" placeholder="Enter Teacher Password" required>

        <!-- name="login" is used by PHP (isset($_POST['login'])) to detect submission -->
        <button type="submit" name="login">Login</button>

    </form>

</div><!-- /.box -->

</body>
</html>