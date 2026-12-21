<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/FileUpload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Allow profile update for any logged-in user
if ($action === 'update_profile') {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error_message'] = "You must be logged in to perform this action.";
        header('Location: ../login.php');
        exit();
    }
} else if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    $_SESSION['error_message'] = "You are not authorized to perform this action.";
    header('Location: ../users.php');
    exit();
}

// CSRF Token Validation
$token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
if (empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
    $_SESSION['error_message'] = "Invalid request token.";
    $redirect_url = ($_SESSION['user_role'] === 'admin') ? '../users.php' : '../profile.php';
    header('Location: ' . $redirect_url);
    exit();
}

switch ($action) {
    case 'create':
        handle_create($conn);
        break;
    case 'update':
        handle_update($conn);
        break;
    case 'delete':
        handle_delete($conn);
        break;
    case 'update_profile':
        handle_update_profile($conn);
        break;
    default:
        $_SESSION['error_message'] = "Invalid action.";
        header('Location: ../users.php');
        exit();
}

function handle_create($conn) {
    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $role = $_POST['role'] ?? 'author';
    $status = $_POST['status'] ?? 'Active';

    // Validation
    if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Please fill all required fields.";
        header('Location: ../add-user.php');
        exit();
    }
    if ($password !== $password_confirm) {
        $_SESSION['error_message'] = "Passwords do not match.";
        header('Location: ../add-user.php');
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = "Invalid email format.";
        header('Location: ../add-user.php');
        exit();
    }

    // Check for existing username or email
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['error_message'] = "Username or email already exists.";
        $stmt->close();
        header('Location: ../add-user.php');
        exit();
    }
    $stmt->close();

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, password, role, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $full_name, $username, $email, $hashed_password, $role, $status);

    if ($stmt->execute()) {
        $_SESSION['status_message'] = "User created successfully.";
    } else {
        $_SESSION['error_message'] = "Error creating user: " . $stmt->error;
    }
    $stmt->close();
    header('Location: ../users.php');
    exit();
}

function handle_update($conn) {
    $user_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$user_id) {
        $_SESSION['error_message'] = "Invalid user ID.";
        header('Location: ../users.php');
        exit();
    }

    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $role = $_POST['role'] ?? null;
    $status = $_POST['status'] ?? null;

    // Validation
    if (empty($full_name) || empty($username) || empty($email)) {
        $_SESSION['error_message'] = "Please fill all required fields.";
        header('Location: ../edit-user.php?id=' . $user_id);
        exit();
    }
    if (!empty($password) && $password !== $password_confirm) {
        $_SESSION['error_message'] = "Passwords do not match.";
        header('Location: ../edit-user.php?id=' . $user_id);
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = "Invalid email format.";
        header('Location: ../edit-user.php?id=' . $user_id);
        exit();
    }

    // Check for existing username or email (excluding self)
    $stmt = $conn->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
    $stmt->bind_param("ssi", $username, $email, $user_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['error_message'] = "Username or email already exists.";
        $stmt->close();
        header('Location: ../edit-user.php?id=' . $user_id);
        exit();
    }
    $stmt->close();

    // Prepare update query
    $query = "UPDATE users SET full_name = ?, username = ?, email = ?";
    $params = [$full_name, $username, $email];
    $types = "sss";

    if (!empty($password)) {
        $query .= ", password = ?";
        $params[] = password_hash($password, PASSWORD_DEFAULT);
        $types .= "s";
    }

    // Prevent user from changing their own role/status
    if ($user_id != $_SESSION['user_id']) {
        if ($role) {
            $query .= ", role = ?";
            $params[] = $role;
            $types .= "s";
        }
        if ($status) {
            $query .= ", status = ?";
            $params[] = $status;
            $types .= "s";
        }
    }

    $query .= " WHERE id = ?";
    $params[] = $user_id;
    $types .= "i";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        $_SESSION['status_message'] = "User updated successfully.";
    } else {
        $_SESSION['error_message'] = "Error updating user: " . $stmt->error;
    }
    $stmt->close();
    header('Location: ../users.php');
    exit();
}

