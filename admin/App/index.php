<?php
require_once __DIR__ . '/includes/header.php';

/**
 * Fetches the top N most viewed items from a given table.
 *
 * @param mysqli $conn The database connection.
 * @param string $tableName The name of the table to query.
 * @param int $limit The number of items to fetch.
 * @return array An array containing two arrays: titles and views.
 */
function get_top_viewed_items(mysqli $conn, string $tableName, int $limit = 5): array
{
    // Whitelist of allowed table names to prevent SQL injection
    $allowed_tables = ['projects', 'council_meetings', 'news_articles', 'press_releases'];
    if (!in_array($tableName, $allowed_tables, true)) {
        error_log("Invalid table name provided to get_top_viewed_items: " . $tableName);
        return [[], []];
    }

    $stmt = $conn->prepare("SELECT title, views FROM `{$tableName}` ORDER BY views DESC LIMIT ?");
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $titles = [];
    $views = [];
    while ($row = $result->fetch_assoc()) {
        $titles[] = $row['title'];
        $views[] = (int)$row['views'];
    }
    $stmt->close();

    return [$titles, $views];
}

/**
 * Fetches content creation data for the last N days for the dashboard chart.
 *
 * @param mysqli $conn The database connection.
 * @param int $days The number of days to look back.
 * @return array An array of data formatted for the ECharts instance.
 */
function get_content_creation_data(mysqli $conn, int $days = 7): array
{
    $dates = [];
    $labels = [];
    // Initialize date range
    for ($i = $days - 1; $i >= 0; $i--) {
        $date_key = date('Y-m-d', strtotime("-$i days"));
        $labels[] = date('M d', strtotime("-$i days"));
        $dates[$date_key] = [
            'projects' => 0,
            'news' => 0,
            'meetings' => 0,
            'releases' => 0,
        ];
    }

    $date_limit = date('Y-m-d H:i:s', strtotime("-$days days"));

    // Define queries for each content type
    $queries = [
        'projects' => "SELECT DATE(created_at) as creation_date, COUNT(id) as count FROM projects WHERE created_at >= ? GROUP BY creation_date",
        'news' => "SELECT DATE(created_at) as creation_date, COUNT(id) as count FROM news_articles WHERE created_at >= ? GROUP BY creation_date",
        'meetings' => "SELECT DATE(`date`) as creation_date, COUNT(id) as count FROM council_meetings WHERE `date` >= ? GROUP BY creation_date",
        'releases' => "SELECT DATE(release_date) as creation_date, COUNT(id) as count FROM press_releases WHERE release_date >= ? GROUP BY creation_date",
    ];

    foreach ($queries as $type => $sql) {
        try {
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param('s', $date_limit);
                $stmt->execute();
                $result = $stmt->get_result();
                while ($row = $result->fetch_assoc()) {
                    if (isset($dates[$row['creation_date']])) {
                        $dates[$row['creation_date']][$type] = (int)$row['count'];
                    }
                }
                $stmt->close();
            }
        } catch (mysqli_sql_exception $e) {
            error_log("Dashboard content creation query for '{$type}' failed: " . $e->getMessage());
        }
    }

    return [
        'labels' => $labels,
        'projects' => array_column($dates, 'projects'),
        'news' => array_column($dates, 'news'),
        'meetings' => array_column($dates, 'meetings'),
        'releases' => array_column($dates, 'releases'),
    ];
}

/**
 * Fetches and processes top referrer data from the page_views table.
 *
 * @param mysqli $conn The database connection.
 * @param int $limit The number of top referrers to return.
 * @return array An array of top referrers and their counts.
 */
