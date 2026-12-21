<?php
// Include database initialization
require_once 'init/init.php';

// Determine the base URL dynamically
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$baseUrl = $protocol . $_SERVER['HTTP_HOST'] . '/kanoarchieve/';

// Set header for XML output
header('Content-Type: application/xml; charset=utf-8');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// --- Static Pages ---
// These are the main pages of your site.
$staticPages = [
    'index',
    'project-tracker',
    'about-kano',
    'historical-background',
    'local-government-areas',
    'economy-and-investment',
    'culture-and-tourism',
    'governors-gallery',
    'weekly-recap',
    'council-meetings',
    'contact'
];

foreach ($staticPages as $page) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($baseUrl . $page) . "</loc>\n";
    echo "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>0.8</priority>\n";
    echo "  </url>\n";
}

/**
 * Fetches URLs from a database table and adds them to the sitemap.
 *
 * @param PDO $pdo The PDO database connection object.
 * @param string $baseUrl The base URL of the website.
 * @param string $tableName The name of the database table.
 * @param string $urlPrefix The URL prefix for the detail pages (e.g., 'news').
 * @param string $dateColumn The name of the column holding the last modified date.
 */
function addDynamicUrls($pdo, $baseUrl, $tableName, $urlPrefix, $dateColumn = 'created_at') {
    try {
        // Note: You might need to adjust the table and column names to match your database schema.
        $stmt = $pdo->query("SELECT id, {$dateColumn} FROM {$tableName} ORDER BY {$dateColumn} DESC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "  <url>\n";
            echo "    <loc>" . htmlspecialchars($baseUrl . $urlPrefix . '/' . $row['id']) . "</loc>\n";
            if (!empty($row[$dateColumn])) {
                echo "    <lastmod>" . date('Y-m-d', strtotime($row[$dateColumn])) . "</lastmod>\n";
            }
            echo "    <changefreq>monthly</changefreq>\n";
            echo "    <priority>0.7</priority>\n";
            echo "  </url>\n";
        }
    } catch (PDOException $e) {
        // In a production environment, you should log this error instead of outputting it.
        // error_log("Sitemap generation failed for table {$tableName}: " . $e->getMessage());
    }
}

// --- Dynamic Pages ---
// IMPORTANT: Adjust the table name and date column for each call below if they differ from your schema.
addDynamicUrls($pdo, $baseUrl, 'council_meetings', 'council-meeting', 'date');
addDynamicUrls($pdo, $baseUrl, 'visitations', 'visitation', 'visitation_date');
addDynamicUrls($pdo, $baseUrl, 'projects', 'project', 'start_date');
addDynamicUrls($pdo, $baseUrl, 'news', 'news', 'created_at');
addDynamicUrls($pdo, $baseUrl, 'gallery', 'gallery', 'created_at');
addDynamicUrls($pdo, $baseUrl, 'weekly_recaps', 'weekly-recap', 'recap_date');

echo '</urlset>';