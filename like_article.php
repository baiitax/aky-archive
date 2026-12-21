<?php
session_start();
include 'include/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['article_id'])) {
    $article_id = (int)$_POST['article_id'];

    // Initialize the session array if it doesn't exist
    if (!isset($_SESSION['liked_articles'])) {
        $_SESSION['liked_articles'] = [];
    }

    // Only allow liking if the user hasn't liked this article in the current session
    if (!in_array($article_id, $_SESSION['liked_articles'])) {
        // Increment the likes in the database
        $update_sql = "UPDATE news_articles SET likes = likes + 1 WHERE id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("i", $article_id);
        $stmt->execute();
        $stmt->close();

        // Store the liked article ID in the session
        $_SESSION['liked_articles'][] = $article_id;
    }

    // Fetch the new total like count
    $select_sql = "SELECT likes FROM news_articles WHERE id = ?";
    $stmt = $conn->prepare($select_sql);
    $stmt->bind_param("i", $article_id);
    $stmt->execute();
    $article = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    echo json_encode(['success' => true, 'likes' => $article['likes']]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid Request']);
}
$conn->close();