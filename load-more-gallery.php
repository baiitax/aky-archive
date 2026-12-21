<?php
header('Content-Type: application/json');
require_once 'init/init.php'; // Use your centralized database connection

$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 8;

if ($offset < 0 || $limit <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters.']);
    exit;
}

$images = [];
$error = null;

try {
    $stmt = $conn->prepare("SELECT id, title, description, image_path FROM governors_gallery ORDER BY created_at DESC LIMIT ?, ?");
    $stmt->bind_param("ii", $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result) {
        $images = $result->fetch_all(MYSQLI_ASSOC);
    }
    $stmt->close();
} catch (Exception $e) {
    $error = "Database query failed.";
    // In a production environment, you would log the detailed error: error_log($e->getMessage());
}

$conn->close();

if ($error) {
    echo json_encode(['success' => false, 'message' => $error]);
} else {
    echo json_encode(['success' => true, 'images' => $images]);
}
?>