function get_top_referrers(mysqli $conn, int $limit = 6): array
{
    $referrers_from_db = [];
    $sql = "
        SELECT referrer, COUNT(id) as view_count
        FROM page_visits
        WHERE referrer IS NOT NULL
          AND referrer != ''
          AND referrer != 'direct'
          AND view_timestamp >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY referrer
        ORDER BY view_count DESC
    ";

    try {
        $result = $conn->query($sql);
        if ($result) {
            $referrers_from_db = $result->fetch_all(MYSQLI_ASSOC);
            $result->free();
        }
    } catch (mysqli_sql_exception $e) {
        error_log("Dashboard referrer query failed: " . $e->getMessage());
        return [];
    }

    $processed_referrers = [];
    $site_host = $_SERVER['HTTP_HOST'] ?? 'kanoarchieve';

    foreach ($referrers_from_db as $row) {
        $referrer_url = $row['referrer'];
        $count = (int)$row['view_count'];

        $host = parse_url($referrer_url, PHP_URL_HOST);

        if ($host === $site_host) {
            continue;
        }

        $domain = preg_replace('/^www\./', '', $host ?? 'Unknown');
        $processed_referrers[$domain] = ($processed_referrers[$domain] ?? 0) + $count;
    }

    // Separately get direct traffic count
    $direct_sql = "SELECT COUNT(id) as count FROM page_visits WHERE referrer = 'direct' AND view_timestamp >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
    try {
        $direct_result = $conn->query($direct_sql);
        if ($direct_result) {
            $direct_count = $direct_result->fetch_assoc()['count'] ?? 0;
            if ($direct_count > 0) {
                $processed_referrers['Direct'] = $direct_count;
            }
            $direct_result->free();
        }
    } catch (mysqli_sql_exception $e) {
        error_log("Dashboard direct traffic query failed: " . $e->getMessage());
    }

    arsort($processed_referrers);
    return array_slice($processed_referrers, 0, $limit, true);
}

$totals_query = "
    SELECT 'users' as source, COUNT(id) as count FROM users
    UNION ALL
    SELECT 'projects', COUNT(id) FROM projects
    UNION ALL
    SELECT 'council_meetings', COUNT(id) FROM council_meetings
    UNION ALL
    SELECT 'news_articles', COUNT(id) FROM news_articles
    UNION ALL
    SELECT 'press_releases', COUNT(id) FROM press_releases
    UNION ALL
    SELECT 'governors_gallery', COUNT(id) FROM governors_gallery
    UNION ALL
    SELECT 'video_gallery', COUNT(id) FROM video_gallery
    UNION ALL
    SELECT 'page_visits', COUNT(id) FROM page_visits
";

try {
    $totals_result = $conn->query($totals_query);
} catch (mysqli_sql_exception $e) {
    // Log the error and continue with default totals, preventing a crash.
    error_log("Dashboard totals query failed: " . $e->getMessage());
    $totals_result = false; // Ensure the result is false on failure
}


$totals = [
    'users' => 0,
    'projects' => 0,
    'council_meetings' => 0,
    'news_articles' => 0,
    'press_releases' => 0,
    'governors_gallery' => 0,
    'video_gallery' => 0,
    'page_visits' => 0,
];

if ($totals_result) {
    while ($row = $totals_result->fetch_assoc()) {
        $totals[$row['source']] = (int)$row['count'];
    }
}

list($project_titles, $project_views) = get_top_viewed_items($conn, 'projects');
list($meeting_titles, $meeting_views) = get_top_viewed_items($conn, 'council_meetings');
list($news_titles, $news_views) = get_top_viewed_items($conn, 'news_articles');
$content_creation_data = get_content_creation_data($conn);
$top_referrers_data = get_top_referrers($conn);

// --- Latest Activity Widget ---

/**
 * Formats a datetime string into a 'time ago' string.
 * @param string $datetime
 * @param bool $full
 * @return string
 */
function time_ago($timestamp) {
    $time_ago = strtotime($timestamp);
    $current_time = time();
    $time_difference = $current_time - $time_ago;
    $seconds = $time_difference;
    $minutes      = round($seconds / 60 );
    $hours        = round($seconds / 3600);
    $days         = round($seconds / 86400);
    $weeks        = round($seconds / 604800);
    $months       = round($seconds / 2629440);
    $years        = round($seconds / 31553280);

    if($seconds <= 60) return "Just Now";
    else if($minutes <=60) return $minutes==1 ? "one minute ago" : "$minutes minutes ago";
    else if($hours <=24) return $hours==1 ? "an hour ago" : "$hours hrs ago";
    else if($days <= 7) return $days==1 ? "yesterday" : "$days days ago";
    else if($weeks <= 4.3) return $weeks==1 ? "a week ago" : "$weeks weeks ago";
    else if($months <=12) return $months==1 ? "a month ago" : "$months months ago";
    else return $years==1 ? "one year ago" : "$years years ago";
}

