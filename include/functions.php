<?php

// Database connection (assuming $conn is available globally or passed)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Logs a page visit to the database.
 *
 * @param mysqli $conn The database connection object.
 * @param string $page_slug The slug of the page being visited (e.g., 'home', 'news-details').
 * @return bool True on success, false on failure.
 */
function log_page_visit(mysqli $conn, string $page_slug): bool {
    $stmt = $conn->prepare("INSERT INTO page_visits (page_slug) VALUES (?)");
    if ($stmt === false) {
        // Handle error, e.g., log to an error file
        error_log("Failed to prepare statement for page visit logging: " . $conn->error);
        return false;
    }

    $stmt->bind_param("s", $page_slug);
    $success = $stmt->execute();
    if (!$success) {
        error_log("Failed to execute statement for page visit logging: " . $stmt->error);
    }
    $stmt->close();
    return $success;
}
/**
 * Fetches the total number of visits for a specific page or all pages.
 *
 * @param mysqli $conn The database connection object.
 * @param string|null $page_slug Optional. The name of the page to get visits for. If null, returns total visits for all pages.
 * @return int The total number of visits.
 */
function get_page_visits(mysqli $conn, ?string $page_slug = null): int {
    $sql = "SELECT COUNT(*) AS total_visits FROM page_visits";
    if (!empty($page_slug)) {
        $sql .= " WHERE page_slug = ?";
    }

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        error_log("Failed to prepare statement for get_page_visits: " . $conn->error);
        return 0;
    }

    if (!empty($page_slug)) {
        $stmt->bind_param("s", $page_slug);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    return (int) ($row['total_visits'] ?? 0);
}

/**
 * Increments the view count for a specific content item (project, news, etc.).
 * Uses a session to prevent incrementing on every page refresh by the same user.
 *
 * @param mysqli $conn The database connection object.
 * @param string $table The name of the table (e.g., 'projects', 'news_articles').
 * @param int $id The ID of the item.
 * @return bool True if the view was counted, false otherwise.
 */
function increment_view_count(mysqli $conn, string $table, int $id): bool {
    // Whitelist of allowed table names to prevent SQL injection
    $allowed_tables = ['projects', 'council_meetings', 'news_articles', 'press_releases', 'governor_visitations'];
    if (!in_array($table, $allowed_tables, true)) {
        error_log("Invalid table name provided to increment_view_count: " . $table);
        return false;
    }

    $session_key = 'viewed_' . $table;

    // Check if the user has already viewed this item in this session
    if (isset($_SESSION[$session_key]) && in_array($id, $_SESSION[$session_key])) {
        return false; // View not counted
    }

    // Increment view count in the database
    $sql = "UPDATE `{$table}` SET views = views + 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        error_log("Failed to prepare statement for view count increment: " . $conn->error);
        return false;
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Mark this item as viewed for the current session
    if (!isset($_SESSION[$session_key])) {
        $_SESSION[$session_key] = [];
    }
    $_SESSION[$session_key][] = $id;

    return true; // View was counted
}
?>