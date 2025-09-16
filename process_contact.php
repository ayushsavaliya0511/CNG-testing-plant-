<?php
session_start();
require_once 'config.php';

// Include PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die(json_encode(['status' => 'error', 'message' => 'Invalid CSRF token']));
    }

    // Sanitize inputs
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Validate inputs
    if (!$name || !$email || !$subject || !$message || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die(json_encode(['status' => 'error', 'message' => 'All fields are required and email must be valid']));
    }

    // Store in database
    try {
        $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
    } catch (PDOException $e) {
        die(json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]));
    }

    // Initialize PHPMailer
    $mail = new PHPMailer(true);

    try {
        // SMTP setup
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'testinfopixal.09@gmail.com';      // Your Gmail
        $mail->Password = 'fyksbnoelqkalego';                // App password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // -----------------------------------------
        // 1. Send notification to admin
        // -----------------------------------------
        $mail->setFrom('testinfopixal.09@gmail.com', 'CNG Website Contact');
        $mail->addAddress('testinfopixal.09@gmail.com', 'Admin');
        $mail->addReplyTo($email, $name);

        $mail->Subject = "Contact Form: $subject";
        $mail->Body    = "New contact form submission:\n\n"
                       . "Name: $name\n"
                       . "Email: $email\n"
                       . "Subject: $subject\n\n"
                       . "Message:\n$message";

        $mail->send();

        // -----------------------------------------
        // 2. Send thank you email to user
        // -----------------------------------------
        $mail->clearAddresses();
        $mail->addAddress($email, $name);
        $mail->Subject = "Thank you for contacting us!";
        $mail->Body    = "Dear $name,\n\n"
                       . "Thank you for reaching out to us regarding '$subject'. We have received your message and will get back to you shortly.\n\n"
                       . "Best regards,\nCNG Testing Plant Team\n\n"
                       . "----------------------------------------\n"
                       . "This is an automated email. Please do not reply.";

        $mail->send();

        echo json_encode(['status' => 'success', 'message' => 'Thank you! Your message has been sent.']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Mail error: ' . $mail->ErrorInfo]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