$activity_query = "
    (SELECT id, title, created_at, 'Project' as type, 'ti-building-arch' as icon FROM projects)
    UNION ALL
    (SELECT id, title, `date` as created_at, 'Council Meeting' as type, 'ti-gavel' as icon FROM council_meetings)
    UNION ALL
    (SELECT id, title, created_at, 'News' as type, 'ti-news' as icon FROM news_articles)
    UNION ALL
    (SELECT id, title, release_date as created_at, 'Press Release' as type, 'ti-microphone' as icon FROM press_releases)
    UNION ALL
    (SELECT id, title, created_at, 'Gallery Item' as type, 'ti-photo' as icon FROM governors_gallery)
    ORDER BY created_at DESC
    LIMIT 5
";

try {
    $activity_result = $conn->query($activity_query);
} catch (mysqli_sql_exception $e) {
    error_log("Dashboard activity query failed: " . $e->getMessage());
    $activity_result = false;
}

$activities = $activity_result ? $activity_result->fetch_all(MYSQLI_ASSOC) : [];

?>
<!--  Row 1 -->
<div class="row">
    <div class="col-sm-6 col-xl-3">
        <div class="card bg-light-primary shadow-none">
            <div class="card-body">
                <div class="row align-items-start">
                    <div class="col-8">
                        <h5 class="card-title mb-9 fw-semibold">Projects</h5>
                        <h4 class="fw-semibold mb-3"><?php echo $totals['projects']; ?></h4>
                    </div>
                    <div class="col-4">
                        <div class="d-flex justify-content-end">
                            <div class="text-white bg-primary rounded-circle p-6 d-flex align-items-center justify-content-center">
                                <i class="ti ti-building-arch fs-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card bg-light-secondary shadow-none">
            <div class="card-body">
                <div class="row align-items-start">
                    <div class="col-8">
                        <h5 class="card-title mb-9 fw-semibold">Total Users</h5>
                        <h4 class="fw-semibold mb-3"><?php echo $totals['users']; ?></h4>
                    </div>
                    <div class="col-4">
                        <div class="d-flex justify-content-end">
                            <div class="text-white bg-secondary rounded-circle p-6 d-flex align-items-center justify-content-center">
                                <i class="ti ti-users fs-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="card bg-light-success shadow-none">
            <div class="card-body">
                <div class="row align-items-start">
                    <div class="col-8">
                        <h5 class="card-title mb-9 fw-semibold">Page Visits</h5>
                        <h4 class="fw-semibold mb-3"><?php echo number_format($totals['page_visits']); ?></h4>
                    </div>
                    <div class="col-4">
                        <div class="d-flex justify-content-end">
                            <div class="text-white bg-success rounded-circle p-6 d-flex align-items-center justify-content-center">
                                <i class="ti ti-eye fs-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="card bg-light-info shadow-none">
            <div class="card-body">
                <div class="row align-items-start">
                    <div class="col-8">
                        <h5 class="card-title mb-9 fw-semibold">Gallery</h5>
                        <h4 class="fw-semibold mb-3"><?php echo $totals['governors_gallery']; ?></h4>
                    </div>
                    <div class="col-4">
                        <div class="d-flex justify-content-end">
                            <div class="text-white bg-info rounded-circle p-6 d-flex align-items-center justify-content-center">
                                <i class="ti ti-photo fs-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card bg-light-warning shadow-none">
            <div class="card-body">
                <div class="row align-items-start">
                    <div class="col-8">
                        <h5 class="card-title mb-9 fw-semibold">Video Gallery</h5>
                        <h4 class="fw-semibold mb-3"><?php echo $totals['video_gallery']; ?></h4>
                    </div>
                    <div class="col-4">
                        <div class="d-flex justify-content-end">
                            <div class="text-white bg-warning rounded-circle p-6 d-flex align-items-center justify-content-center">
                                <i class="ti ti-video fs-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="card bg-light-warning shadow-none">
            <div class="card-body">
                <div class="row align-items-start">
                    <div class="col-8">
                        <h5 class="card-title mb-9 fw-semibold">Council Meetings</h5>
                        <h4 class="fw-semibold mb-3"><?php echo number_format($totals['council_meetings']); ?></h4>
                    </div>
                    <div class="col-4">
                        <div class="d-flex justify-content-end">
                            <div class="text-white bg-warning rounded-circle p-6 d-flex align-items-center justify-content-center">
                                <i class="ti ti-gavel fs-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card bg-light-danger shadow-none">
            <div class="card-body">
                <div class="row align-items-start">
                    <div class="col-8">
                        <h5 class="card-title mb-9 fw-semibold">Press Releases</h5>
                        <h4 class="fw-semibold mb-3"><?php echo number_format($totals['press_releases']); ?></h4>
                    </div>
                    <div class="col-4">
                        <div class="d-flex justify-content-end">
                            <div class="text-white bg-danger rounded-circle p-6 d-flex align-items-center justify-content-center">
                                <i class="ti ti-microphone fs-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card bg-light-info shadow-none">
            <div class="card-body">
                <div class="row align-items-start">
                    <div class="col-8">
                        <h5 class="card-title mb-9 fw-semibold">News Articles</h5>
                        <h4 class="fw-semibold mb-3"><?php echo number_format($totals['news_articles']); ?></h4>
                    </div>
                    <div class="col-4">
                        <div class="d-flex justify-content-end">
                            <div class="text-white bg-info rounded-circle p-6 d-flex align-items-center justify-content-center">
                                <i class="ti ti-news fs-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Row with Contact Widget and Latest Activity -->
