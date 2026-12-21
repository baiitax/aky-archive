<?php
/**
 * This partial file is responsible for displaying session-based feedback messages.
 * It should be included in pages where feedback needs to be shown to the user.
 * It checks for 'status_message' (for success) and 'error_message' (for errors)
 * in the $_SESSION, displays them using Bootstrap 5 alert components, and then
 * unsets them to prevent them from showing on subsequent page loads.
 */

// Display Status/Success Message
if (isset($_SESSION['status_message'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
    echo htmlspecialchars($_SESSION['status_message']);
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
    unset($_SESSION['status_message']);
}

// Display Error Message
if (isset($_SESSION['error_message'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
    echo htmlspecialchars($_SESSION['error_message']);
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
    unset($_SESSION['error_message']);
}
?>