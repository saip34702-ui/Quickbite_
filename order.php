<?php
session_start();
require 'config.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate inputs
    $name = trim($_POST['custName'] ?? '');
    $phone = trim($_POST['custPhone'] ?? '');
    $address = trim($_POST['custAddress'] ?? '');

    if (empty($name)) {
        $errors[] = 'Name is required.';
    }
    if (empty($phone)) {
        $errors[] = 'Phone number is required.';
    }
    if (empty($address)) {
        $errors[] = 'Delivery address is required.';
    }

    if (!$errors) {
        // Insert order into database securely using prepared statements
        $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, created_at) VALUES (?, ?, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("sss", $name, $phone, $address);
            if ($stmt->execute()) {
                $success = 'Your order has been placed successfully!';
                $_SESSION['cart'] = []; // Optional: clear user's cart
            } else {
                $errors[] = "Order failed: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }
}
?>
