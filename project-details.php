<?php
include './include/header.php';

require_once 'include/functions.php';

// Log page visit
log_page_visit($conn, 'project-details');


// Helper function to get YouTube embed URL from various YouTube link formats
function get_youtube_embed_url($url) {
    $youtube_id = '';
    $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_-]+)\??/i';
    $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))([a-zA-Z0-9_-]+)/i';

    if (preg_match($longUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    } elseif (preg_match($shortUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    }
    
    return $youtube_id ? 'https://www.youtube.com/embed/' . $youtube_id : null;
}
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Project Details</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li><a href="project-tracker.php">Project Tracking</a></li>
            <li class="current">Project Details</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <?php
    // In a real application, you would fetch this data from a database based on $_GET['id'].
    // include './init/data.php'; // No longer needed
    $projectId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $page_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

    if ($projectId > 0) {
        // Increment view count using the centralized function
        increment_view_count($conn, 'projects', $projectId);
        
        // --- Fetch Project Data ---
        $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
        $stmt->bind_param("i", $projectId);
        $stmt->execute();
        $project = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if ($project) {
            // Decode JSON fields
            $project['gallery'] = json_decode($project['gallery'], true) ?: [];
            $project['milestones'] = json_decode($project['milestones'], true) ?: [];
        }
    } else {
        $project = null;
    }

    if (!$project) {
        echo '<section class="section"><div class="container text-center" data-aos="fade-up"><p class="fs-5">Project not found.</p><a href="project-tracker.php" class="btn btn-success">Back to Projects</a></div></section>';
    } else {
    ?>

    <section id="project-details" class="project-details section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row g-5">
                <div class="col-lg-8">
                    <article class="project-article">
                        <div class="project-header">
                            <div class="meta-category">
                                <a href="#" class="category"><?= htmlspecialchars($project['category']) ?></a>
                            </div>
                            <h1 class="title"><?= htmlspecialchars($project['title']) ?></h1>
                            <p class="lead"><?= htmlspecialchars($project['lead']) ?></p>
                            <div class="project-meta d-flex justify-content-between align-items-center mb-4">
                                <span class="views-count"><i class="bi bi-eye-fill text-success"></i> <?= htmlspecialchars($project['views'] ?? 0) ?> Views</span>
                                <?php if (!empty($project['image'])): ?>
                                    <a href="<?= $baseUrl . htmlspecialchars($project['image']) ?>" class="btn btn-sm btn-outline-success" download>
                                        <i class="bi bi-download"></i> Download Image
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="project-featured-image">
                            <a href="<?= $baseUrl . htmlspecialchars($project['image']) ?>" class="glightbox" data-gallery="project-gallery" data-title="<?= htmlspecialchars($project['title']) ?>">
                                <img src="<?= $baseUrl . htmlspecialchars($project['image']) ?>" alt="<?= htmlspecialchars($project['title']) ?>" class="img-fluid rounded">
                            </a>
                        </div>

                        <div class="project-content">
                            <div class="content-section">
                                <h2>Project Overview</h2>
                                <?= $project['overview'] ?>
                            </div>

                            <?php
                            $embed_url = !empty($project['video']) ? get_youtube_embed_url($project['video']) : null;
                            if ($embed_url):
                            ?>
                            <div class="content-section">
                                <h3>Project Video</h3>
                                <div class="ratio ratio-16x9">
                                    <iframe src="<?= htmlspecialchars($embed_url) ?>" title="Project Video" allowfullscreen></iframe>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="content-section">
                                <?php if (!empty($project['milestones'])): ?>
                                <h3>Project Timeline & Milestones</h3>
                                <ul class="timeline">
                                    <?php foreach ($project['milestones'] as $milestone): 
                                        // Determine if a milestone is completed by checking if its date is in the past.
                                        $is_completed = !empty($milestone['date']) && strtotime($milestone['date']) < time();
                                    ?>
                                    <li class="<?= $is_completed ? 'completed' : '' ?>">
                                        <div class="timeline-badge"><i class="bi bi-check"></i></div>
                                        <div class="timeline-panel">
                                            <div class="timeline-heading">
                                                <h4 class="timeline-title"><?= htmlspecialchars($milestone['title']) ?></h4>
                                                <?php if(!empty($milestone['date'])): ?>
                                                <p><small class="text-muted"><i class="bi bi-calendar-event"></i> <?= date("F j, Y", strtotime($milestone['date'])) ?></small></p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="timeline-body">
                                                <p><?= htmlspecialchars($milestone['description']) ?></p>
                                            </div>
                                        </div>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($project['gallery'])): ?>
                            <div class="content-section">
                                <h3>Project Gallery</h3>
                                <div class="row g-3">
                                    <?php foreach ($project['gallery'] as $index => $img): ?>
                                    <div class="col-md-4">
                                        <div class="gallery-item position-relative">
                                            <a href="<?= $baseUrl . htmlspecialchars($img) ?>" class="glightbox" data-gallery="project-gallery" data-title="<?= htmlspecialchars($project['title']) ?> - Image <?= $index + 1 ?>">
                                            <img src="<?= $baseUrl . htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($project['title']) ?> - Gallery Image <?= $index + 1 ?>" class="img-fluid">
                                            </a>
                                            <a href="<?= $baseUrl . htmlspecialchars($img) ?>" class="btn btn-sm btn-success download-gallery-btn" download><i class="bi bi-download"></i></a>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>

                <div class="col-lg-4">
                    <div class="project-sidebar">
                        <div class="sidebar-widget project-info-widget">
                            <h3>Project Information</h3>
                            <ul>
                                <li><strong>Status:</strong> <span class="badge <?= htmlspecialchars($project['status_class']) ?>"><?= htmlspecialchars($project['status']) ?></span></li>
                                <li><strong>Ministry:</strong> <?= htmlspecialchars($project['ministry']) ?></li>
                                <li><strong>Start Date:</strong> <?= date("F j, Y", strtotime($project['start_date'])) ?></li>
                                <li><strong>Completion:</strong> <?= date("F j, Y", strtotime($project['completion_date'])) ?></li>
                            </ul>
                            <div class="progress mt-3" style="height: 25px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated <?= htmlspecialchars($project['status_class']) ?>" role="progressbar" style="width: <?= $project['progress'] ?>%;" aria-valuenow="<?= $project['progress'] ?>" aria-valuemin="0" aria-valuemax="100"><?= $project['progress'] ?>%</div>
                            </div>
                        </div>

                        <?php if (!empty($project['map_embed'])): ?>
                        <div class="sidebar-widget project-location-widget">
                            <h3>Project Location</h3>
                            <?= $project['map_embed'] ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="meta-bottom">
                <div class="social-links">
                  <a href="https://twitter.com/intent/tweet?url=<?= urlencode($page_url) ?>&text=<?= urlencode($project['title']) ?>" target="_blank" title="Share on Twitter"><i class="bi bi-twitter-x"></i></a>
                  <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($page_url) ?>" target="_blank" title="Share on Facebook"><i class="bi bi-facebook"></i></a>
                  <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= urlencode($page_url) ?>&title=<?= urlencode($project['title']) ?>" target="_blank" title="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
                  <a href="https://wa.me/?text=<?= urlencode($project['title'] . ' ' . $page_url) ?>" target="_blank" title="Share on WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
              </div><!-- End meta bottom -->
            </div>
        </div>
    </section>
    <?php } // end else ?>
