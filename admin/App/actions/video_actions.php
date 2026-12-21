<?php
session_start();
require_once __DIR__ . '/../includes/init.php';
$redirect_page = '../App/video-gallery.php';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == "create" && isset($_FILES['videos'])) {
        $redirect_page = '../App/add-video.php';
        $videos = $_FILES['videos'];
        $titles = $_POST['titles'] ?? [];
        $thumbnails = $_FILES['thumbnails'] ?? null;
        $descriptions = $_POST['descriptions'] ?? [];
        $csrf_token = $_POST['csrf_token'] ?? '';

        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf_token)) {
            $_SESSION['message'] = 'CSRF token validation failed.';
            header('Location: ' . $redirect_page);
            exit;
        }


        $videoUploadDir = __DIR__ . '/../../../uploads/videos/';
        $thumbUploadDir = __DIR__ . '/../../../uploads/thumbnails/';

        // Create directories if they don't exist
        if (!is_dir($videoUploadDir) && !mkdir($videoUploadDir, 0777, true)) {
            $_SESSION['message'] = 'Failed to create video upload directory.';
            header('Location: ' . $redirect_page);
            exit;
        }
        if (!is_dir($thumbUploadDir) && !mkdir($thumbUploadDir, 0777, true)) {
            $_SESSION['message'] = 'Failed to create thumbnail upload directory.';
            header('Location: ' . $redirect_page);
            exit;
        }

        $all_successful = true;
        $error_message = '';
        $count = count($videos['name']);
        for ($i = 0; $i < $count; $i++) {
            if ($videos['error'][$i] == UPLOAD_ERR_OK) {
                $tmp_name = $videos['tmp_name'][$i];
                $name = basename($videos['name'][$i]);
                $targetFilePath = $videoUploadDir . $name;

                // Basic validation
                $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
                $allowedTypes = array('mp4', 'webm', 'ogg');
                if (in_array($fileType, $allowedTypes)) {
                    if (move_uploaded_file($tmp_name, $targetFilePath)) {
                        $title = htmlspecialchars($titles[$i] ?? pathinfo($name, PATHINFO_FILENAME));
                        $description = htmlspecialchars($descriptions[$i] ?? '');
                        $video_path = 'uploads' . DIRECTORY_SEPARATOR . 'videos' . DIRECTORY_SEPARATOR . $name;
                        $thumbnail_url = null;

                        // Handle thumbnail upload
                        if (isset($thumbnails['tmp_name'][$i]) && $thumbnails['error'][$i] == UPLOAD_ERR_OK) {
                            $thumb_tmp_name = $thumbnails['tmp_name'][$i];
                            $thumb_name = basename($thumbnails['name'][$i]);
                            $thumbFileType = strtolower(pathinfo($thumb_name, PATHINFO_EXTENSION));
                            $allowedThumbTypes = array('jpg', 'jpeg', 'png', 'gif');

                            if (in_array($thumbFileType, $allowedThumbTypes)) {
                                $unique_thumb_name = uniqid() . '-' . $thumb_name;
                                $targetThumbPath = $thumbUploadDir . $unique_thumb_name;
                                if (move_uploaded_file($thumb_tmp_name, $targetThumbPath)) {
                                    $thumbnail_url = 'uploads' . DIRECTORY_SEPARATOR . 'thumbnails' . DIRECTORY_SEPARATOR . $unique_thumb_name;
                                } else {
                                    $_SESSION['message'] = 'Video uploaded, but failed to move thumbnail file.';
                                    $all_successful = false;
                                }
                            } else {
                                $_SESSION['message'] = 'Video uploaded, but thumbnail was an invalid file type.';
                                $all_successful = false;
                            }
                        }

                        if (!$all_successful) {
                            // If thumbnail failed, stop processing
                            header('Location: ' . $redirect_page);
                            exit;
                        }

                        $sql = "INSERT INTO video_gallery (title, description, video_path, thumbnail_url) VALUES (?, ?, ?, ?)";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("ssss", $title, $description, $video_path, $thumbnail_url); // Corrected binding

                        if (!$stmt->execute()) {
                            $error_message = "Video upload success, but SQL error: " . $conn->error;
                            $all_successful = false;
                        }
                        $stmt->close();
                    } else {
                        $error_message = 'Failed to move uploaded video file.';
                        $all_successful = false;
                    }
                } else {
                    $error_message = 'Invalid video file type. Only MP4, WEBM, and OGG are allowed.';
                    $all_successful = false;
                }
            } else {
                $error_message = 'Error uploading video: ' . $videos['error'][$i];
                $all_successful = false;
            }

            if (!$all_successful) {
                break; // Stop on the first error
            }
        }

        if ($all_successful) {
            $_SESSION['message'] = 'Video(s) uploaded successfully.';
        } else {
            $_SESSION['message'] = $error_message ?: 'An unknown error occurred during upload.';
        }
        header('Location: ' . ($all_successful ? '../video-gallery.php' : $redirect_page));
        exit;
    } elseif ($action == "delete") {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $csrf_token = $_POST['csrf_token'] ?? '';

        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf_token)) {
            $_SESSION['message'] = 'CSRF token validation failed.';
            header('Location: ' . $redirect_page);
            exit;
        }

        if ($id) {
            // First, get the file paths from the database
            $stmt = $conn->prepare("SELECT video_path, thumbnail_url FROM video_gallery WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $video = $result->fetch_assoc();
            $stmt->close();

            if ($video) {
                // Delete the video and thumbnail files from the server
                $basePath = __DIR__ . '/../../../';
                if (!empty($video['video_path']) && is_file($basePath . $video['video_path'])) {
                    unlink($basePath . $video['video_path']);
                }
                if (!empty($video['thumbnail_url']) && is_file($basePath . $video['thumbnail_url'])) {
                    unlink($basePath . $video['thumbnail_url']);
                }

                // Now, delete the record from the database
                $stmt = $conn->prepare("DELETE FROM video_gallery WHERE id = ?");
                $stmt->bind_param("i", $id);
                if ($stmt->execute()) {
                    $_SESSION['message'] = 'Video deleted successfully.';
                } else {
                    $_SESSION['message'] = 'Error deleting video from database: ' . $conn->error;
                }
                $stmt->close();
            } else {
                $_SESSION['message'] = 'Video not found.';
            }
        } else {
            $_SESSION['message'] = 'Invalid video ID.';
        }

    } else {
        $_SESSION['message'] = 'Invalid request.';
    }

}

if (!headers_sent()) {
    header('Location: ../video-gallery.php');
    exit;
} else {
    echo "<script>window.location.href='../video-gallery.php';</script>";
    exit;
}

$conn->close();
?>