<?php
    include 'include/header.php';

  require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'governor-visitations');

    // --- Search Logic ---
    $search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
    $search_sql_param = "%" . $search_query . "%";

    // --- Pagination Logic ---
    $items_per_page = 6; // Number of visitations per page
    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    // --- Database Query ---
    // Get total count for pagination
    $count_sql = "SELECT COUNT(id) as total FROM governor_visitations";
    if (!empty($search_query)) {
        $count_sql .= " WHERE title LIKE ? OR description LIKE ?";
    }
    $stmt_count = $conn->prepare($count_sql);
    if (!empty($search_query)) {
        $stmt_count->bind_param("ss", $search_sql_param, $search_sql_param);
    }
    $stmt_count->execute();
    $total_items = $stmt_count->get_result()->fetch_assoc()['total'];
    $stmt_count->close();

    $total_pages = ceil($total_items / $items_per_page);
    $current_page = max(1, min($current_page, $total_pages > 0 ? $total_pages : 1));
    $offset = ($current_page - 1) * $items_per_page;

    // Fetch paginated visitations
    $sql = "SELECT id, title, description, visitation_date, featured_image, views FROM governor_visitations";
    if (!empty($search_query)) {
        $sql .= " WHERE title LIKE ? OR description LIKE ?";
    }
    $sql .= " ORDER BY visitation_date DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    if (!empty($search_query)) {
        $stmt->bind_param("ssii", $search_sql_param, $search_sql_param, $items_per_page, $offset);
    } else {
        $stmt->bind_param("ii", $items_per_page, $offset);
    }
    $stmt->execute();
    $governor_visitations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Governor's Visitations</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Visitations</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Visitations Section -->
    <section id="visitations" class="visitations section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row mb-4 align-items-center">
            <div class="col-md-12">
                <form class="d-flex" method="GET" action="governor-visitations.php">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search Visitations..." aria-label="Search" value="<?= htmlspecialchars($search_query) ?>">
                    <button class="btn btn-success" type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div>
        </div>

        <div class="row gy-4">
          <?php if (!empty($governor_visitations)): ?>
            <?php foreach ($governor_visitations as $visitation): ?>
            <div class="col-lg-4 col-md-6">
              <article class="post-item-2 h-100">
                <div class="post-img">
                  <img src="./<?= htmlspecialchars($visitation['featured_image']) ?>" alt="<?= htmlspecialchars($visitation['title']) ?>" class="img-fluid" loading="lazy">
                </div>
                <div class="post-content">
                  <span class="post-date"><?= date('M d, Y', strtotime($visitation['visitation_date'])) ?></span>
                  <h2 class="post-title">
                    <a href="visitation-details.php?id=<?= $visitation['id'] ?>"><?= htmlspecialchars($visitation['title']) ?></a>
                  </h2>
                  <p class="post-description">
                    <?= htmlspecialchars(substr(strip_tags($visitation['description']), 0, 120)) ?>...
                  </p>
                  <div class="post-meta">
                    <span class="views-count"><i class="bi bi-eye-fill text-success"></i> <?= htmlspecialchars($visitation['views']) ?> Views</span>
                  </div>
                </div>
              </article>
            </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12 mt-4">
                <p class="text-center fs-5">No visitations found<?php if(!empty($search_query)): ?> matching your search for "<strong><?= htmlspecialchars($search_query) ?></strong>"<?php endif; ?>.</p>
                <?php if(!empty($search_query)): ?>
                    <p class="text-center"><a href="governor-visitations.php" class="btn btn-sm btn-outline-success">Clear Search</a></p>
                <?php endif; ?>
            </div>
          <?php endif; ?>
        </div><!-- End posts list -->

        <?php if ($total_pages > 1): ?>
        <div class="pagination d-flex justify-content-center">
          <ul>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="<?= ($i == $current_page) ? 'active' : '' ?>">
                    <a href="?page=<?= $i ?><?= !empty($search_query) ? '&search=' . urlencode($search_query) : '' ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
          </ul>
        </div><!-- End pagination -->
        <?php endif; ?>

      </div>
    </section><!-- End Visitations Section -->

</main>

<style>
/* Using styles from news.php for consistency */
.post-item-2 { box-shadow: 0 0 20px rgba(0,0,0,0.08); transition: 0.3s; height: 100%; display: flex; flex-direction: column; }
.post-item-2 .post-img img { width: 100%; height: 200px; object-fit: cover; }
.post-item-2 .post-content { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
.post-item-2 .post-date { font-size: 14px; color: #888; margin-bottom: 10px; }
.post-item-2 .post-title { font-size: 20px; font-weight: 700; margin-bottom: 10px; }
.post-item-2 .post-title a { color: #333; transition: 0.3s; }
.post-item-2 .post-title a:hover { color: var(--accent-color); }
.post-item-2 .post-description { color: #666; margin-bottom: 15px; flex-grow: 1; }
.post-item-2 .post-meta { margin-top: auto; font-size: 14px; color: #888; }
.post-item-2:hover { transform: translateY(-5px); box-shadow: 0 4px 25px rgba(0,0,0,0.12); }
.pagination { margin-top: 30px; }
.pagination ul { display: flex; padding: 0; list-style: none; }
.pagination li { margin: 0 5px; }
.pagination li a { color: #555; padding: 8px 16px; display: block; border: 1px solid #ddd; transition: 0.3s; border-radius: 4px; }
.pagination li.active a, .pagination li a:hover { background: var(--accent-color); color: #fff; border-color: var(--accent-color); }
</style>

<?php
    include 'include/footer.php';
?>