<div class="row">
    <div class="col-lg-8">
        <?php
        // The contact widget needs the $conn variable.
        include 'includes/contact_widget.php'; ?>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Latest Activity</h5>
                <ul class="list-group list-group-flush">
                    <?php if (!empty($activities)): ?>
                        <?php
                            $type_url_map = [
                                'Project' => 'projects/edit.php?id=',
                                'Council Meeting' => 'edit-council-meeting.php?id=',
                                'News' => 'news/edit.php?id=',
                                'Press Release' => 'edit-press-release.php?id=',
                                'Gallery Item' => 'governors-gallery/edit.php?id='
                            ];
                        ?>
                        <?php foreach ($activities as $activity): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <span class="badge bg-light-primary rounded-3 p-2">
                                            <i class="ti <?php echo htmlspecialchars($activity['icon']); ?> fs-6"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fs-3"><?php echo htmlspecialchars($activity['title']); ?></h6>
    
                                        <small class="text-muted"><?php echo htmlspecialchars($activity['type']); ?> &bull; <?php echo time_ago($activity['created_at']); ?></small>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item px-0">No recent activity.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Row 3 - Trending Content Charts -->
<div class="row">
    <div class="col-lg-12 d-flex align-items-strech">
        <div class="card w-100">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Trending Projects</h5>
                <p class="card-subtitle mb-4">Top 5 most visited</p>
                <div id="projectsChart" style="height: 350px;"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Trending News</h5>
                <p class="card-subtitle mb-4">Top 5 most visited</p>
                <div id="newsChart" style="height: 350px;"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Trending Meetings</h5>
                <p class="card-subtitle mb-4">Top 5 most visited</p>
                <div id="meetingsChart" style="height: 350px;"></div>
            </div>
        </div>
    </div>
