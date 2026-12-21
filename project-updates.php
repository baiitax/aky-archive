<?php
    include 'include/header.php';

    require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'project-updates');

    // --- Fetch all projects and extract milestones ---
    $sql = "SELECT id, title, milestones FROM projects WHERE status = 'published' AND milestones IS NOT NULL AND milestones != '[]'";
    $result = $conn->query($sql);
    $projects_with_milestones = $result->fetch_all(MYSQLI_ASSOC);

    $all_milestones = [];
    foreach ($projects_with_milestones as $project) {
        $milestones = json_decode($project['milestones'], true);
        if (is_array($milestones)) {
            foreach ($milestones as $milestone) {
                if (!empty($milestone['date']) && !empty($milestone['title'])) {
                    $all_milestones[] = [
                        'project_id' => $project['id'],
                        'project_title' => $project['title'],
                        'milestone_title' => $milestone['title'],
                        'milestone_description' => $milestone['description'] ?? '',
                        'milestone_date' => $milestone['date']
                    ];
                }
            }
        }
    }

    // Sort milestones by date, most recent first
    usort($all_milestones, function($a, $b) {
        return strtotime($b['milestone_date']) - strtotime($a['milestone_date']);
    });

    // --- Search Logic ---
    $search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
    if (!empty($search_query)) {
        $search_sql_param = "%" . $search_query . "%";
        $all_milestones = array_filter($all_milestones, function($milestone) use ($search_query) {
            return stripos($milestone['project_title'], $search_query) !== false || 
                   stripos($milestone['milestone_title'], $search_query) !== false ||
                   stripos($milestone['milestone_description'], $search_query) !== false;
        });
    }

    // --- Pagination Logic ---
    $items_per_page = 10; // Number of milestones per page
    $total_items = count($all_milestones);
    $total_pages = ceil($total_items / $items_per_page);
    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $current_page = max(1, min($current_page, $total_pages > 0 ? $total_pages : 1));
    $offset = ($current_page - 1) * $items_per_page;

    $paginated_milestones = array_slice($all_milestones, $offset, $items_per_page);

?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Project Progress Updates</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li><a href="project-tracker.php">Project Tracking</a></li>
            <li class="current">Progress Updates</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Updates Section -->
    <section id="project-updates" class="project-updates section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row mb-5">
            <div class="col-md-8 offset-md-2">
                <form class="d-flex" method="GET" action="project-updates.php">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search updates by project, milestone, or keyword..." aria-label="Search" value="<?= htmlspecialchars($search_query) ?>">
                    <button class="btn btn-success" type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div>
        </div>

        <div class="timeline-container">
            <?php if (!empty($paginated_milestones)): ?>
                <?php foreach ($paginated_milestones as $milestone): ?>
                    <div class="timeline-item">
                        <div class="timeline-item-date"><?= date("M d, Y", strtotime($milestone['milestone_date'])) ?></div>
                        <div class="timeline-item-content">
                            <h3><a href="project-details.php?id=<?= $milestone['project_id'] ?>"><?= htmlspecialchars($milestone['project_title']) ?></a></h3>
                            <h4><?= htmlspecialchars($milestone['milestone_title']) ?></h4>
                            <p><?= htmlspecialchars($milestone['milestone_description']) ?></p>
                            <a href="project-details.php?id=<?= $milestone['project_id'] ?>" class="read-more">View Project Details <i class="bi bi-arrow-right-circle"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 mt-4 text-center">
                    <p class="fs-5">No project updates found<?php if(!empty($search_query)): ?> matching your search for "<strong><?= htmlspecialchars($search_query) ?></strong>"<?php endif; ?>.</p>
                    <?php if(!empty($search_query)): ?>
                        <p><a href="project-updates.php" class="btn btn-sm btn-outline-success">Clear Search</a></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="pagination d-flex justify-content-center">
          <ul>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="<?= ($i == $current_page) ? 'active' : '' ?>">
                    <a href="?page=<?= $i ?><?= !empty($search_query) ? '&search=' . urlencode($search_query) : '' ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
          </ul>
        </div>
        <?php endif; ?>

      </div>
    </section>

</main>

<style>
.timeline-container { position: relative; padding: 20px 0; }
.timeline-container::before { content: ''; position: absolute; top: 0; left: 20px; height: 100%; width: 4px; background: #e9ecef; border-radius: 2px; }
.timeline-item { padding: 10px 40px 10px 60px; position: relative; background: inherit; width: 100%; }
.timeline-item-date { position: absolute; left: -100px; top: 35px; text-align: right; width: 90px; font-weight: bold; color: var(--accent-color); }
.timeline-item-content { padding: 20px 30px; background: var(--surface-color); position: relative; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.05); border-left: 4px solid var(--accent-color); }
.timeline-item-content h3 { font-size: 18px; font-weight: 600; margin-bottom: 5px; }
.timeline-item-content h3 a { color: var(--default-color); transition: 0.3s; }
.timeline-item-content h3 a:hover { color: var(--accent-color); }
.timeline-item-content h4 { font-size: 16px; font-weight: 500; color: #555; margin-bottom: 10px; }
.timeline-item-content p { margin-bottom: 15px; }
.timeline-item-content .read-more { font-size: 14px; font-weight: 500; }
.pagination { margin-top: 30px; }
.pagination ul { display: flex; padding: 0; list-style: none; }
.pagination li { margin: 0 5px; }
.pagination li a { color: #555; padding: 8px 16px; display: block; border: 1px solid #ddd; transition: 0.3s; border-radius: 4px; }
.pagination li.active a, .pagination li a:hover { background: var(--accent-color); color: #fff; border-color: var(--accent-color); }
@media (max-width: 768px) {
    .timeline-container::before { left: 10px; }
    .timeline-item { padding-left: 30px; padding-right: 15px; }
    .timeline-item-date { position: static; width: auto; text-align: left; margin-bottom: 10px; font-size: 14px; }
}
</style>

<?php
    include 'include/footer.php';
?>