<?php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include './init/init.php'; // Include DB connection

// Get meeting ID from query string
$meetingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($meetingId > 0) {
    // Fetch the PDF path from the database
    $sql = "SELECT pdf_path FROM council_meetings WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $meetingId);
    $stmt->execute();
    $result = $stmt->get_result();
    $meeting_to_download = $result->fetch_assoc();
    $stmt->close();

    if ($meeting_to_download && !empty($meeting_to_download['pdf_path'])) {
        // The view counter has been moved to the details page to avoid confusion.
        // This script now only handles the redirection to the PDF.
        // Redirect to the PDF file
        header('Location: ' . $meeting_to_download['pdf_path']);
        exit;
    }
}

// If meeting not found or no PDF, redirect to the meetings page
header('Location: council-meetings.php');
exit;