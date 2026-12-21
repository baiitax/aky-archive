<?php
/**
 * Database Connection
 *
 * This file establishes the connection to the database.
 * It's included by the core `init.php` file.
 */

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root'; // It's recommended to use a different user for production
$db_pass = getenv('DB_PASS') ?: '';     // Always use a strong password for production
$db_name = getenv('DB_NAME') ?: 'kano_archieve'; // Assuming this is your database name

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}