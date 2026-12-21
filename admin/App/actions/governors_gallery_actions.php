<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'editor'])) {
    $_SESSION['error_message'] = "You do not have permission to perform this action.";
    header('Location: ../governors-gallery.php');
    exit();
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/FileUpload.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';

if (empty($action) || empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
    $_SESSION['error_message'] = "Invalid request or token.";
    header('Location: ../governors-gallery.php');
    exit();
}

$uploader = new FileUpload(__DIR__ . '/../../../');
$allowed_images = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

switch ($action) {
    case 'create':
        if (!isset($_FILES['images']) || !is_array($_FILES['images']['name'])) {
            $_SESSION['error_message'] = "No images were uploaded.";
            header('Location: ../add-governor-gallery.php');
            exit();
        }

        $titles = $_POST['titles'] ?? [];
        $descriptions = $_POST['descriptions'] ?? [];
        $image_count = count($_FILES['images']['name']);
        $success_count = 0;

        for ($i = 0; $i < $image_count; $i++) {
            if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            $title = trim($titles[$i] ?? 'Untitled');
            $description = trim($descriptions[$i] ?? '');

            // Use the FileUpload class to handle the upload for each image in the array
            $image_path = $uploader->handle('images', 'gallery', $allowed_images, '', 5, $i);

            if ($image_path) {
                $stmt = $conn->prepare("INSERT INTO governors_gallery (title, description, image_path) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $title, $description, $image_path);
                if ($stmt->execute()) {
                    $success_count++;
                }
                $stmt->close();
            }
        }

        if ($success_count > 0) {
            $_SESSION['status_message'] = "$success_count image(s) uploaded successfully.";
        } else {
            $_SESSION['error_message'] = "No images were successfully uploaded. Please check file types and sizes.";
        }
        break;

    case 'update':
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (!$id || empty($title)) {
            $_SESSION['error_message'] = "Invalid ID or title.";
            header('Location: ../governors-gallery.php');
            exit();
        }

        $stmt_current = $conn->prepare("SELECT image_path FROM governors_gallery WHERE id = ?");
        $stmt_current->bind_param("i", $id);
        $stmt_current->execute();
        $current_image = $stmt_current->get_result()->fetch_assoc()['image_path'] ?? '';
        $stmt_current->close();

        $image_path = $uploader->handle('image', 'gallery', $allowed_images, $current_image);

        if ($image_path === null) {
            header('Location: ../edit-governor-gallery.php?id=' . $id);
            exit();
        }

        $stmt = $conn->prepare("UPDATE governors_gallery SET title = ?, description = ?, image_path = ? WHERE id = ?");
        $stmt->bind_param("sssi", $title, $description, $image_path, $id);

        if ($stmt->execute()) {
            $_SESSION['status_message'] = "Gallery item updated successfully.";
        } else {
            $_SESSION['error_message'] = "Error updating gallery item: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'delete':
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['error_message'] = "Invalid ID.";
            break;
        }

        $stmt_img = $conn->prepare("SELECT image_path FROM governors_gallery WHERE id = ?");
        $stmt_img->bind_param("i", $id);
        $stmt_img->execute();
        $image_path = $stmt_img->get_result()->fetch_assoc()['image_path'] ?? '';
        $stmt_img->close();

        $stmt = $conn->prepare("DELETE FROM governors_gallery WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $uploader->delete($image_path);
            $_SESSION['status_message'] = "Image deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error deleting image or image not found.";
        }
        $stmt->close();
        break;

    default:
        $_SESSION['error_message'] = "Invalid action specified.";
        break;
}

$conn->close();
header('Location: ../governors-gallery.php');
exit();
?>