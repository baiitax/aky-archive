<?php
    include 'include/header.php';
    // include 'init/data.php'; // No longer needed

  require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'news');
    
    // --- Sidebar Categories ---
    $categories_sql = "SELECT category, COUNT(id) as count FROM news_articles WHERE status = 'published' AND category IS NOT NULL AND category != '' GROUP BY category ORDER BY count DESC";
    $categories_result = $conn->query($categories_sql);
    $sidebar_categories = $categories_result->fetch_all(MYSQLI_ASSOC);
    
    // --- Search and Filter Logic ---
    $search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
    $category_filter = isset($_GET['category']) ? trim($_GET['category']) : '';

    // --- Pagination Logic ---
    $items_per_page = 6; // Number of articles per page
    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    // --- Database Query ---
    // Build WHERE clauses and parameters
    $count_where_clauses = [];
    $where_clauses = [];
    $params = [];
    $types = '';

    if (!empty($search_query)) {
        $search_sql_param = "%" . $search_query . "%";
        $count_where_clauses[] = "(title LIKE ? OR excerpt LIKE ? OR category LIKE ?)";
        $where_clauses[] = "(a.title LIKE ? OR a.excerpt LIKE ? OR a.category LIKE ?)";
        array_push($params, $search_sql_param, $search_sql_param, $search_sql_param);
        $types .= 'sss';
    }

    if (!empty($category_filter)) {
        $count_where_clauses[] = "category = ?";
        $where_clauses[] = "a.category = ?";
        $params[] = $category_filter;
        $types .= 's';
    }

    // Get total count for pagination
    $count_sql = "SELECT COUNT(id) as total FROM news_articles WHERE status = 'published'";
    if (!empty($count_where_clauses)) {
        $count_sql .= " AND " . implode(' AND ', $count_where_clauses);
    }
    $stmt_count = $conn->prepare($count_sql);
    if (!empty($params)) {
        $stmt_count->bind_param($types, ...$params);
    }
    $stmt_count->execute();
    $total_items = $stmt_count->get_result()->fetch_assoc()['total'];
    $stmt_count->close();
    
    $total_pages = ceil($total_items / $items_per_page);
    $current_page = max(1, min($current_page, $total_pages > 0 ? $total_pages : 1));
    $offset = ($current_page - 1) * $items_per_page;

    // Fetch paginated articles
    $sql = "SELECT a.id, a.title, a.excerpt AS description, a.featured_image AS img, a.category, a.published_at AS date, u.full_name AS author_name, u.profile_image AS author_img FROM news_articles a JOIN users u ON a.author_id = u.id WHERE a.status = 'published'";
    if (!empty($where_clauses)) {
        $sql .= " AND " . implode(' AND ', $where_clauses);
    }
    $sql .= " ORDER BY a.published_at DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);

    $final_params = $params;
    array_push($final_params, $items_per_page, $offset);
    $final_types = $types . 'ii';

    if (!empty($params)) {
        $stmt->bind_param($final_types, ...$final_params);
    } else {
        $stmt->bind_param("ii", $items_per_page, $offset);
    }
    $stmt->execute();
    $news_articles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">News &amp; Updates</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">News</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- News Section -->
    <section id="news" class="news section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-8">
            <div class="row mb-4 align-items-center">
                <div class="col-md-12">
                    <form class="d-flex" method="GET" action="news.php">
                        <input class="form-control me-2" type="search" name="search" placeholder="Search News..." aria-label="Search" value="<?= htmlspecialchars($search_query) ?>">
                        <button class="btn btn-success" type="submit"><i class="bi bi-search"></i></button>
                    </form>
                </div>
            </div>

            <?php if (!empty($category_filter)): ?>
            <div class="filter-active-display mb-4">
                <span class="badge bg-light text-dark fs-6 fw-normal">
                    Filtering by Category: <strong><?= htmlspecialchars($category_filter) ?></strong>
                    <a href="news.php" class="ms-2 text-danger" title="Clear filter"><i class="bi bi-x-circle-fill"></i></a>
                </span>
            </div>
            <?php endif; ?>

            <div class="row gy-4">
              <?php if (!empty($news_articles)): ?>
                <?php foreach ($news_articles as $article): ?>
                <div class="col-md-6">
                  <article class="post-item-2">
                    <div class="post-img">
                      <img src="<?= htmlspecialchars($article['img']) ?>" alt="<?= htmlspecialchars($article['title']) ?>" class="img-fluid" loading="lazy">
                    </div>
                    <div class="post-content">
                      <a href="#" class="category"><?= htmlspecialchars($article['category']) ?></a>
                      <h2 class="post-title">
                        <a href="news-details.php?id=<?= $article['id'] ?>"><?= htmlspecialchars($article['title']) ?></a>
                      </h2>
                      <p class="post-description">
                        <?= htmlspecialchars($article['description']) ?>
                      </p>
                      <div class="post-meta">
                        <div class="post-author">
                          <img src="admin/<?= htmlspecialchars($article['author_img']) ?>" alt="<?= htmlspecialchars($article['author_name']) ?>" class="img-fluid">
                          <span class="author-name"><?= htmlspecialchars($article['author_name']) ?></span>
                        </div>
                        <span class="post-date"><?= date('M d, Y', strtotime($article['date'])) ?></span>
                      </div>
                    </div>
                  </article>
                </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="col-12 mt-4 text-center">
                    <?php
                        $empty_message = "No news articles found.";
                        if (!empty($search_query) && !empty($category_filter)) {
                            $empty_message = 'No news articles found in category "<strong>' . htmlspecialchars($category_filter) . '</strong>" matching your search for "<strong>' . htmlspecialchars($search_query) . '</strong>".';
                        } elseif (!empty($search_query)) {
                            $empty_message = 'No news articles found matching your search for "<strong>' . htmlspecialchars($search_query) . '</strong>".';
                        } elseif (!empty($category_filter)) {
                            $empty_message = 'No news articles found in the category "<strong>' . htmlspecialchars($category_filter) . '</strong>".';
                        }
                    ?>
                    <p class="fs-5"><?= $empty_message ?></p>
                    <p><a href="news.php" class="btn btn-sm btn-outline-success">Clear Search & Filters</a></p>
                </div>
              <?php endif; ?>
            </div><!-- End posts list -->

            <?php if ($total_pages > 1): ?>
            <div class="pagination d-flex justify-content-center">
              <ul class="list-unstyled">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php
                        $page_params = ['page' => $i] + ($search_query ? ['search' => $search_query] : []) + ($category_filter ? ['category' => $category_filter] : []);
                    ?>
                    <li class="<?= ($i == $current_page) ? 'active' : '' ?>">
                        <a href="?<?= http_build_query($page_params) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
              </ul>
            </div><!-- End pagination -->
            <?php endif; ?>

          </div>

          <div class="col-lg-4">
            <div class="sidebar">

              <div class="sidebar-item categories">
                <h3 class="sidebar-title">Categories</h3>
                <ul class="mt-3">
                    <?php foreach ($sidebar_categories as $category): ?>
                        <li><a href="news.php?category=<?= urlencode($category['category']) ?>"><?= htmlspecialchars($category['category']) ?> <span>(<?= $category['count'] ?>)</span></a></li>
                    <?php endforeach; ?>
                    <?php if (empty($sidebar_categories)): ?>
                        <li>No categories found.</li>
                    <?php endif; ?>
                </ul>
              </div><!-- End sidebar categories-->

              <div class="sidebar-item recent-posts">
                <h3 class="sidebar-title">Recent Project Updates</h3>
                <?php
                    // This logic is a bit heavy for a sidebar, consider caching in a real-world app.
                    $projects_for_sidebar_sql = "SELECT id, title, milestones, updated_at FROM projects WHERE milestones IS NOT NULL AND milestones != '[]' ORDER BY updated_at DESC LIMIT 5";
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
            </div><!-- End Sidebar -->
          </div>
        </div>
      </div>
    </section><!-- End News Section -->

