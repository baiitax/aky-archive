<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'editor'])) {
    $_SESSION['error_message'] = "You do not have permission to perform this action.";
    header('Location: ../press-releases.php');
    exit();
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/FileUpload.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';

if (empty($action) || empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
    $_SESSION['error_message'] = "Invalid request or token.";
    header('Location: ../press-releases.php');
    exit();
}

function get_post_data() {
    $data = [];
    $data['title'] = trim($_POST['title'] ?? '');
    $data['content'] = $_POST['content'] ?? '';
    $data['release_date'] = $_POST['release_date'] ?? null;
    return $data;
}

$uploader = new FileUpload(__DIR__ . '/../../../');
$allowed_images = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

switch ($action) {
    case 'create':
        $data = get_post_data();
        if (empty($data['title']) || empty($data['release_date'])) {
            $_SESSION['error_message'] = "Title and Release Date are required.";
            header('Location: ../add-press-release.php');
            exit();
        }

        $data['featured_image'] = $uploader->handle('featured_image', 'press', $allowed_images);
        $data['pdf_path'] = $uploader->handle('pdf_path', 'pdfs', ['pdf']);
        $data['gallery'] = $uploader->handleGallery('gallery', 'press/gallery', $allowed_images);

        // If handle() returns null, an error occurred and was set in the session.
        if ($data['featured_image'] === null || $data['pdf_path'] === null || $data['gallery'] === null) {
            // Redirect back to the form, the error message is already in the session.
            header('Location: ../add-press-release.php');
            exit();
        }
        $stmt = $conn->prepare("INSERT INTO press_releases (title, content, release_date, featured_image, pdf_path, gallery) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $data['title'], $data['content'], $data['release_date'], $data['featured_image'], $data['pdf_path'], $data['gallery']);

        if ($stmt->execute()) {
            $_SESSION['status_message'] = "Press Release created successfully.";
        } else {
            $_SESSION['error_message'] = "Error creating press release: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'update':
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['error_message'] = "Invalid press release ID.";
            header('Location: ../press-releases.php');
            exit();
        }

        $data = get_post_data();
        if (empty($data['title']) || empty($data['release_date'])) {
            $_SESSION['error_message'] = "Title and Release Date are required.";
            header('Location: ../edit-press-release.php?id=' . $id);
            exit();
        }

        $stmt_current = $conn->prepare("SELECT featured_image, pdf_path, gallery FROM press_releases WHERE id = ?");
        $stmt_current->bind_param("i", $id);
        $stmt_current->execute();
        $current_files = $stmt_current->get_result()->fetch_assoc();
        $stmt_current->close();

        $data['featured_image'] = $uploader->handle('featured_image', 'press', $allowed_images, $current_files['featured_image'] ?? '');
        $data['pdf_path'] = $uploader->handle('pdf_path', 'pdfs', ['pdf'], $current_files['pdf_path'] ?? '');
        $data['gallery'] = $uploader->handleGallery('gallery', 'press/gallery', $allowed_images, $current_files['gallery'] ?? '[]');

        // If handle() returns null, an error occurred and was set in the session.
        if ($data['featured_image'] === null || $data['pdf_path'] === null || $data['gallery'] === null) {
            // Redirect back to the form, the error message is already in the session.
            header('Location: ../edit-press-release.php?id=' . $id);
            exit();
        }

        $stmt = $conn->prepare("UPDATE press_releases SET title = ?, content = ?, release_date = ?, featured_image = ?, pdf_path = ?, gallery = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("ssssssi", $data['title'], $data['content'], $data['release_date'], $data['featured_image'], $data['pdf_path'], $data['gallery'], $id);

        if ($stmt->execute()) {
            $_SESSION['status_message'] = "Press Release updated successfully.";
        } else {
            $_SESSION['error_message'] = "Error updating press release: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'delete':
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['error_message'] = "Invalid press release ID.";
            header('Location: ../press-releases.php');
            exit();
        }

        // Fetch file paths to delete them from the server
        $stmt_files = $conn->prepare("SELECT featured_image, pdf_path, gallery FROM press_releases WHERE id = ?");
        $stmt_files->bind_param("i", $id);
        $stmt_files->execute();
        $files = $stmt_files->get_result()->fetch_assoc();
        $stmt_files->close();

        if ($files) {
            $uploader->delete($files['featured_image']);
            $uploader->delete($files['pdf_path']);
            $uploader->delete($files['gallery']);
        }

        $stmt = $conn->prepare("DELETE FROM press_releases WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['status_message'] = "Press Release deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error deleting press release: " . $stmt->error;
        }
        $stmt->close();
        break;

    default:
        $_SESSION['error_message'] = "Invalid action specified.";
        break;
}

$conn->close();
header('Location: ../press-releases.php');
exit();