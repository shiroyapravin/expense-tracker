<?php
// logout.php - Script to safely log out the user

// Resume the session
session_start();

// Unset all of the session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect back to home page
header("Location: index.html");
exit();
?>
