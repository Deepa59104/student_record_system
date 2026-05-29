<?php
// Start the session so we can access and destroy it
session_start();

// Destroy all session data to log the user out completely
session_destroy();

// Redirect back to the login page after logout
header('Location: login.php');
exit();
?>