<?php
include 'include/header.php';

require_once 'include/functions.php';

// Log page visit
log_page_visit($conn, 'weekly-recap');

// --- Determine the week to display ---
$today = date('Y-m-d');
// Use date from GET parameter if available, otherwise use today's date
$date_param = isset($_GET['date']) ? $_GET['date'] : $today;

// --- Handle Search ---
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_param = "%{$search_term}%";

$timestamp = strtotime($date_param);
$start_of_week = date('Y-m-d', strtotime('last sunday', $timestamp));
$end_of_week = date('Y-m-d', strtotime('next saturday', $timestamp));

// --- Fetch events for the week ---
$events = [];

// Council Meetings
$sql_meetings = "SELECT id, title, description, date, 'Council Meeting' as type, featured_image as image FROM council_meetings WHERE date BETWEEN ? AND ?";
if (!empty($search_term)) {
    $sql_meetings .= " AND (title LIKE ? OR description LIKE ?)";
}
$stmt_meetings = $conn->prepare($sql_meetings);
if (!empty($search_term)) {
    $stmt_meetings->bind_param("ssss", $start_of_week, $end_of_week, $search_param, $search_param);
} else {
    $stmt_meetings->bind_param("ss", $start_of_week, $end_of_week);
}
$stmt_meetings->execute();
$result_meetings = $stmt_meetings->get_result();
while ($row = $result_meetings->fetch_assoc()) {
    $events[$row['date']][] = $row;
}
$stmt_meetings->close();

// Governor's Visitations
$sql_visitations = "SELECT id, title, description, visitation_date as date, 'Governor Visitation' as type, featured_image as image FROM governor_visitations WHERE visitation_date BETWEEN ? AND ?";
if (!empty($search_term)) {
    $sql_visitations .= " AND (title LIKE ? OR description LIKE ?)";
}
$stmt_visitations = $conn->prepare($sql_visitations);
if (!empty($search_term)) {
    $stmt_visitations->bind_param("ssss", $start_of_week, $end_of_week, $search_param, $search_param);
} else {
    $stmt_visitations->bind_param("ss", $start_of_week, $end_of_week);
}
$stmt_visitations->execute();
$result_visitations = $stmt_visitations->get_result();
while ($row = $result_visitations->fetch_assoc()) {
    $events[$row['date']][] = $row;
}
$stmt_visitations->close();

// Press Releases
$sql_press = "SELECT id, title, content as description, release_date as date, 'Press Release' as type, featured_image as image FROM press_releases WHERE release_date BETWEEN ? AND ?";
if (!empty($search_term)) {
    $sql_press .= " AND (title LIKE ? OR content LIKE ?)";
}
$stmt_press = $conn->prepare($sql_press);
if (!empty($search_term)) {
    $stmt_press->bind_param("ssss", $start_of_week, $end_of_week, $search_param, $search_param);
} else {
    $stmt_press->bind_param("ss", $start_of_week, $end_of_week);
}
$stmt_press->execute();
$result_press = $stmt_press->get_result();
while ($row = $result_press->fetch_assoc()) {
    $events[$row['date']][] = $row;
}
$stmt_press->close();

// Sort all events by date
ksort($events);

// --- Handle Pagination Links ---
$search_query_string = !empty($search_term) ? '&search=' . urlencode($search_term) : '';

?>

<main class="main">
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="container">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="index.php">Home</a></li>
                    <li class="current">Weekly Recap</li>
                </ol>
            </nav>
            <h1>Weekly Recap (<?= date('M d, Y', strtotime($start_of_week)) ?> - <?= date('M d, Y', strtotime($end_of_week)) ?>)</h1>
        </div>
    </div><!-- End Page Title -->

    <section id="weekly-recap" class="weekly-recap section">
        <div class="container">

            <div class="row mb-4">
                <div class="col-md-12">
                    <form action="weekly-recap.php" method="get" class="recap-search-form">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search activities in this week's recap..." value="<?= htmlspecialchars($search_term) ?>">
                            <input type="hidden" name="date" value="<?= htmlspecialchars($date_param) ?>">
                            <button class="btn btn-outline-success" type="submit"><i class="bi bi-search"></i> Search</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row mb-4 print-button-container">
                <div class="col-md-6">
                    <a href="?date=<?= date('Y-m-d', strtotime('last week', strtotime($start_of_week))) ?><?= $search_query_string ?>" class="btn btn-outline-success"><i class="bi bi-arrow-left"></i> Previous Week</a>
                    <a href="?date=<?= date('Y-m-d', strtotime('next week', strtotime($start_of_week))) ?><?= $search_query_string ?>" class="btn btn-outline-success">Next Week <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="col-md-6 text-md-end">
                    <button onclick="window.print()" class="btn btn-outline-success"><i class="bi bi-printer"></i> Print Recap</button>
                </div>
            </div>

            <?php if (empty($events)): ?>
                <div class="alert alert-warning" role="alert">
                    <?php if (!empty($search_term)): ?>
                        No activities found for "<?= htmlspecialchars($search_term) ?>" in this week.
                    <?php else: ?>
                        No activities recorded for this week.
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <?php foreach ($events as $date => $daily_events): ?>
                    <div class="day-section mb-5">
                        <h2><?= date('l, F jS, Y', strtotime($date)) ?></h2>
                        <hr>
                        <?php foreach ($daily_events as $event): ?>
                            <div class="routine-item card mb-3">
                                <div class="card-body">
                                    <div class="row g-0">
                                        <div class="col-md-3 px-3">
                                            <?php
                                            $image_path = (!empty($event['image']) && file_exists($event['image']))
                                                ? htmlspecialchars($event['image'])
                                                : 'assets/img/glance/default.jpg';
                                            ?>
                                            <img src="<?= $image_path ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($event['title']) ?>">
                                        </div>
                                        <div class="col-md-9">
                                            <h5 class="card-title"><?= htmlspecialchars($event['title']) ?></h5>
                                            <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($event['type']) ?></h6>
                                            <p class="card-text"><?= nl2br(htmlspecialchars(substr(strip_tags($event['description']), 0, 250))) ?>...</p>
                                            <?php
                                                $details_link = '#';
                                                if ($event['type'] === 'Council Meeting') {
                                                    $details_link = 'council-meeting-details.php?id=' . $event['id'];
                                                } else if ($event['type'] === 'Governor Visitation') {
                                                    $details_link = 'visitation-details.php?id=' . $event['id'];
                                                } else if ($event['type'] === 'Press Release') {
                                                    $details_link = 'press-release-details.php?id=' . $event['id'];
                                                }
                                            ?>
                                            <a href="<?= $details_link ?>" class="btn btn-sm btn-outline-success">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'include/footer.php'; ?>