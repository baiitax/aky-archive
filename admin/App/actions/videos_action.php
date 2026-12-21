<?php
session_start();
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == "create" && isset($_FILES['videos'])) {
        $videos = $_FILES['videos'];
        $titles = $_POST['titles'] ?? [];
        $descriptions = $_POST['descriptions'] ?? [];
        $csrf_token = $_POST['csrf_token'] ?? '';

        if (!isset($_SESSION['csrf_token']) || $csrf_token !== $_SESSION['csrf_token']) {
            $_SESSION['message'] = 'CSRF token validation failed.';
            header('Location: ../App/add-video.php');
            exit;
        }

        $uploadDir = __DIR__ . '/../uploads/videos/';  // Directory to save videos
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true)) {
            $_SESSION['message'] = 'Failed to create upload directory.';
            header('Location: ../App/add-video.php');
            exit;
        }

        $count = count($videos['name']);
        for ($i = 0; $i < $count; $i++) {
            if ($videos['error'][$i] == UPLOAD_ERR_OK) {
                $tmp_name = $videos['tmp_name'][$i];
                $name = basename($videos['name'][$i]);
                $targetFilePath = $uploadDir . $name;

                // Basic validation
                $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
                $allowedTypes = array('mp4', 'webm', 'ogg');
                if (in_array($fileType, $allowedTypes)) {
                     if (move_uploaded_file($tmp_name, $targetFilePath)) {
                         $title = htmlspecialchars($titles[$i] ?? pathinfo($name, PATHINFO_FILENAME));
                         $description = htmlspecialchars($descriptions[$i] ?? '');
                         $video_url = 'uploads/videos/' . $name;  // Save relative path

                         $sql = "INSERT INTO video_gallery (title, description, video_url) VALUES (?, ?, ?)";
                         $stmt = $conn->prepare($sql);
                         $stmt->bind_param("sss", $title, $description, $video_url);

                         if ($stmt->execute()) {
                             $_SESSION['message'] = 'Video(s) uploaded successfully.';
                         } else {
                             $_SESSION['message'] = "Video upload success, but SQL error: " . $conn->error;
                         }
                         $stmt->close();
                     } else {
                         $_SESSION['message'] = 'Failed to move uploaded file.';
                     }
                } else {
                    $_SESSION['message'] = 'Invalid file type. Only MP4, WEBM, and OGG are allowed.';
                }
            } else {
                $_SESSION['message'] = 'Error uploading video: ' . $videos['error'][$i];
            }
        }

    } else {
        $_SESSION['message'] = 'Invalid request.';
    }

    } else {
        $_SESSION['message'] = 'Direct access not allowed.';
    }


if (!headers_sent()) {
    header('Location: ../App/add-video.php');
    exit;
} else {
    echo "<script>window.location.href='../App/add-video.php';</script>";
    exit;
}

$conn->close();
?>