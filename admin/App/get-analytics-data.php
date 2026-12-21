<?php
// Set header to return JSON
header('Content-Type: application/json');

// Include database connection
require_once __DIR__ . '/../../includes/db.php';

// It's good practice to ensure the user is authenticated to access API endpoints
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    http_response_code(403); // Forbidden
    echo json_encode(['error' => 'Authentication required.']);
    exit();
}

// --- Fetch data for a sample chart: Documents added per month for the last year ---
// This query assumes you have a 'documents' table with a 'created_at' timestamp column.
// You can replace this with any query relevant to your application.
$query = "
    SELECT 
        DATE_FORMAT(created_at, '%Y-%m') AS month,
        COUNT(id) AS document_count
    FROM 
        documents
    WHERE 
        created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
    GROUP BY 
        month
    ORDER BY 
        month ASC;
";

$result = $conn->query($query);

$data = [
    'labels' => [],
    'series' => []
];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data['labels'][] = $row['month'];
        $data['series'][] = (int)$row['document_count'];
    }
}

$conn->close();

echo json_encode($data);