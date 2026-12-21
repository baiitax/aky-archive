<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'editor'])) {
    $_SESSION['error_message'] = "You do not have permission to perform this action.";
    header('Location: ../news.php');
    exit();
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/FileUpload.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';

if (empty($action) || empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
    $_SESSION['error_message'] = "Invalid request or token.";
    header('Location: ../news.php');
    exit();
}

$uploader = new FileUpload(__DIR__ . '/../../../');
$allowed_images = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

switch ($action) {
    case 'create':
        $title = trim($_POST['title'] ?? '');
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = $_POST['content'] ?? '';
        $category = trim($_POST['category'] ?? '');
        $author_id = filter_input(INPUT_POST, 'author_id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? 'draft';
        $published_at = $_POST['published_at'] ?? null;

        if (empty($title) || !$author_id) {
           $_SESSION['error_message'] = "Title and Author are required.";
            header('Location: ../add-news.php');
            exit();
        }

        if ($status === 'published' && empty($published_at)) {
            $published_at = date('Y-m-d H:i:s');
        } elseif (empty($published_at)) {
            $published_at = null;
        }

        $featured_image = $uploader->handle('featured_image', 'news', $allowed_images);

        if ($featured_image === null) {
            header('Location: ../add-news.php');
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO news_articles (title, excerpt, content, featured_image, category, author_id, status, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssiss", $title, $excerpt, $content, $featured_image, $category, $author_id, $status, $published_at);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Article created successfully.";
        } else {
            $_SESSION['error_message'] = "Error creating article: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'update':
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $title = trim($_POST['title'] ?? '');
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = $_POST['content'] ?? '';
        $category = trim($_POST['category'] ?? '');
        $author_id = filter_input(INPUT_POST, 'author_id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? 'draft';
        $published_at = $_POST['published_at'] ?? null;

        if (!$id || empty($title) || !$author_id) {
            $_SESSION['error_message'] = "Invalid data provided.";
            header('Location: ../news.php');
            exit();
        }
        
        // Fetch current image path
        $stmt_current = $conn->prepare("SELECT featured_image FROM news_articles WHERE id = ?");
        $stmt_current->bind_param("i", $id);
        $stmt_current->execute();
        $current_image = $stmt_current->get_result()->fetch_assoc()['featured_image'] ?? '';
        $stmt_current->close();

        if ($status === 'published' && empty($published_at)) {
            $published_at = date('Y-m-d H:i:s');
        } elseif (empty($published_at)) {
            $published_at = null;
        }

        $featured_image = $uploader->handle('featured_image', 'news', $allowed_images, $current_image);

        if ($featured_image === null) {
            header('Location: ../edit-news.php?id=' . $id);
            exit();
        }

        $stmt = $conn->prepare("UPDATE news_articles SET title = ?, excerpt = ?, content = ?, featured_image = ?, category = ?, author_id = ?, status = ?, published_at = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("sssssissi", $title, $excerpt, $content, $featured_image, $category, $author_id, $status, $published_at, $id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Article updated successfully.";
        } else {
            $_SESSION['error_message'] = "Error updating article: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'delete':
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['error_message'] = "Invalid article ID.";
            header('Location: ../news.php');
            exit();
        }

        // Fetch and delete the associated image file
        $stmt_img = $conn->prepare("SELECT featured_image FROM news_articles WHERE id = ?");
        $stmt_img->bind_param("i", $id);
        $stmt_img->execute();
        $image_path = $stmt_img->get_result()->fetch_assoc()['featured_image'] ?? '';
        $stmt_img->close();

        $uploader->delete($image_path);

        $stmt = $conn->prepare("DELETE FROM news_articles WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Article deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error deleting article: " . $stmt->error;
        }
        $stmt->close();
        break;

    default:
        $_SESSION['error_message'] = "Invalid action specified.";
        break;
}

$conn->close();
header('Location: ../news.php');
exit();