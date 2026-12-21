<?php
    include 'include/header.php';
    require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'news-details');

    // --- Handle Comment Submission ---
    $comment_message = '';
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_comment'])) {
        // Basic validation
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $comment_text = trim($_POST['comment']);
        $post_id = (int)($_POST['article_id'] ?? 0);

        if (!empty($name) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($comment_text) && $post_id > 0) {
            $stmt_comment = $conn->prepare("INSERT INTO comments (article_id, name, email, comment) VALUES (?, ?, ?, ?)");
            $stmt_comment->bind_param("isss", $post_id, $name, $email, $comment_text);
            if ($stmt_comment->execute()) {
                // Redirect to the same page to prevent form resubmission
                header("Location: " . $_SERVER['REQUEST_URI'] . "&comment=success");
                exit();
            }
            $stmt_comment->close();
        }
    }

    // 1. Get ID and validate
    if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
        echo "<main class='main'><div class='container text-center py-5'><h2>Invalid News Article ID.</h2><p><a href='news.php'>Return to News</a></p></div></main>";
        include 'include/footer.php';
        exit;
    }
    $article_id = (int)$_GET['id'];

    // 2. Increment view count using centralized function
    increment_view_count($conn, 'news_articles', $article_id);

    // 3. Fetch article details
    $sql = "SELECT a.id, a.title, a.content, a.featured_image, a.category, a.published_at, u.full_name AS author_name, u.profile_image AS author_img FROM news_articles a JOIN users u ON a.author_id = u.id WHERE a.id = ? AND a.status = 'published'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $article_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $article = $result->fetch_assoc();
    $stmt->close();

    // 4. Handle not found
    if (!$article) {
        echo "<main class='main'><div class='container text-center py-5'><h2>News Article Not Found.</h2><p>The article you are looking for does not exist or has been removed.</p><p><a href='news.php'>Return to News</a></p></div></main>";
        include 'include/footer.php';
        exit;
    }

    // --- Fetch Comments ---
    $comments_sql = "SELECT name, email, comment, created_at FROM comments WHERE article_id = ? ORDER BY created_at DESC";
    $stmt_comments_fetch = $conn->prepare($comments_sql);
    $stmt_comments_fetch->bind_param("i", $article_id);
    $stmt_comments_fetch->execute();
    $comments_result = $stmt_comments_fetch->get_result();
    $comments = $comments_result->fetch_all(MYSQLI_ASSOC);
    $stmt_comments_fetch->close();
    $comment_count = count($comments);

    // --- Fetch Related Articles ---
    $related_sql = "SELECT id, title, featured_image, published_at FROM news_articles WHERE category = ? AND id != ? AND status = 'published' ORDER BY published_at DESC LIMIT 4";
    $stmt_related = $conn->prepare($related_sql);
    $stmt_related->bind_param("si", $article['category'], $article_id);
    $stmt_related->execute();
    $related_articles = $stmt_related->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_related->close();

    // 5. Fetch sidebar data
    // Categories
    $categories_sql = "SELECT category, COUNT(id) as count FROM news_articles WHERE status = 'published' AND category IS NOT NULL AND category != '' GROUP BY category ORDER BY count DESC";
    $categories_result = $conn->query($categories_sql);
    $sidebar_categories = $categories_result->fetch_all(MYSQLI_ASSOC);

    // Recent Project Updates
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

    // For social sharing
    $page_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">News Details</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li><a href="news.php">News</a></li>
            <li class="current"><?= htmlspecialchars(substr($article['title'] ?? '', 0, 50)) . (strlen($article['title'] ?? '') > 50 ? '...' : '') ?></li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- News Details Section -->
    <section id="news-details" class="news-details section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-8">
            <article class="post-content">
              <div class="post-img">
                <img src="<?= $baseUrl . htmlspecialchars($article['featured_image'] ?? '') ?>" alt="<?= htmlspecialchars($article['title'] ?? '') ?>" class="img-fluid">
              </div>

              <h2 class="title"><?= htmlspecialchars($article['title'] ?? '') ?></h2>

              <div class="meta-top">
                <ul>
                  <li class="d-flex align-items-center"><i class="bi bi-person"></i> <span><?= htmlspecialchars($article['author_name'] ?? 'Unknown Author') ?></span></li>
                  <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <time datetime="<?= date('Y-m-d', strtotime($article['published_at'])) ?>"><?= date('M d, Y', strtotime($article['published_at'])) ?></time></li>
                  <li class="d-flex align-items-center"><i class="bi bi-folder2-open"></i> <a href="news.php?category=<?= urlencode($article['category'] ?? '') ?>"><?= htmlspecialchars($article['category'] ?? 'Uncategorized') ?></a></li>
                </ul>
              </div><!-- End meta top -->

              <div class="content">
                <?= $article['content'] /* Assuming content is sanitized upon saving */ ?>
              </div><!-- End post content -->

              <div class="meta-bottom">
                <div class="social-links">
                  <a href="https://twitter.com/intent/tweet?url=<?= urlencode($page_url) ?>&text=<?= urlencode($article['title'] ?? '') ?>" target="_blank" title="Share on Twitter"><i class="bi bi-twitter-x"></i></a>
                  <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($page_url) ?>" target="_blank" title="Share on Facebook"><i class="bi bi-facebook"></i></a>
                  <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= urlencode($page_url) ?>&title=<?= urlencode($article['title'] ?? '') ?>" target="_blank" title="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
                  <a href="https://wa.me/?text=<?= urlencode(($article['title'] ?? '') . ' ' . $page_url) ?>" target="_blank" title="Share on WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
              </div><!-- End meta bottom -->

            </article><!-- End post article -->
          </div>

          <div class="col-lg-4">
            <div class="sidebar">

              <div class="sidebar-item categories">
                <h3 class="sidebar-title">Categories</h3>
                <ul class="mt-3">
                    <?php foreach ($sidebar_categories as $category): ?>
                        <li><a href="news.php?category=<?= urlencode($category['category'] ?? '') ?>"><?= htmlspecialchars($category['category'] ?? '') ?> <span>(<?= $category['count'] ?>)</span></a></li>
                    <?php endforeach; ?>
                    <?php if (empty($sidebar_categories)): ?>
                        <li>No categories found.</li>
                    <?php endif; ?>
                </ul>
              </div><!-- End sidebar categories-->

              <div class="sidebar-item recent-posts">
                <h3 class="sidebar-title">Recent Project Updates</h3>
                <?php foreach($latest_milestones as $milestone): ?>
                <div class="post-item">
                    <i class="bi bi-clipboard-check-fill fs-2 text-success me-4"></i>
                    <div>
                        <h4><a href="project-details.php?id=<?= $milestone['project_id'] ?>"><?= htmlspecialchars($milestone['milestone_title'] ?? '') ?></a></h4>
                        <time datetime="<?= date('Y-m-d', strtotime($milestone['milestone_date'])) ?>"><?= date('M d, Y', strtotime($milestone['milestone_date'])) ?></time>
                    </div>
                </div><!-- End recent post item-->
                <?php endforeach; ?>
                 <?php if (empty($latest_milestones)): ?>
                    <p>No recent project updates.</p>
                <?php endif; ?>
                <div class="text-center mt-2">
                    <a href="project-updates.php" style="font-size: 14px;">View All Updates &raquo;</a>
                </div>
              </div><!-- End sidebar recent project updates-->

            </div><!-- End Sidebar -->
          </div>
        </div>
      </div>
    </section><!-- End News-details Section -->

