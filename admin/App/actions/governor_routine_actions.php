<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'editor'])) {
    $_SESSION['error_message'] = "You do not have permission to perform this action.";
    header('Location: ../governor-routine.php');
    exit();
}

require_once __DIR__ . '/../../includes/db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';

if (empty($action) || empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
    $_SESSION['error_message'] = "Invalid request or token.";
    header('Location: ../governor-routine.php');
    exit();
}

function get_post_data() {
    $data = [];
    $data['routine_date'] = $_POST['routine_date'] ?? null;
    $data['title'] = trim($_POST['title'] ?? '');
    $data['description'] = trim($_POST['description'] ?? '');
    $data['start_time'] = !empty($_POST['start_time']) ? $_POST['start_time'] : null;
    $data['end_time'] = !empty($_POST['end_time']) ? $_POST['end_time'] : null;
    $data['location'] = trim($_POST['location'] ?? '');
    return $data;
}

switch ($action) {
    case 'create':
        $data = get_post_data();
        if (empty($data['title']) || empty($data['routine_date'])) {
            $_SESSION['error_message'] = "Date and Title are required.";
            header('Location: ../add-governor-routine.php');
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO governor_routine (routine_date, title, description, start_time, end_time, location) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $data['routine_date'], $data['title'], $data['description'], $data['start_time'], $data['end_time'], $data['location']);

        if ($stmt->execute()) {
            $_SESSION['status_message'] = "Routine entry created successfully.";
        } else {
            $_SESSION['error_message'] = "Error creating routine entry: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'update':
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['error_message'] = "Invalid routine ID.";
            header('Location: ../governor-routine.php');
            exit();
        }

        $data = get_post_data();
        if (empty($data['title']) || empty($data['routine_date'])) {
            $_SESSION['error_message'] = "Date and Title are required.";
            header('Location: ../edit-governor-routine.php?id=' . $id);
            exit();
        }

        $stmt = $conn->prepare("UPDATE governor_routine SET routine_date = ?, title = ?, description = ?, start_time = ?, end_time = ?, location = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("ssssssi", $data['routine_date'], $data['title'], $data['description'], $data['start_time'], $data['end_time'], $data['location'], $id);

        if ($stmt->execute()) {
            $_SESSION['status_message'] = "Routine entry updated successfully.";
        } else {
            $_SESSION['error_message'] = "Error updating routine entry: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'delete':
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['error_message'] = "Invalid routine ID.";
            header('Location: ../governor-routine.php');
            exit();
        }

        $stmt = $conn->prepare("DELETE FROM governor_routine WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $_SESSION['status_message'] = "Routine entry deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error deleting routine entry: " . $stmt->error;
        }
        $stmt->close();
        break;

    default:
        $_SESSION['error_message'] = "Invalid action specified.";
        break;
}

$conn->close();
header('Location: ../governor-routine.php');
exit();