<?php
require_once 'backend/config.php';

$conn = getDBConnection();

// Generate proper password hash
$password = 'password123';
$hash = password_hash($password, PASSWORD_DEFAULT);

// Update both users
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE email IN ('customer@test.com', 'agency@test.com')");
$stmt->bind_param("s", $hash);

if ($stmt->execute()) {
    echo "Passwords updated successfully!\n";
    echo "Hash used: " . $hash . "\n";
} else {
    echo "Error updating passwords: " . $conn->error . "\n";
}

// Verify
$result = $conn->query("SELECT email, password FROM users");
while ($row = $result->fetch_assoc()) {
    echo "\nEmail: " . $row['email'];
    echo "\nPassword hash: " . $row['password'];
    echo "\nVerify test: " . (password_verify('password123', $row['password']) ? 'PASS' : 'FAIL') . "\n";
}
?>