function handle_update_profile($conn) {
    $user_id = $_SESSION['user_id'];

    $post_user_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($user_id != $post_user_id) {
        $_SESSION['error_message'] = "Authorization error.";
        header('Location: ../profile.php');
        exit();
    }

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($full_name) || empty($email)) {
        $_SESSION['error_message'] = "Full Name and Email are required.";
        header('Location: ../edit-profile.php');
        exit();
    }

    if (!empty($password)) {
        if (empty($current_password)) {
            $_SESSION['error_message'] = "Please enter your current password to set a new one.";
            header('Location: ../edit-profile.php');
            exit();
        }
        if ($password !== $password_confirm) {
            $_SESSION['error_message'] = "New passwords do not match.";
            header('Location: ../edit-profile.php');
            exit();
        }

        // Verify current password
        $stmt_pass = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt_pass->bind_param("i", $user_id);
        $stmt_pass->execute();
        $result_pass = $stmt_pass->get_result();
        $user_data = $result_pass->fetch_assoc();
        $stmt_pass->close();

        if (!$user_data || !password_verify($current_password, $user_data['password'])) {
            $_SESSION['error_message'] = "Incorrect current password.";
            header('Location: ../edit-profile.php');
            exit();
        }
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = "Invalid email format.";
        header('Location: ../edit-profile.php');
        exit();
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $user_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['error_message'] = "Email already exists for another user.";
        $stmt->close();
        header('Location: ../edit-profile.php');
        exit();
    }
    $stmt->close();

    $uploader = new FileUpload(__DIR__ . '/../../../');
    $allowed_images = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    $stmt_current = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
    $stmt_current->bind_param("i", $user_id);
    $stmt_current->execute();
    $current_image = $stmt_current->get_result()->fetch_assoc()['profile_image'] ?? '';
    $stmt_current->close();

    $profile_image_path = $uploader->handle('profile_image', 'avatars', $allowed_images, $current_image);
    if ($profile_image_path === null) {
        header('Location: ../edit-profile.php');
        exit();
    }

    $query_parts = ["full_name = ?", "email = ?", "bio = ?", "profile_image = ?"];
    $params = [$full_name, $email, $bio, $profile_image_path];
    $types = "ssss";

    if (!empty($password)) {
        $query_parts[] = "password = ?";
        $params[] = password_hash($password, PASSWORD_DEFAULT);
        $types .= "s";
    }

    $query = "UPDATE users SET " . implode(', ', $query_parts) . " WHERE id = ?";
    $params[] = $user_id;
    $types .= "i";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        $_SESSION['status_message'] = "Profile updated successfully.";
        $_SESSION['user_fullname'] = $full_name;
        $_SESSION['user_profile_image'] = $profile_image_path;
    } else {
        $_SESSION['error_message'] = "Error updating profile: " . $stmt->error;
    }
    $stmt->close();
    header('Location: ../profile.php');
    exit();
}

function handle_delete($conn) {
    $user_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$user_id) {
        $_SESSION['error_message'] = "Invalid user ID.";
        header('Location: ../users.php');
        exit();
    }

    // Prevent user from deleting themselves
    if ($user_id == $_SESSION['user_id']) {
        $_SESSION['error_message'] = "You cannot delete your own account.";
        header('Location: ../users.php');
        exit();
    }

    // Delete profile image
    $uploader = new FileUpload(__DIR__ . '/../../../');
    $stmt_img = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
    $stmt_img->bind_param("i", $user_id);
    $stmt_img->execute();
    $image_path = $stmt_img->get_result()->fetch_assoc()['profile_image'] ?? '';
    $stmt_img->close();

    if (!empty($image_path)) {
        $uploader->delete($image_path);
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        $_SESSION['status_message'] = "User deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Error deleting user: " . $stmt->error;
    }
    $stmt->close();
    header('Location: ../users.php');
    exit();
}

$conn->close();
?>