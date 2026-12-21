<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location: forgot-password.php');
    exit();
}

// --- CSRF Token Validation ---
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $_SESSION['error_message'] = "Invalid request. Please try again.";
    header('Location: forgot-password.php');
    exit();
}

$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_message'] = "Invalid email format.";
    header('Location: forgot-password.php');
    exit();
}

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $user_id = $user['id'];

    // Generate a secure, unique token
    $token = bin2hex(random_bytes(50));

    // Set an expiration date (e.g., 1 hour from now)
    $expires = new DateTime('now + 1 hour');
    $expires_str = $expires->format('Y-m-d H:i:s');

    // Store the token and expiration in the database
    $update_stmt = $conn->prepare("UPDATE users SET password_reset_token = ?, password_reset_expires = ? WHERE id = ?");
    $update_stmt->bind_param("ssi", $token, $expires_str, $user_id);
    $update_stmt->execute();

    if ($update_stmt->affected_rows > 0) {
        // --- Send the email ---
        // IMPORTANT: For a real application, use a library like PHPMailer for reliability.
        // The native mail() function often fails on local servers without configuration.
        $reset_link = "http://localhost/admin/reset-password.php?token=" . $token;
        $subject = "Password Reset Request";
        $message = "Click the following link to reset your password:\n\n";
        $message .= $reset_link;
        $headers = 'From: no-reply@kanoarchive.com' . "\r\n" .
                   'Reply-To: no-reply@kanoarchive.com' . "\r\n" .
                   'X-Mailer: PHP/' . phpversion();

                   
    }
}

// For security, always show a success message, even if the email doesn't exist.
// This prevents user enumeration.
$_SESSION['status_message'] = "If an account with that email exists, a password reset link has been sent.";
header('Location: forgot-password.php');
exit();