</div>
<script src="../assets/libs/echarts/dist/echarts.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Check if echarts is loaded
        if (typeof echarts === "undefined") {
            console.error("ECharts library not loaded.");
            return;
        }

        // --- Data from PHP ---
        const contentData = <?php echo json_encode($content_creation_data); ?>;
        const projectTitles = <?php echo json_encode($project_titles); ?>;
        const projectViews = <?php echo json_encode($project_views); ?>;
        const meetingTitles = <?php echo json_encode($meeting_titles); ?>;
        const meetingViews = <?php echo json_encode($meeting_views); ?>;
        const newsTitles = <?php echo json_encode($news_titles); ?>;
        const newsViews = <?php echo json_encode($news_views); ?>;

        // --- Chart Initializations ---
        let charts = [];

        // 1. Content Creation Chart (Stacked Bar)
        const contentCreationChartDom = document.getElementById('contentCreationChart');
        if (contentCreationChartDom && contentData.labels.length) {
            const contentCreationChart = echarts.init(contentCreationChartDom);
            const contentCreationOption = {
                tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
                legend: { data: ['Projects', 'News', 'Meetings', 'Press Releases'], top: 'bottom' },
                grid: { left: '3%', right: '4%', bottom: '10%', containLabel: true },
                xAxis: { type: 'category', data: contentData.labels },
                yAxis: { type: 'value' },
                series: [
                    { name: 'Projects', type: 'bar', stack: 'total', emphasis: { focus: 'series' }, data: contentData.projects, color: '#5470c6' },
                    { name: 'News', type: 'bar', stack: 'total', emphasis: { focus: 'series' }, data: contentData.news, color: '#91cc75' },
                    { name: 'Meetings', type: 'bar', stack: 'total', emphasis: { focus: 'series' }, data: contentData.meetings, color: '#fac858' },
                    { name: 'Press Releases', type: 'bar', stack: 'total', emphasis: { focus: 'series' }, data: contentData.releases, color: '#ee6666' }
                ]
            };
            contentCreationChart.setOption(contentCreationOption);
            charts.push(contentCreationChart);
        }

        // 2. Trending Projects (Donut Chart)
        const projectsChartDom = document.getElementById('projectsChart');
        if (projectsChartDom && projectTitles.length > 0 && projectViews.some(v => v > 0)) {
            const projectsChart = echarts.init(projectsChartDom);
            const projectData = projectTitles.map((title, i) => ({ value: projectViews[i], name: title }));
            const projectsOption = {
                tooltip: { trigger: 'item', formatter: '{a} <br/>{b}: {c} ({d}%)' },
                legend: { show: false },
                series: [{
                    name: 'Project Views',
                    type: 'pie',
                    radius: ['50%', '70%'],
                    avoidLabelOverlap: false,
                    label: { show: false, position: 'center' },
                    emphasis: { label: { show: true, fontSize: '20', fontWeight: 'bold' } },
                    labelLine: { show: false },
                    data: projectData
                }]
            };
            projectsChart.setOption(projectsOption);
            charts.push(projectsChart);
        } else if (projectsChartDom) {
            projectsChartDom.innerHTML = '<div class="d-flex justify-content-center align-items-center h-100 text-muted">No project view data available.</div>';
        }

        // 3. & 4. Trending News & Meetings (Horizontal Bar Charts)
        function initHorizontalBarChart(chartId, titles, views, color) {
            const chartDom = document.getElementById(chartId);
            if (!chartDom) return null;

            if (!titles.length || !views.some(v => v > 0)) {
                chartDom.innerHTML = '<div class="d-flex justify-content-center align-items-center h-100 text-muted">No view data available.</div>';
                return null;
            }

            const chart = echarts.init(chartDom);
            const option = {
                tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
                grid: { left: '3%', right: '4%', bottom: '3%', containLabel: true },
                xAxis: { type: 'value', boundaryGap: [0, 0.01] },
                yAxis: {
                    type: 'category',
                    data: [...titles].reverse(),
                    axisLabel: {
                        formatter: function (value) {
                            return value.length > 25 ? value.substr(0, 25) + '...' : value;
                        }
                    }
                },
                series: [{
                    name: 'Views',
                    type: 'bar',
                    data: [...views].reverse(),
                    itemStyle: { color: color, borderRadius: [0, 5, 5, 0] }
                }]
            };
            chart.setOption(option);
            return chart;
        }

        const meetingsChart = initHorizontalBarChart('meetingsChart', meetingTitles, meetingViews, '#fc8452');
        if (meetingsChart) charts.push(meetingsChart);

        const newsChart = initHorizontalBarChart('newsChart', newsTitles, newsViews, '#73c0de');
        if (newsChart) charts.push(newsChart);

        window.addEventListener('resize', function() {
            charts.forEach(chart => chart && chart.resize());
        });
    });
</script>
<?php
$conn->close();
require_once __DIR__ . '/includes/footer.php';
?>