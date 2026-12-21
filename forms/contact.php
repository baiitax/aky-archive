<?php
/**
 * This file handles the contact form submission.
 * It requires a database connection.
 */

// Set the path to the database connection file.
$db_path = __DIR__ . '/../admin/includes/db.php';

if (file_exists($db_path)) {
    require_once $db_path;
} else {
    http_response_code(500);
    die("Database configuration not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Basic validation
    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($subject) || empty($message)) {
        http_response_code(400);
        die("Please fill all fields correctly.");
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        echo "OK";
    } else {
        http_response_code(500);
        echo "Something went wrong. Please try again later.";
    }

    $stmt->close();
    $conn->close();
}