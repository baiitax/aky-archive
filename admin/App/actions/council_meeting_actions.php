<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'editor'])) {
    $_SESSION['error_message'] = "You do not have permission to perform this action.";
    header('Location: ../council-meetings.php');
    exit();
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/FileUpload.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';

if (empty($action) || empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
    $_SESSION['error_message'] = "Invalid request or token.";
    header('Location: ../council-meetings.php');
    exit();
}

function get_post_data() {
    $data = [];
    $data['title'] = trim($_POST['title'] ?? '');
    $data['description'] = $_POST['description'] ?? '';
    $data['date'] = $_POST['date'] ?? null;
    $data['video'] = trim($_POST['video'] ?? '');
    return $data;
}

$uploader = new FileUpload(__DIR__ . '/../../../');
$allowed_images = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

switch ($action) {
    case 'create':
        $data = get_post_data();
        if (empty($data['title']) || empty($data['date'])) {
            $_SESSION['error_message'] = "Title and Date are required.";
            header('Location: ../add-council-meeting.php');
            exit();
        }

        $data['featured_image'] = $uploader->handle('featured_image', 'meetings', $allowed_images);
        $data['pdf_path'] = $uploader->handle('pdf_path', 'pdfs', ['pdf']);
        $data['gallery'] = $uploader->handleGallery('gallery', 'meetings/gallery', $allowed_images);

        if ($data['featured_image'] === null || $data['pdf_path'] === null || $data['gallery'] === null) {
            header('Location: ../add-council-meeting.php');
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO council_meetings (title, description, date, featured_image, pdf_path, video, gallery) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $data['title'], $data['description'], $data['date'], $data['featured_image'], $data['pdf_path'], $data['video'], $data['gallery']);

        if ($stmt->execute()) {
            $_SESSION['status_message'] = "Council Meeting created successfully.";
        } else {
            $_SESSION['error_message'] = "Error creating meeting: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'update':
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['error_message'] = "Invalid meeting ID.";
            header('Location: ../council-meetings.php');
            exit();
        }

        $data = get_post_data();
        if (empty($data['title']) || empty($data['date'])) {
            $_SESSION['error_message'] = "Title and Date are required.";
            header('Location: ../edit-council-meeting.php?id=' . $id);
            exit();
        }

        $stmt_current = $conn->prepare("SELECT featured_image, pdf_path, gallery FROM council_meetings WHERE id = ?");
        $stmt_current->bind_param("i", $id);
        $stmt_current->execute();
        $current_files = $stmt_current->get_result()->fetch_assoc();
        $stmt_current->close();

        $data['featured_image'] = $uploader->handle('featured_image', 'meetings', $allowed_images, $current_files['featured_image'] ?? '');
        $data['pdf_path'] = $uploader->handle('pdf_path', 'pdfs', ['pdf'], $current_files['pdf_path'] ?? '');
        $data['gallery'] = $uploader->handleGallery('gallery', 'meetings/gallery', $allowed_images, $current_files['gallery'] ?? '[]');

        if ($data['featured_image'] === null || $data['pdf_path'] === null || $data['gallery'] === null) {
            header('Location: ../edit-council-meeting.php?id=' . $id);
            exit();
        }

        $stmt = $conn->prepare("UPDATE council_meetings SET title = ?, description = ?, date = ?, featured_image = ?, pdf_path = ?, video = ?, gallery = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("sssssssi", $data['title'], $data['description'], $data['date'], $data['featured_image'], $data['pdf_path'], $data['video'], $data['gallery'], $id);

        if ($stmt->execute()) {
            $_SESSION['status_message'] = "Council Meeting updated successfully.";
        } else {
            $_SESSION['error_message'] = "Error updating meeting: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'delete':
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['error_message'] = "Invalid meeting ID.";
            header('Location: ../council-meetings.php');
            exit();
        }

        $stmt_files = $conn->prepare("SELECT featured_image, pdf_path, gallery FROM council_meetings WHERE id = ?");
        $stmt_files->bind_param("i", $id);
        $stmt_files->execute();
        $files = $stmt_files->get_result()->fetch_assoc();
        $stmt_files->close();

        if ($files) {
            $uploader->delete($files['featured_image']);
            $uploader->delete($files['pdf_path']);
            $uploader->delete($files['gallery']);
        }

        $stmt = $conn->prepare("DELETE FROM council_meetings WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $_SESSION['status_message'] = "Council Meeting deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error deleting meeting: " . $stmt->error;
        }
        $stmt->close();
        break;

    default:
        $_SESSION['error_message'] = "Invalid action specified.";
        break;
}

$conn->close();
header('Location: ../council-meetings.php');
exit();