</main>

<style>
/* Sidebar Styles (copied from news.php for consistency) */
.sidebar { padding: 20px; box-shadow: 0 0 30px rgba(0, 0, 0, 0.1); }
.sidebar-title { font-size: 20px; font-weight: 700; padding: 0; margin: 0 0 15px 0; color: #333; position: relative; }
.sidebar-item { margin-bottom: 30px; }
.sidebar .categories ul { list-style: none; padding: 0; }
.sidebar .categories ul li + li { margin-top: 10px; }
.sidebar .categories ul a { color: #555; display: flex; justify-content: space-between; align-items: center; }
.sidebar .categories ul a:hover { color: var(--accent-color); }
.sidebar .categories ul span { background: #f4f4f4; padding: 5px 10px; font-size: 12px; border-radius: 4px; }
.sidebar .recent-posts .post-item { display: flex; margin-bottom: 15px; }
.sidebar .recent-posts h4 { font-size: 15px; margin: 0; }
.sidebar .recent-posts h4 a { color: #333; transition: 0.3s; }
.sidebar .recent-posts h4 a:hover { color: var(--accent-color); }
.sidebar .recent-posts time { display: block; font-style: italic; font-size: 12px; color: #999; }

/* Comments Section */
.comments { margin-top: 30px; }
.comments-title { font-size: 24px; font-weight: 700; margin-bottom: 20px; }
.comment .avatar { width: 50px; height: 50px; }
.comment .avatar-img { width: 100%; height: 100%; object-fit: cover; }
.comment-meta h6 { font-size: 16px; margin-bottom: 5px; }
.comment-meta span { font-size: 12px; }
.comment-body { font-size: 15px; color: #444; }

/* Reply Form */
.reply-form { margin-top: 30px; padding: 30px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1); }
.reply-form h4 { font-size: 22px; font-weight: bold; margin-bottom: 10px; }
.reply-form p { font-size: 14px; color: #6c757d; }
.reply-form .form-group { margin-bottom: 20px; }
.reply-form .btn-primary { padding: 10px 20px; }

/* Related Posts */
.related-posts .related-title { font-size: 24px; font-weight: 700; margin-bottom: 20px; }
.related-posts article { box-shadow: 0 2px 10px rgba(0,0,0,0.08); padding: 15px; border-radius: 5px; }
.related-posts .post-img img { border-radius: 5px; }
/* News Details Page Specific Styles */
.news-details .post-content { box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1); padding: 30px; }
.news-details .post-img { margin: -30px -30px 20px -30px; overflow: hidden; }
.news-details .title { font-size: 28px; font-weight: 700; color: #333; margin-bottom: 20px; }
.news-details .meta-top { margin-bottom: 20px; color: #6c757d; }
.news-details .meta-top ul { display: flex; flex-wrap: wrap; list-style: none; align-items: center; padding: 0; margin: 0; }
.news-details .meta-top ul li + li { padding-left: 20px; }
.news-details .meta-top i { font-size: 16px; margin-right: 8px; line-height: 0; color: var(--accent-color); }
.news-details .meta-top a { color: #6c757d; font-size: 14px; display: inline-block; line-height: 1; }
.news-details .content { font-size: 16px; }
.news-details .content h3 { font-size: 22px; margin-top: 30px; font-weight: bold; }
.news-details .content blockquote { overflow: hidden; background-color: #f6f6f6; padding: 40px; position: relative; text-align: center; margin: 20px 0; }
.news-details .content blockquote p { color: #444; line-height: 1.6; margin-bottom: 0; font-style: italic; font-size: 18px; font-weight: 500; }
.news-details .meta-bottom { padding-top: 10px; border-top: 1px solid #eee; }
.news-details .meta-bottom i { color: #333; }
.news-details .meta-bottom .social-links a { display: inline-block; color: rgba(51, 51, 51, 0.5); padding: 0 10px 10px 0; font-size: 18px; line-height: 1; transition: 0.3s; }
.news-details .meta-bottom .social-links a:hover { color: var(--accent-color); }
</style>

<?php
    include 'include/footer.php';
?>