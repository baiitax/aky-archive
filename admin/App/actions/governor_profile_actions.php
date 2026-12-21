<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/FileUpload.php';

// --- Security Checks ---
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'editor'])) {
    $_SESSION['error_message'] = "You do not have permission to perform this action.";
    header('Location: ../edit-governor-profile.php');
    exit();
}

$action = $_POST['action'] ?? '';
$token = $_POST['csrf_token'] ?? '';

if ($action !== 'update_profile' || empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
    $_SESSION['error_message'] = "Invalid request or token.";
    header('Location: ../edit-governor-profile.php');
    exit();
}

$uploader = new FileUpload(__DIR__ . '/../../../');
$allowed_images = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// --- Action: Update Profile ---
$id = 1; // Hardcoded for a single governor profile
$name = trim($_POST['name'] ?? '');
$title = trim($_POST['title'] ?? '');
$biography = $_POST['biography'] ?? '';
$priorities = $_POST['priorities'] ?? '';

if (empty($name) || empty($title)) {
    $_SESSION['error_message'] = "Name and Title are required.";
    header('Location: ../edit-governor-profile.php');
    exit();
}

// Fetch existing data
$stmt = $conn->prepare("SELECT profile_image FROM governor_profile WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$existing_data = $result->fetch_assoc();
$stmt->close();

if (!$existing_data) {
    // This case should ideally not happen if the table is seeded.
    // For robustness, you could have an INSERT statement here.
    $_SESSION['error_message'] = "Profile not found. Please contact administrator.";
    header('Location: ../dashboard.php');
    exit();
}

// Handle profile image update
$profile_image_path = $uploader->handle('profile_image', 'governor', $allowed_images, $existing_data['profile_image'] ?? '');

if ($profile_image_path === null) {
    // An error message would have been set by the uploader
    header('Location: ../edit-governor-profile.php');
    exit();
}

$sql = "UPDATE governor_profile SET name = ?, title = ?, biography = ?, priorities = ?, profile_image = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssi", $name, $title, $biography, $priorities, $profile_image_path, $id);

if ($stmt->execute()) {
    $_SESSION['success_message'] = "Governor's profile updated successfully.";
} else {
    $_SESSION['error_message'] = "Error updating profile: " . $stmt->error;
}
$stmt->close();
header('Location: ../edit-governor-profile.php');
exit();