<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Permission check
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['user_role']) ||
    !in_array($_SESSION['user_role'], ['admin', 'editor'])
) {
    $_SESSION['error_message'] = "You do not have permission to perform this action.";
    header('Location: ../governors-gallery.php');
    exit();
}

require_once __DIR__ . '/../../includes/db.php';

// CSRF token check
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    $_SESSION['error_message'] = "Invalid request token. Please try again.";
    header('Location: ../governors-gallery.php');
    exit();
}

$action = $_POST['action'] ?? '';
$upload_dir_base = __DIR__ . '/../../uploads/';

/**
 * Handles image upload and optional deletion of previous image.
 *
 * @param string $file_input Name of the file input field
 * @param string $sub_dir Subdirectory under uploads
 * @param string $current_path Relative path to current image (for deletion)
 * @return string|false Returns relative path to uploaded file or false on failure
 */
function handle_image_upload(string $file_input, string $sub_dir, string $current_path = ''): string|false
{
    global $upload_dir_base;
    $upload_dir = $upload_dir_base . $sub_dir . '/';

    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0755, true)) {
            $_SESSION['error_message'] = "Failed to create upload directory.";
            return false;
        }
    }

    if (
        isset($_FILES[$file_input]) &&
        $_FILES[$file_input]['error'] === UPLOAD_ERR_OK
    ) {
        $file_tmp_path = $_FILES[$file_input]['tmp_name'];
        $file_name = $_FILES[$file_input]['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Only allow certain file types
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($file_ext, $allowed_exts)) {
            $_SESSION['error_message'] = "Invalid file type.";
            return false;
        }

        $safe_name = preg_replace('/[^A-Za-z0-9.\-]/', '_', pathinfo($file_name, PATHINFO_FILENAME));
        $new_file_name = uniqid() . '-' . $safe_name . '.' . $file_ext;
        $dest_path = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp_path, $dest_path)) {
            // Remove previous image if exists
            if (!empty($current_path)) {
                $old_file = $upload_dir_base . $current_path;
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }
            // Return relative path for DB storage
            return 'uploads/' . $sub_dir . '/' . $new_file_name;
        } else {
            $_SESSION['error_message'] = "Failed to move uploaded file.";
            return false;
        }
    } else {
        $_SESSION['error_message'] = "Invalid file upload.";
        return false;
    }
}
?>