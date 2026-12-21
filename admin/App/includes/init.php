<?php
/**
 * This file handles basic initialization for all secure admin pages.
 *
 * - Starts the session with secure parameters.
 * - Sets security headers.
 * - Checks for user authentication and session security (timeout, user agent).
 * - Includes the database connection.
 * - Ensures a CSRF token is available in the session.
 * - Defines user variables for the views.
 */

// Enforce strict error reporting during development
ini_set('display_errors', 1);
error_reporting(E_ALL);

// --- Secure Session Start ---
if (session_status() === PHP_SESSION_NONE) {
    // Set more secure session cookie parameters
    $cookieParams = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => $cookieParams['lifetime'],
        'path' => $cookieParams['path'],
        'domain' => $cookieParams['domain'],
        'secure' => isset($_SERVER['HTTPS']), // Only send cookie over HTTPS
        'httponly' => true, // Prevent client-side script access
        'samesite' => 'Lax' // PHP 7.3+
    ]);
    session_start();
}

// --- Security Headers ---
// Prevent Clickjacking
header("X-Frame-Options: DENY");
// Prevent Content-Type Sniffing
header("X-Content-Type-Options: nosniff");
// A basic Content Security Policy to enhance security.
// Allows inline scripts for UI components like TinyMCE and ECharts initializers.
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com;");

// --- Authentication and Session Security Check ---
$is_logged_in = isset($_SESSION['user_id']);
$logout_reason = null;

if ($is_logged_in) {
    // 1. Session Inactivity Timeout (e.g., 30 minutes)
    $session_duration = 1800;
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $session_duration) {
        $logout_reason = "For your security, you have been logged out due to inactivity.";
        $is_logged_in = false;
    } else {
        $_SESSION['last_activity'] = time(); // Update last activity time on each page load
    }

    // 2. Session Hijacking Protection (bind session to User Agent)
    if ($is_logged_in && isset($_SESSION['user_agent']) && $_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
        $logout_reason = "Session validation failed. Please log in again.";
        $is_logged_in = false;
    }
}

// If any security check fails, destroy the session and redirect to the login page.
if (!$is_logged_in) {
    $_SESSION = [];
    session_destroy();
    session_start();
    if ($logout_reason) {
        $_SESSION['status_message'] = $logout_reason;
    }
    header('Location: /admin/index.php');
    exit();
}

// Include the database connection
require_once __DIR__ . '/../../includes/db.php';

// Generate a CSRF token if one doesn't exist for the session.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// User info for display in header
$user_fullname = htmlspecialchars($_SESSION['user_fullname'] ?? 'Admin');