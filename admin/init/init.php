<?php
/**
 * This file handles basic initialization for secure admin pages.
 *
 * - Starts the session if not already started.
 * - Checks for user authentication and redirects to login if not authenticated.
 * - Performs basic session security checks.
 * - Includes the database connection.
 * - Ensures a CSRF token is available in the session.
 */

// Enforce strict error reporting during development
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start session if it's not already active
if (session_status() === PHP_SESSION_NONE) {
    // Set session cookie parameters for better security
    session_set_cookie_params(0, '/', '', isset($_SERVER['HTTPS']), true);
    session_start();
}

// Check if the user is logged in. If not, redirect to the login page.
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Basic session security: check for timeout
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) { // 30-minute timeout
    session_unset();
    session_destroy();
    header('Location: ../index.php?timeout=1');
    exit();
}
$_SESSION['last_activity'] = time();

// Include the database connection
require_once __DIR__ . '/../../includes/db.php';

// Generate a CSRF token if one doesn't exist for the session.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}