</main>

<style>
.filter-active-display .badge {
    border: 1px solid var(--border-color-light, #eee);
}
.filter-active-display .badge a {
    text-decoration: none;
}
/* Sidebar */
.sidebar { padding: 20px; box-shadow: 0 0 30px rgba(0, 0, 0, 0.1); }
.sidebar-title { font-size: 20px; font-weight: 700; padding: 0; margin: 0 0 15px 0; color: #333; position: relative; }
.sidebar-item { margin-bottom: 30px; }
.sidebar .search-form form { background: #fff; border: 1px solid #ddd; padding: 3px 10px; position: relative; display: flex; }
.sidebar .search-form input[type=text] { border: 0; padding: 4px; border-radius: 0; width: 100%; }
.sidebar .search-form button { position: absolute; top: 0; right: 0; bottom: 0; border: 0; background: none; font-size: 16px; padding: 0 15px; margin: -1px; background: var(--accent-color); color: #fff; transition: 0.3s; border-radius: 0; }
.sidebar .categories ul { list-style: none; padding: 0; }
.sidebar .categories ul li + li { margin-top: 10px; }
.sidebar .categories ul a { color: #555; display: flex; justify-content: space-between; align-items: center; }
.sidebar .categories ul a:hover { color: var(--accent-color); }
.sidebar .categories ul span { background: #f4f4f4; padding: 5px 10px; font-size: 12px; border-radius: 4px; }
.sidebar .recent-posts .post-item { display: flex; margin-bottom: 15px; }
.sidebar .recent-posts img { width: 80px; height: 60px; object-fit: cover; margin-right: 15px; }
.sidebar .recent-posts h4 { font-size: 15px; margin: 0; }
.sidebar .recent-posts h4 a { color: #333; transition: 0.3s; }
.sidebar .recent-posts h4 a:hover { color: var(--accent-color); }
.sidebar .recent-posts time { display: block; font-style: italic; font-size: 12px; color: #999; }
.sidebar .tags ul { list-style: none; padding: 0; }
.sidebar .tags ul li { display: inline-block; }
.sidebar .tags ul a { color: #777; font-size: 14px; padding: 6px 14px; margin: 0 6px 8px 0; display: inline-block; background: #f4f4f4; border-radius: 4px; }
.sidebar .tags ul a:hover { color: #fff; background: var(--accent-color); }

/* Post Item 2 for news page */
.post-item-2 { box-shadow: 0 0 20px rgba(0,0,0,0.08); transition: 0.3s; height: 100%; display: flex; flex-direction: column; }
.post-item-2 .post-img { overflow: hidden; }
.post-item-2 .post-img img { width: 100%; height: 200px; object-fit: cover; transition: transform 0.5s ease; }
.post-item-2:hover .post-img img { transform: scale(1.1); }
.post-item-2 .post-content { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
.post-item-2 .category { display: inline-block; background-color: rgba(var(--accent-color-rgb), 0.1); color: var(--accent-color); padding: 5px 15px; border-radius: 50px; font-size: 12px; margin-bottom: 10px; align-self: flex-start; }
.post-item-2 .post-title { font-size: 20px; font-weight: 700; margin-bottom: 10px; }
.post-item-2 .post-title a { color: #333; transition: 0.3s; }
.post-item-2 .post-title a:hover { color: var(--accent-color); }
.post-item-2 .post-description { color: #666; margin-bottom: 15px; flex-grow: 1; }
.post-item-2 .post-meta { display: flex; align-items: center; font-size: 14px; color: #888; }
.post-item-2 .post-author { display: flex; align-items: center; margin-right: 20px; }
.post-item-2 .post-author img { width: 30px; height: 30px; border-radius: 50%; margin-right: 8px; }
.post-item-2:hover { transform: translateY(-5px); box-shadow: 0 4px 25px rgba(0,0,0,0.12); }

/* Pagination */
.pagination { margin-top: 30px; }
.pagination ul { display: flex; padding: 0; list-style: none; }
.pagination li { margin: 0 5px; }
.pagination li a { color: #555; padding: 8px 16px; display: block; border: 1px solid #ddd; transition: 0.3s; border-radius: 4px; }
.pagination li.active a, .pagination li a:hover { background: var(--accent-color); color: #fff; border-color: var(--accent-color); }
</style>

<?php
    include 'include/footer.php';
?>