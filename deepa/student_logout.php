<?php
// ============================================
// FILE:        student_logout.php
// DEVELOPER:   Deepa Thapa | SRS-84
// PROJECT:     Edu Team – Student Record System
// LAYER:       Middle Layer
// DESCRIPTION: Destroys all session data
//              and redirects to login page
// ============================================

// Middle Layer: Start and destroy session
session_start();
session_destroy();

// Redirect to login page after logout
header('Location: student_login.php');
exit();
?>