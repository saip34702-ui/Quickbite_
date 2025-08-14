<?php
require 'vendor/autoload.php';  // Autoload PHPMailer via Composer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize & validate
    $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    if (empty($name))    $errors[] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if (empty($subject)) $errors[] = 'Please enter a subject.';
    if (empty($message)) $errors[] = 'Please enter a message.';

    if (empty($errors)) {
        $mail = new PHPMailer(true);
        try {
            // SMTP configuration (adjust to your server)
            $mail->isSMTP();
            $mail->Host       = 'smtp.example.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'your_username';
            $mail->Password   = 'your_password';
            $mail->SMTPSecure = 'tls';   // or 'ssl'
            $mail->Port       = 587;

            // Message settings
            $mail->setFrom($email, $name);
            $mail->addAddress('owner@quickbite.com', 'QuickBite Admin');
            $mail->isHTML(false);
            $mail->Subject = "Contact Form: $subject";
            $mail->Body    = "Name: $name\nEmail: $email\n\nMessage:\n$message";

            $mail->send();
            $success = 'Your message has been sent successfully. Thank you!';
        } catch (Exception $e) {
            $errors[] = "Mailer Error: " . $mail->ErrorInfo;
        }
    }
}
?>