</main>

<style>
/* Project Details Specific Styles */
.project-article .project-header .meta-category .category {
    display: inline-block;
    background-color: rgba(var(--accent-color-rgb), 0.1);
    color: var(--accent-color);
    padding: 6px 20px;
    border-radius: 50px;
    font-size: 14px;
    margin-bottom: 15px;
}
.project-article .project-meta {
    font-size: 14px;
    margin-bottom: 15px;
}
.project-article .title { font-size: 36px; font-weight: 700; margin-bottom: 15px; }
.project-article .lead { font-size: 18px; color: #666; margin-bottom: 20px; }
.project-featured-image { margin-bottom: 30px; }
.project-content .content-section { margin-bottom: 40px; }
.project-content .content-section h2, .project-content .content-section h3 {
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #eee;
}

/* Timeline */
.timeline { list-style: none; padding: 20px 0 20px; position: relative; }
.timeline:before {
    top: 0; bottom: 0; position: absolute; content: " ";
    width: 3px; background-color: #eeeeee; left: 30px; margin-left: -1.5px;
}
.timeline > li { margin-bottom: 20px; position: relative; }
.timeline > li:before, .timeline > li:after { content: " "; display: table; }
.timeline > li:after { clear: both; }
.timeline > li > .timeline-panel {
    width: calc( 100% - 75px ); float: right;
    border: 1px solid #d4d4d4; border-radius: 5px;
    padding: 20px; position: relative; box-shadow: 0 1px 6px rgba(0, 0, 0, 0.05);
}
.timeline > li > .timeline-panel:before {
    position: absolute; top: 26px; left: -15px; display: inline-block;
    border-top: 15px solid transparent; border-right: 15px solid #ccc;
    border-left: 0 solid #ccc; border-bottom: 15px solid transparent; content: " ";
}
.timeline > li > .timeline-panel:after {
    position: absolute; top: 27px; left: -14px; display: inline-block;
    border-top: 14px solid transparent; border-right: 14px solid #fff;
    border-left: 0 solid #fff; border-bottom: 14px solid transparent; content: " ";
}
.timeline > li > .timeline-badge {
    color: #fff; width: 50px; height: 50px; line-height: 50px;
    font-size: 1.4em; text-align: center; position: absolute;
    top: 16px; left: 30px; margin-left: -25px;
    background-color: #999999; z-index: 100;
    border-radius: 50%;
}
.timeline > li.completed > .timeline-badge { background-color: var(--accent-color); }
.timeline-title { margin-top: 0; color: inherit; }
.gallery-item .download-gallery-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 10;
    opacity: 0.8;
}

/* Sidebar */
.project-sidebar .sidebar-widget {
    margin-bottom: 30px;
    padding: 25px;
    box-shadow: 0 0 30px rgba(0,0,0,0.1);
    border-radius: 8px;
    background: #fff;
}
.project-sidebar .sidebar-widget h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 20px;
}
.project-sidebar .project-info-widget ul {
    list-style: none;
    padding: 0;
}
.project-sidebar .project-info-widget ul li {
    padding: 8px 0;
    border-bottom: 1px solid #eee;
}
.project-sidebar .project-info-widget ul li:last-child {
    border-bottom: none;
}
.project-sidebar .project-info-widget ul li strong {
    margin-right: 10px;
}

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

<?php include './include/footer.php'; ?>

</body>
</html>