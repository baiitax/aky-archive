<?php
include 'include/header.php';
require_once 'include/functions.php';

// Log page visit
log_page_visit($conn, 'projects-by-category');

if (!isset($_GET['category']) || empty($_GET['category'])) {
    echo '<main class="main"><section class="section"><div class="container"><div class="alert alert-danger">No category specified.</div></div></section></main>';
    include 'include/footer.php';
    exit;
}

$category = urldecode($_GET['category']);
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';

// --- Pagination Logic ---
$items_per_page = 9;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// --- Database Query ---
// First, get the total count for pagination
$count_sql = "SELECT COUNT(id) as total FROM projects WHERE category = ?";
$count_params = [$category];
$count_param_types = 's';
if (!empty($search_term)) {
    $count_sql .= " AND (title LIKE ? OR `lead` LIKE ? OR overview LIKE ?)";
    $like_search_term = '%' . $search_term . '%';
    array_push($count_params, $like_search_term, $like_search_term, $like_search_term);
    $count_param_types .= 'sss';
}
$stmt_count = $conn->prepare($count_sql);
$stmt_count->bind_param($count_param_types, ...$count_params);
$stmt_count->execute();
$total_items = $stmt_count->get_result()->fetch_assoc()['total'];
$stmt_count->close();

$total_pages = ceil($total_items / $items_per_page);
$current_page = max(1, min($current_page, $total_pages > 0 ? $total_pages : 1));
$offset = ($current_page - 1) * $items_per_page;

// Now, fetch the paginated results
$sql = "SELECT id, title, category, image, `lead`, overview FROM projects WHERE category = ?";
$params = [$category];
$param_types = 's';
if (!empty($search_term)) {
    $sql .= " AND (title LIKE ? OR `lead` LIKE ? OR overview LIKE ?)";
    $like_search_term = '%' . $search_term . '%';
    array_push($params, $like_search_term, $like_search_term, $like_search_term);
    $param_types .= 'sss';
}
$sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
$params[] = $items_per_page;
$params[] = $offset;
$param_types .= 'ii';
 
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    // Handle prepare error
    echo '<main class="main"><section class="section"><div class="container"><div class="alert alert-danger">Failed to prepare the database query.</div></div></section></main>';
    include 'include/footer.php';
    exit;
}
$stmt->bind_param($param_types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$projects = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<main class="main">

<!-- Page Title -->
    <div class="page-title bg-success text-white">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Projects: <?= htmlspecialchars($category) ?></h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index">Home</a></li>
            <li class="current">Projects: <?= htmlspecialchars($category) ?></li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->


    <!-- ======= Projects Section ======= -->
    <section id="projects-by-category" class="projects-by-category section">
        <div class="container" data-aos="fade-up">

            <!-- Search Bar -->
            <div class="row mb-5">
                <div class="col-md-8 offset-md-2">
                    <form action="projects-by-category" method="get" class="d-flex">
                        <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
                        <input type="text" name="search" class="form-control me-2" placeholder="Search projects in <?= htmlspecialchars($category) ?>..." value="<?= htmlspecialchars($search_term) ?>">
                        <button type="submit" class="btn btn-outline-success">Search</button>
                    </form>
                </div>
            </div>

            <div class="row gy-4">
                <?php if (count($projects) > 0): ?>
                    <?php foreach ($projects as $project): ?>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="card h-100">
                                <img src="<?= htmlspecialchars($base_url . $project['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($project['title']) ?>" style="height: 200px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <p class="card-category small text-muted"><?= htmlspecialchars($project['category']) ?></p>
                                    <h5 class="card-title"><?= htmlspecialchars($project['title']) ?></h5>
                                    <p class="card-text flex-grow-1"><?= htmlspecialchars(substr($project['lead'], 0, 100)) ?>...</p>
                                    <a href="project-details.php?id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-success mt-auto align-self-start">Read More</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <p class="text-center">No projects found in the "<?= htmlspecialchars($category) ?>" category<?php if (!empty($search_term)): ?>
                            matching "<strong><?= htmlspecialchars($search_term) ?></strong>"<?php endif; ?>.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="pagination d-flex justify-content-center mt-5">
                <ul>
                    <?php
                        $base_query = 'category=' . urlencode($category);
                        if (!empty($search_term)) {
                            $base_query .= '&search=' . urlencode($search_term);
                        }
                    ?>
                    <?php if ($current_page > 1): ?>
                        <li><a href="?page=<?= $current_page - 1 ?>&<?= $base_query ?>">&laquo;</a></li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="<?= ($i == $current_page) ? 'active' : '' ?>">
                            <a href="?page=<?= $i ?>&<?= $base_query ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($current_page < $total_pages): ?>
                        <li><a href="?page=<?= $current_page + 1 ?>&<?= $base_query ?>">&raquo;</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php endif; ?>

        </div>
    </section><!-- End Projects Section -->

</main><!-- End #main -->

<style>
.pagination { margin-top: 30px; }
.pagination ul { display: flex; padding: 0; list-style: none; }
.pagination li { margin: 0 5px; }
.pagination li a { color: #555; padding: 8px 16px; display: block; border: 1px solid #ddd; transition: 0.3s; border-radius: 4px; }
.pagination li.active a, .pagination li a:hover { background: var(--accent-color); color: #fff; border-color: var(--accent-color); }
</style>

<?php
include 'include/footer.php';
?>