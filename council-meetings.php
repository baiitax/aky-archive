<?php
require_once 'include/functions.php';
include 'include/header.php';

    
    // --- Search Logic ---
    $search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
    $search_sql_param = "%" . $search_query . "%";

    // --- Pagination Logic ---
    $items_per_page = 4; // Number of meetings per page
    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    // --- Database Query ---
    // First, get the total count for pagination
    $count_sql = "SELECT COUNT(id) as total FROM council_meetings";
    if (!empty($search_query)) {
        $count_sql .= " WHERE title LIKE ? OR description LIKE ?";
    }
    $stmt_count = $conn->prepare($count_sql);
    if (!empty($search_query)) {
        $stmt_count->bind_param("ss", $search_sql_param, $search_sql_param);
    }
    $stmt_count->execute();
    $result_count = $stmt_count->get_result();
    $total_items = $result_count->fetch_assoc()['total'];
    $stmt_count->close();

    $total_pages = ceil($total_items / $items_per_page);
    // Ensure current page is within a valid range
    $current_page = max(1, min($current_page, $total_pages > 0 ? $total_pages : 1));
    $offset = ($current_page - 1) * $items_per_page;

    // Now, fetch the paginated results
    $sql = "SELECT id, date, title, description, views FROM council_meetings";
    if (!empty($search_query)) {
        $sql .= " WHERE title LIKE ? OR description LIKE ?";
    }
    $sql .= " ORDER BY date DESC LIMIT ? OFFSET ?";

    $stmt = $conn->prepare($sql);
    if (!empty($search_query)) {
        $stmt->bind_param("ssii", $search_sql_param, $search_sql_param, $items_per_page, $offset);
    } else {
        $stmt->bind_param("ii", $items_per_page, $offset);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $paginated_meetings = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Council Meetings</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Council Meetings</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Council Meetings Section -->
    <section id="council-meetings-page" class="council-meetings-page section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row mb-5 align-items-center">
            <div class="col-md-6">
                <div class="section-title p-0 m-0 text-start">
                    <h2>Meeting Archives</h2>
                    <p>Explore records of past council meetings.</p>
                </div>
            </div>
            <div class="col-md-6">
                <form class="d-flex" method="GET" action="council-meetings.php">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search by title or keyword" aria-label="Search" value="<?= htmlspecialchars($search_query) ?>">
                    <button class="btn btn-success" type="submit">Search</button>
                </form>
            </div>
        </div>

        <div class="row gy-5">
            <div class="col-lg-8">
                <div class="row gy-4">
                    <?php if (!empty($paginated_meetings)): ?>
                        <?php foreach ($paginated_meetings as $meeting): ?>
                        <div class="col-md-6">
                            <div class="meeting-item h-100">
                                <div class="meeting-date"><?= htmlspecialchars(date("F j, Y", strtotime($meeting['date']))) ?></div>
                                <h3 class="meeting-title"><?= htmlspecialchars($meeting['title']) ?></h3>
                                <p class="meeting-description"><?= htmlspecialchars($meeting['description']) ?></p>
                                <div class="meeting-footer">
                                    <span class="meeting-views"><i class="bi bi-eye text-success"></i> <?= htmlspecialchars($meeting['views']) ?> Views</span>
                                    <a href="council-meeting-details.php?id=<?= htmlspecialchars($meeting['id']) ?>" class="download-pdf">
                                        View Details <i class="bi bi-arrow-right-circle"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 mt-5">
                            <?php if (!empty($search_query)): ?>
                                <p class="text-center fs-5">No council meetings found matching your search for "<strong><?= htmlspecialchars($search_query) ?></strong>".</p>
                                <p class="text-center"><a href="council-meetings.php" class="btn btn-sm btn-outline-success">Clear Search</a></p>
                            <?php else: ?>
                                <p class="text-center">No council meetings found.</p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination d-flex justify-content-center mt-5">
                    <ul>
                        <?php if ($current_page > 1): ?>
                            <li><a href="?page=<?= $current_page - 1 ?><?= !empty($search_query) ? '&search=' . urlencode($search_query) : '' ?>">&laquo;</a></li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="<?= ($i == $current_page) ? 'active' : '' ?>">
                                <a href="?page=<?= $i ?><?= !empty($search_query) ? '&search=' . urlencode($search_query) : '' ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($current_page < $total_pages): ?>
                            <li><a href="?page=<?= $current_page + 1 ?><?= !empty($search_query) ? '&search=' . urlencode($search_query) : '' ?>">&raquo;</a></li>
                        <?php endif; ?>
                    </ul>
                </div><!-- End pagination -->
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="sidebar">
                    <div class="sidebar-item recent-posts">
                        <h3 class="sidebar-title">Recent Project Updates</h3>
                        <?php
                            // This logic is a bit heavy for a sidebar, consider caching in a real-world app.
                            $projects_for_sidebar_sql = "SELECT id, title, milestones, updated_at FROM projects WHERE status = 'published' AND milestones IS NOT NULL AND milestones != '[]' ORDER BY updated_at DESC LIMIT 5";
                            $projects_for_sidebar_result = $conn->query($projects_for_sidebar_sql);
                            
                            $latest_milestones = [];
                            if ($projects_for_sidebar_result && $projects_for_sidebar_result->num_rows > 0) {
                                $projects_for_sidebar = $projects_for_sidebar_result->fetch_all(MYSQLI_ASSOC);
                                foreach($projects_for_sidebar as $p) {
                                    $milestones = json_decode($p['milestones'], true);
                                    if(is_array($milestones) && !empty($milestones)) {
                                        usort($milestones, function($a, $b) {
                                            return strtotime($b['date']) - strtotime($a['date']);
                                        });
                                        $last_milestone = $milestones[0];
                                        if($last_milestone && !empty($last_milestone['date'])) {
                                             $latest_milestones[] = [
                                                'project_id' => $p['id'],
                                                'milestone_title' => $last_milestone['title'],
                                                'milestone_date' => $last_milestone['date']
                                            ];
                                        }
                                    }
                                }
                            }
                            usort($latest_milestones, function($a, $b) {
                                return strtotime($b['milestone_date']) - strtotime($a['milestone_date']);
                            });
                            $latest_milestones = array_slice($latest_milestones, 0, 3);
                        ?>
                        <?php foreach($latest_milestones as $milestone): ?>
                        <div class="post-item">
                            <i class="bi bi-clipboard-check-fill fs-2 text-success me-4"></i>
                            <div>
                                <h4><a href="project-details.php?id=<?= $milestone['project_id'] ?>"><?= htmlspecialchars($milestone['milestone_title']) ?></a></h4>
                                <time datetime="<?= date('Y-m-d', strtotime($milestone['milestone_date'])) ?>"><?= date('M d, Y', strtotime($milestone['milestone_date'])) ?></time>
                            </div>
                        </div><!-- End recent post item-->
                        <?php endforeach; ?>
                        <div class="text-center mt-2">
                            <a href="project-updates.php" style="font-size: 14px;">View All Updates &raquo;</a>
                        </div>
                    </div><!-- End sidebar recent project updates-->

                    
                </div>
            </div>
        </div>

      </div>
    </section><!-- End Council Meetings Section -->

</main>

<style>
.council-meetings-page .meeting-item { border: 1px solid #e9ecef; padding: 25px; border-radius: 8px; background-color: var(--surface-color); transition: all 0.3s ease; display: flex; flex-direction: column; }
.council-meetings-page .meeting-item:hover { transform: translateY(-5px); box-shadow: 0 5px 20px rgba(0,0,0,0.08); }
.council-meetings-page .meeting-date { font-weight: 600; color: var(--accent-color); margin-bottom: 10px; font-size: 14px; }
.council-meetings-page .meeting-title { font-size: 22px; margin-bottom: 15px; font-weight: 700; }
.council-meetings-page .meeting-description { font-size: 16px; color: #6c757d; flex-grow: 1; }
.council-meetings-page .meeting-footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #e9ecef; display: flex; justify-content: space-between; align-items: center; }
.council-meetings-page .meeting-views { font-size: 14px; color: #6c757d; }
.council-meetings-page .download-pdf { display: inline-block; color: var(--contrast-color); background-color: var(--accent-color); padding: 8px 15px; border-radius: 50px; text-decoration: none; font-size: 14px; font-weight: 500; transition: 0.3s; }
.council-meetings-page .download-pdf:hover { background-color: color-mix(in srgb, var(--accent-color), #000 15%); }
.council-meetings-page .no-pdf { font-size: 14px; color: #6c757d; font-style: italic; }
.pagination { margin-top: 30px; }
.pagination ul { display: flex; padding: 0; list-style: none; }
.pagination li { margin: 0 5px; }
.pagination li a { color: #555; padding: 8px 16px; display: block; border: 1px solid #ddd; transition: 0.3s; border-radius: 4px; }
.pagination li.active a, .pagination li a:hover { background: var(--accent-color); color: #fff; border-color: var(--accent-color); }

/* Sidebar */
.sidebar { padding: 20px; box-shadow: 0 0 30px rgba(0, 0, 0, 0.1); }
.sidebar-title { font-size: 20px; font-weight: 700; padding: 0; margin: 0 0 15px 0; color: #333; position: relative; }
.sidebar-item { margin-bottom: 30px; }
.sidebar .recent-posts .post-item { display: flex; align-items: center; margin-bottom: 15px; }
.sidebar .recent-posts h4 { font-size: 15px; margin: 0; }
.sidebar .recent-posts h4 a { color: #333; transition: 0.3s; }
.sidebar .recent-posts h4 a:hover { color: var(--accent-color); }
.sidebar .recent-posts time { display: block; font-style: italic; font-size: 12px; color: #999; }
.sidebar .tags ul { list-style: none; padding: 0; }
.sidebar .tags ul li { display: inline-block; }
.sidebar .tags ul a { color: #777; font-size: 14px; padding: 6px 14px; margin: 0 6px 8px 0; display: inline-block; background: #f4f4f4; border-radius: 4px; }
.sidebar .tags ul a:hover { color: #fff; background: var(--accent-color); }
</style>

<?php
    include 'include/footer.php';
?>