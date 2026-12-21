<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/FileUpload.php';

// --- Security Checks ---
// Check if user is logged in and has appropriate role (e.g., admin or editor)
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'editor'])) {
    $_SESSION['error_message'] = "You do not have permission to perform this action.";
    header('Location: ../governor-visitations.php');
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';

if (empty($action) || empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
    $_SESSION['error_message'] = "Invalid request or token.";
    header('Location: ../governor-visitations.php');
    exit();
}

$uploader = new FileUpload(__DIR__ . '/../../../');
$allowed_images = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// --- Action: Create Visitation ---
if ($action === 'create') {
    $title = trim($_POST['title'] ?? '');
    $description = $_POST['description'] ?? '';
    $visitation_date = $_POST['visitation_date'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $video_url = trim($_POST['video_url'] ?? '');

    if (empty($title) || empty($visitation_date)) {
        $_SESSION['error_message'] = "Title and Visitation Date are required.";
        header('Location: ../add-governor-visitation.php');
        exit();
    }

    $featured_image_path = $uploader->handle('featured_image', 'visitations', $allowed_images);
    $gallery_json = $uploader->handleGallery('gallery', 'visitations/gallery', $allowed_images);

    if ($featured_image_path === null || $gallery_json === null) {
        header('Location: ../add-governor-visitation.php');
        exit();
    }

    $sql = "INSERT INTO governor_visitations (title, description, visitation_date, location, featured_image, video_url, gallery) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $title, $description, $visitation_date, $location, $featured_image_path, $video_url, $gallery_json);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Visitation added successfully.";
    } else {
        $_SESSION['error_message'] = "Error adding visitation: " . $stmt->error;
    }
    $stmt->close();
    header('Location: ../governor-visitations.php');
    exit();
}

// --- Action: Update Visitation ---
if ($action === 'update') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $title = trim($_POST['title'] ?? '');
    $description = $_POST['description'] ?? '';
    $visitation_date = $_POST['visitation_date'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $video_url = trim($_POST['video_url'] ?? '');
    $delete_gallery = $_POST['delete_gallery'] ?? [];

    if (!$id || empty($title) || empty($visitation_date)) {
        $_SESSION['error_message'] = "Invalid data provided.";
        header('Location: ../governor-visitations.php');
        exit();
    }

    // Fetch existing data
    $stmt = $conn->prepare("SELECT featured_image, gallery FROM governor_visitations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $existing_data = $result->fetch_assoc();
    $stmt->close();

    if (!$existing_data) {
        $_SESSION['error_message'] = "Visitation not found.";
        header('Location: ../governor-visitations.php');
        exit();
    }

    // Handle featured image update
    $featured_image_path = $uploader->handle('featured_image', 'visitations', $allowed_images, $existing_data['featured_image'] ?? '');

    // Handle gallery update
    $current_gallery_array = json_decode($existing_data['gallery'] ?? '[]', true);

    // Delete marked images
    if (!empty($delete_gallery)) {
        $uploader->delete($delete_gallery);
        $current_gallery_array = array_diff($current_gallery_array, $delete_gallery);
    }

    // Add new images and merge
    $gallery_json = $uploader->handleGallery('gallery', 'visitations/gallery', $allowed_images, json_encode(array_values($current_gallery_array)));

    // Check for upload errors
    if ($featured_image_path === null || $gallery_json === null) {
        header('Location: ../edit-governor-visitation.php?id=' . $id);
        exit();
    }

    $sql = "UPDATE governor_visitations SET title = ?, description = ?, visitation_date = ?, location = ?, featured_image = ?, video_url = ?, gallery = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $title, $description, $visitation_date, $location, $featured_image_path, $video_url, $gallery_json, $id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Visitation updated successfully.";
    } else {
        $_SESSION['error_message'] = "Error updating visitation: " . $stmt->error;
    }
    $stmt->close();
    header('Location: ../governor-visitations.php');
    exit();
}

// --- Action: Delete Visitation ---
if ($action === 'delete') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
        $_SESSION['error_message'] = "Invalid ID.";
        header('Location: ../governor-visitations.php');
        exit();
    }

    // Fetch paths to delete files
    $stmt = $conn->prepare("SELECT featured_image, gallery FROM governor_visitations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();

    if ($data) {
        $uploader->delete($data['featured_image']);
        $uploader->delete($data['gallery']);
    }

    // Delete DB record
    $stmt = $conn->prepare("DELETE FROM governor_visitations WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Visitation deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Error deleting visitation: " . $stmt->error;
    }
    $stmt->close();
    header('Location: ../governor-visitations.php');
    exit();
}

// Default redirect if no action is matched
$_SESSION['error_message'] = "Invalid action specified.";
header('Location: ../governor-visitations.php');
exit();