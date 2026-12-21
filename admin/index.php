<?php
/**
 * Main entry point for the admin area.
 *
 * This file checks if the user is logged in. If they are, it redirects
 * them to the main application dashboard. If not, it redirects them to
 * the login page. This simplifies the application flow and ensures
 * unauthenticated users always see the login page.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header('Location: App/index.php');
    exit();
} else {
    header('Location: index-2.php');
    exit();
}
