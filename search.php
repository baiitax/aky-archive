<?php
header('Content-Type: application/json');
require_once 'init/init.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($query) < 3) {
    echo json_encode([]);
    exit;
}

$searchTerm = '%' . $query . '%';
$results = [];

try {
    // Note: Table and column names are based on previous context.
    // You may need to adjust them to match your database schema.
    $sql = "
        (SELECT 
            id, 
            title, 
            SUBSTRING(highlights, 1, 150) as excerpt, 
            'Council Meeting' as type,
            CONCAT('council-meeting/', id) as url
        FROM council_meetings 
        WHERE title LIKE :search1 OR highlights LIKE :search2)
        
        UNION ALL
        
        (SELECT 
            id, 
            title, 
            SUBSTRING(description, 1, 150) as excerpt, 
            'Project' as type,
            CONCAT('project/', id) as url
        FROM projects 
        WHERE title LIKE :search3 OR description LIKE :search4)
        
        UNION ALL
        
        (SELECT 
            id, 
            title, 
            SUBSTRING(details, 1, 150) as excerpt, 
            'Visitation' as type,
            CONCAT('visitation/', id) as url
        FROM governor_visitations 
        WHERE title LIKE :search5 OR details LIKE :search6)
        
        UNION ALL
        
        (SELECT 
            id, 
            title, 
            excerpt, 
            'News' as type,
            CONCAT('news/', id) as url
        FROM news_articles 
        WHERE (title LIKE :search7 OR content LIKE :search8) AND status = 'published')
        
        UNION ALL
        
        (SELECT 
            id, 
            title, 
            SUBSTRING(description, 1, 150) as excerpt, 
            'Gallery' as type,
            CONCAT('gallery/', id) as url
        FROM governors_gallery 
        WHERE title LIKE :search9 OR description LIKE :search10)
        
        LIMIT 20
    ";

    $stmt = $pdo->prepare($sql);
    
    for ($i = 1; $i <= 10; $i++) {
        $stmt->bindValue(':search' . $i, $searchTerm, PDO::PARAM_STR);
    }
    
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // In a production environment, you would log this error.
    // error_log('Search query failed: ' . $e->getMessage());
}

echo json_encode($results);
