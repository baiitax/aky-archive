<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/FileUpload.php';

// --- Security Checks ---
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'editor'])) {
    $_SESSION['error_message'] = "You do not have permission to perform this action.";
    header('Location: ../projects.php');
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';

if (empty($action) || empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
    $_SESSION['error_message'] = "Invalid request or token.";
    header('Location: ../projects.php');
    exit();
}


$uploader = new FileUpload(__DIR__ . '/../../../');
$allowed_images = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

switch ($action) {
    case 'create':
        $title = trim($_POST['title'] ?? '');
        $lead = $_POST['lead'] ?? '';
        $overview = $_POST['overview'] ?? '';
        $ministry = $_POST['ministry'] ?? '';
        $category = $_POST['category'] ?? '';
        $status = $_POST['status'] ?? 'Not Started';
        $progress = filter_input(INPUT_POST, 'progress', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]);
        $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
        $completion_date = !empty($_POST['completion_date']) ? $_POST['completion_date'] : null;
        $video = trim($_POST['video_url'] ?? '');
        $map_embed = $_POST['map_embed'] ?? '';
        $user_id = (int)$_SESSION['user_id']; // Define getStatusClass function
        
        function getStatusClass($status) {
            return match ($status) {
                'Completed' => 'bg-success',
                'In Progress', 'Ongoing' => 'bg-primary',
                'On Hold' => 'bg-warning',
                'Not Started' => 'bg-secondary',
                default => 'bg-secondary',
            };
        }
        $status_class = getStatusClass($status);

        if (empty($title) || empty($ministry) || empty($category)) {
            $_SESSION['error_message'] = "Title, Ministry, and Category are required fields.";
            header('Location: ../add-project.php');
            exit();
        }

        $image_path = $uploader->handle('featured_image', 'projects', $allowed_images);
        $gallery_json = $uploader->handleGallery('gallery', 'projects/gallery', $allowed_images);

        if ($image_path === null || $gallery_json === null) {
            header('Location: ../add-project.php');
            exit();
        }

        $milestones = [];
        if (isset($_POST['milestone_title']) && is_array($_POST['milestone_title'])) {
            foreach ($_POST['milestone_title'] as $key => $m_title) {
                if (!empty($m_title)) {
                    $milestones[] = [
                        'title' => trim($m_title),
                        'date' => $_POST['milestone_date'][$key] ?? '',
                        'description' => trim($_POST['milestone_description'][$key] ?? '')
                    ];
                }
            }
        }
        $milestones_json = json_encode($milestones);

        $sql = "INSERT INTO projects (title, `lead`, overview, ministry, category, status, status_class, progress, start_date, completion_date, image, gallery, video, user_id, map_embed, milestones) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssisssssisss", $title, $lead, $overview, $ministry, $category, $status, $status_class, $progress, $start_date, $completion_date, $image_path, $gallery_json, $video, $user_id, $map_embed, $milestones_json);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Project added successfully.";
        } else {
            $_SESSION['error_message'] = "Error adding project: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'update':
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['error_message'] = "Invalid project ID.";
            header('Location: ../projects.php');
            exit();
        }

        $stmt = $conn->prepare("SELECT image, gallery FROM projects WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $existing_data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$existing_data) {
            $_SESSION['error_message'] = "Project not found.";
            header('Location: ../projects.php');
            exit();
        }

        $title = trim($_POST['title'] ?? '');
        $lead = $_POST['lead'] ?? '';
        $overview = $_POST['overview'] ?? '';
        $ministry = $_POST['ministry'] ?? '';
        $category = $_POST['category'] ?? '';
        $status = $_POST['status'] ?? 'Not Started';
        $progress = filter_input(INPUT_POST, 'progress', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]);
        $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
        $completion_date = !empty($_POST['completion_date']) ? $_POST['completion_date'] : null;
        $video = trim($_POST['video_url'] ?? '');
        $map_embed = $_POST['map_embed'] ?? '';

        // This is presentational logic and is better handled in a view helper or the view itself.
        // For now, keeping it here to maintain functionality but flagging for future refactoring.
        $status_class_map = [
            'Completed' => 'bg-success',
            'In Progress' => 'bg-primary',
            'Ongoing' => 'bg-primary',
            'On Hold' => 'bg-warning',
            'Not Started' => 'bg-secondary',
        ];
        $status_class = $status_class_map[$status] ?? 'bg-secondary';

        $delete_gallery = $_POST['delete_gallery'] ?? [];

        $image_path = $uploader->handle('featured_image', 'projects', $allowed_images, $existing_data['image']);

        $current_gallery_array = json_decode($existing_data['gallery'] ?? '[]', true);
        if (!empty($delete_gallery)) {
            $uploader->delete($delete_gallery);
            $current_gallery_array = array_diff($current_gallery_array, $delete_gallery);
        }
        $gallery_json = $uploader->handleGallery('gallery', 'projects/gallery', $allowed_images, json_encode(array_values($current_gallery_array)));

        if ($image_path === null || $gallery_json === null) {
            header('Location: ../edit-project.php?id=' . $id);
            exit();
        }

        $milestones = [];
        if (isset($_POST['milestone_title']) && is_array($_POST['milestone_title'])) {
            foreach ($_POST['milestone_title'] as $key => $m_title) {
                if (!empty($m_title)) {
                    $milestones[] = ['title' => trim($m_title), 'date' => $_POST['milestone_date'][$key] ?? '', 'description' => trim($_POST['milestone_description'][$key] ?? '')];
                }
            }
        }
        $milestones_json = json_encode($milestones);

        $sql = "UPDATE projects SET title = ?, `lead` = ?, overview = ?, ministry = ?, category = ?, status = ?, status_class = ?, progress = ?, start_date = ?, completion_date = ?, image = ?, gallery = ?, video = ?, map_embed = ?, milestones = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssissssssssi", $title, $lead, $overview, $ministry, $category, $status, $status_class, $progress, $start_date, $completion_date, $image_path, $gallery_json, $video, $map_embed, $milestones_json, $id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Project updated successfully.";
        } else {
            $_SESSION['error_message'] = "Error updating project: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'delete':
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['error_message'] = "Invalid ID.";
            header('Location: ../projects.php');
            exit();
        }

        $stmt = $conn->prepare("SELECT image, gallery FROM projects WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($data) {
            $uploader->delete($data['image']);
            $uploader->delete($data['gallery']);
        }

        $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Project deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error deleting project: " . $stmt->error;
        }
        $stmt->close();
        break;

    default:
        $_SESSION['error_message'] = "Invalid action specified.";
        break;
}

header('Location: ../projects.php');
exit();
?>
