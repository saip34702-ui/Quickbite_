<?php
// Start the session
session_start();

// Dummy credentials (Replace with database logic later)
$valid_email = "user@example.com";
$valid_password = "123456";

// Get POST data
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';


// Simple login logic
if ($email === $valid_email && $password === $valid_password) {
    $_SESSION['user'] = $email;
    echo "<h2>Login successful!</h2>";
    echo "<p>Welcome, $email!</p>";
    echo "<a href='logout.php'>Logout</a>";
} else {
    echo "<h2 style='color:red;'>Login failed!</h2>";
    echo "<p>Invalid email or password.</p>";
    echo "<a href='login.html'>Try again</a>";
}
?>
