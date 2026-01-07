<?php
session_start();
session_unset(); // Unset all session variables
session_destroy(); // Destroy the session

// Redirect to faculty login page
header("Location: faculty-login.php");
exit();
?>
