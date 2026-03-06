<?php
require_once '../backend/config.php';

// Clear all session data
session_unset();
session_destroy();

// Start a new session to show logout message
session_start();
$_SESSION['logout_message'] = 'You have been successfully logged out!';

// Redirect to home page
header('Location: index.php');
exit();
?>
