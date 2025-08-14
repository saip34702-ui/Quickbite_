<?php
session_start();
require 'config.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize & validate inputs
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $confirmPass = $_POST['confirmPassword'] ?? '';

    // Full Name: only letters and spaces
    if (!strlen($name) || !preg_match("/^[a-zA-Z ]+$/", $name)) {
        $errors['name'] = "Enter a valid full name (letters & spaces only).";
    }

    // Email: format validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Enter a valid email address.";
    }

    // Phone: digits only, e.g., 10 digits (adjust as needed)
    if (!preg_match("/^[0-9]+$/", $phone)) {
        $errors['phone'] = "Phone number must contain only digits.";
    }

    // Password length
    if (strlen($pass) < 6) {
        $errors['password'] = "Password must be at least 6 characters long.";
    }

    // Password confirmation
    if ($pass !== $confirmPass) {
        $errors['confirmPassword'] = "Passwords do not match.";
    }

    // If no errors, proceed with database insertion
    if (empty($errors)) {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (fullname, email, phone, password_hash) VALUES (?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssss", $name, $email, $phone, $hashed);
            if ($stmt->execute()) {
                header("Location: success.php");
                exit;
            } else {
                $errors['general'] = "Sign up failed. Please try again.";
            }
            $stmt->close();
        } else {
            $errors['general'] = "Database error: Unable to prepare statement.";
        }
    }
}
?>

<!-- HTML form (same structure as before) -->
<!DOCTYPE html>
<html lang="en">
<head><!-- head content --></head>
<body>
  <!-- existing form HTML -->
  <?php if (!empty($errors)): ?>
    <ul class="error-list">
      <?php foreach ($errors as $msg): ?>
        <li><?= htmlspecialchars($msg) ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</body>
</html>
