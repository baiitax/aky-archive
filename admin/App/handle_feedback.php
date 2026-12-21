<?php
require_once __DIR__ . '/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $_SESSION['feedback_error'] = 'Please fill in all fields.';
        header('Location: ../contact.php');
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['feedback_error'] = 'Invalid email format.';
        header('Location: ../contact.php');
        exit();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);

        $_SESSION['feedback_success'] = 'Thank you for your feedback! It has been sent successfully.';
    } catch (PDOException $e) {
        // In a real app, you would log this error.
        $_SESSION['feedback_error'] = 'Sorry, there was an error sending your message. Please try again later.';
    }

    header('Location: ../contact.php');
    exit();
} else {
    // Not a POST request
    header('Location: ../contact.php');
    exit();
}