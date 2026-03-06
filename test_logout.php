<?php
session_start();

echo "<h2>Logout Test</h2>";

// Check current session
echo "<h3>Current Session:</h3>";
if (isset($_SESSION['user_id'])) {
    echo "User ID: " . $_SESSION['user_id'] . "<br>";
    echo "User Name: " . $_SESSION['user_name'] . "<br>";
    echo "User Type: " . $_SESSION['user_type'] . "<br>";
    echo "<br><a href='frontend/logout.php'>Click here to logout</a>";
} else {
    echo "No active session<br>";
    echo "<a href='frontend/login.php'>Login</a>";
}

echo "<hr>";
echo "<h3>Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
?>
