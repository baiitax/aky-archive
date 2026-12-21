<?php
require_once 'includes/db.php';
require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'council-meeting-details');
    include 'include/header.php'; // Changed from include './include/header.php'; for consistency
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Council Meeting Details</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li><a href="council-meetings.php">Council Meetings</a></li>
            <li class="current">Details</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <?php
    $meetingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $page_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

    if ($meetingId > 0) {
        // --- View Counter Logic ---
        // Check if the user has already viewed this meeting in this session
        if (!isset($_SESSION['viewed_meetings_details']) || !in_array($meetingId, $_SESSION['viewed_meetings_details'])) {
            // Increment view count in the database
            $update_sql = "UPDATE council_meetings SET views = views + 1 WHERE id = ?";
            $stmt_update = $conn->prepare($update_sql);
            $stmt_update->bind_param("i", $meetingId);
            $stmt_update->execute();
            $stmt_update->close();

            // Mark this meeting as viewed for the current session
            if (!isset($_SESSION['viewed_meetings_details'])) {
                $_SESSION['viewed_meetings_details'] = [];
            }
            $_SESSION['viewed_meetings_details'][] = $meetingId;
        }

        // --- Fetch Meeting Data ---
        $sql = "SELECT * FROM council_meetings WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $meetingId);
        $stmt->execute();
        $result = $stmt->get_result();
        $meeting = $result->fetch_assoc();
        $stmt->close();

        if ($meeting) {
            // Decode the gallery JSON string into an array
            $meeting['gallery'] = json_decode($meeting['gallery'], true) ?: [];
        }
    } else {
        $meeting = null;
    }

    if (!$meeting) {
        echo '<section class="section"><div class="container text-center" data-aos="fade-up"><p class="fs-5">Meeting not found.</p><a href="council-meetings.php" class="btn btn-success">Back to Meetings</a></div></section>';
    } else {
    ?>

    <section id="meeting-details" class="meeting-details section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row g-5">
                <div class="col-lg-8">
                    <article class="meeting-article">
                        <h1 class="title"><?= htmlspecialchars($meeting['title']) ?></h1>

                        <div class="meta-info d-flex align-items-center mb-4">
                            <span class="me-4"><i class="bi bi-calendar-event text-success"></i> <?= htmlspecialchars(date("F j, Y", strtotime($meeting['date']))) ?></span>
                            <span><i class="bi bi-eye-fill text-success"></i> <?= htmlspecialchars($meeting['views'] ?? 0) ?> Views</span>
                        </div>

                        <?php if (!empty($meeting['featured_image']) && file_exists(ltrim($meeting['featured_image'], '/'))): ?>
                            <div class="featured-image mb-4">
                                <a href="view-image.php?path=<?= urlencode($meeting['featured_image']) ?>&title=<?= urlencode($meeting['title']) ?>" title="Click to view full image">
                                    <img src="<?= htmlspecialchars($baseUrl . $meeting['featured_image']) ?>" alt="<?= htmlspecialchars($meeting['title']) ?>" class="img-fluid rounded shadow-sm">
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-light text-center" role="alert">No featured photo available for this meeting.</div>
                        <?php endif; ?>

                        <div class="meeting-content">
                            <p class="lead"><?= nl2br(htmlspecialchars($meeting['description'])) ?></p>
                        </div>

                        <?php if (!empty($meeting['video']) && file_exists($meeting['video'])): ?>
                        <div class="meeting-video">
                            <h3>Meeting Video</h3>
                            <div class="ratio ratio-16x9">
                                <video controls>
                                    <source src="<?= htmlspecialchars($meeting['video']) ?>" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($meeting['gallery'])): ?>
                        <div class="meeting-gallery">
                            <h3>Event Gallery</h3>
                                <div class="row g-3">
                                    <?php foreach ($meeting['gallery'] as $index => $img): ?>
                                    <div class="col-md-4">
                                        <div class="gallery-item">
                                            <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($meeting['title']) ?> - Gallery Image <?= $index + 1 ?>" class="img-fluid">
                                            <div class="gallery-info">
                                                <div class="gallery-links d-flex align-items-center justify-content-center">
                                                     <?php if (!empty($img) && file_exists(ltrim($img, '/'))): ?>
                                                        <div class="featured-image mb-4">
                                                            <a href="view-image.php?path=<?= urlencode($img) ?>&title=<?= urlencode($meeting['title']) ?>" title="Click to view full image">
                                                                <img src="<?= htmlspecialchars($baseUrl . $img) ?>" alt="<?= htmlspecialchars($meeting['title']) ?>" class="img-fluid rounded shadow-sm">
                                                            </a>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="alert alert-light text-center" role="alert">No featured photo available for this meeting.</div>
                                                    <?php endif; ?>
                                                       <a href="<?= htmlspecialchars($img) ?>" class="details-link" download title="Download Image"><i class="bi bi-download"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                        </div>
                        <?php endif; ?>

                        <div class="meta-bottom mt-4 pt-4 border-top">
                            <h4>Share this Meeting</h4>
                            <div class="social-links">
                                <a href="https://twitter.com/intent/tweet?url=<?= urlencode($page_url) ?>&text=<?= urlencode($meeting['title']) ?>" target="_blank" title="Share on Twitter"><i class="bi bi-twitter-x"></i></a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($page_url) ?>" target="_blank" title="Share on Facebook"><i class="bi bi-facebook"></i></a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= urlencode($page_url) ?>&title=<?= urlencode($meeting['title']) ?>" target="_blank" title="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
                                <a href="https://wa.me/?text=<?= urlencode($meeting['title'] . ' ' . $page_url) ?>" target="_blank" title="Share on WhatsApp"><i class="bi bi-whatsapp"></i></a>
                            </div>
                        </div>

                    </article>
                </div>

                <div class="col-lg-4">
                    <div class="meeting-sidebar">
                        <div class="sidebar-widget info-widget">
                            <h3>Meeting Information</h3>
                            <ul>
                                <li><strong>Date:</strong> <?= htmlspecialchars(date("F j, Y", strtotime($meeting['date']))) ?></li>
                                <li><strong>Views:</strong> <?= htmlspecialchars($meeting['views'] ?? 0) ?></li>
                            </ul>
                        </div>

                        <?php if (!empty($meeting['pdf_path']) && file_exists($meeting['pdf_path'])): ?>
                        <div class="sidebar-widget download-widget text-center">
                            <h3>Meeting Document</h3>
                            <p>Download the official minutes or summary of the meeting.</p>
                            <a href="<?= htmlspecialchars($meeting['pdf_path']) ?>" class="btn btn-danger w-100" download>
                                <i class="bi bi-file-earmark-pdf-fill"></i> Download PDF
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php } // end else ?>
</main>

<?php include 'include/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
  const lightbox = GLightbox({
    selector: '.glightbox'
  });
</script>


<style>
.meeting-article .title { font-size: 36px; font-weight: 700; margin-bottom: 15px; }
.meeting-article .lead { font-size: 18px; color: #666; margin-bottom: 20px; }
.meeting-article .meta-info { font-size: 14px; color: #6c757d; }
.meeting-gallery, .meeting-video { margin-top: 40px; margin-bottom: 30px; }
.meeting-gallery h3, .meeting-video h3 { font-weight: 700; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #eee; }
.meeting-sidebar .sidebar-widget { margin-bottom: 30px; padding: 25px; box-shadow: 0 0 30px rgba(0,0,0,0.1); border-radius: 8px; background: #fff; }
.meeting-sidebar .sidebar-widget h3 { font-size: 20px; font-weight: 700; margin-bottom: 20px; }
.meeting-sidebar .info-widget ul { list-style: none; padding: 0; }
.meeting-sidebar .info-widget ul li { padding: 8px 0; border-bottom: 1px solid #eee; }
.meeting-sidebar .info-widget ul li:last-child { border-bottom: none; }
.meeting-sidebar .info-widget ul li strong { margin-right: 10px; }
.meeting-article .meta-bottom h4 { font-size: 16px; font-weight: 700; margin-bottom: 15px; }
.meeting-article .meta-bottom .social-links a { display: inline-block; color: #555; padding-right: 15px; font-size: 20px; line-height: 1; transition: 0.3s; }
.meeting-article .meta-bottom .social-links a:hover { color: var(--accent-color); }
.download-widget .btn-danger { background-color: #dc3545; border-color: #dc3545; }
.download-widget .btn-danger:hover { background-color: #c82333; border-color: #bd2130; }

/* Gallery styles from governors-gallery.php */
.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 0.5rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    background: #000;
}
.gallery-item img {
    transition: transform 0.4s ease, opacity 0.4s ease;
    display: block;
    width: 100%;
}
.gallery-item:hover img {
    transform: scale(1.1);
    opacity: 0.5;
}
.gallery-item .gallery-info {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 20px;
    transition: opacity 0.4s ease;
    opacity: 0;
}
.gallery-item:hover .gallery-info {
    opacity: 1;
}
.gallery-info h4 { font-size: 1.1rem; font-weight: 600; margin-bottom: 10px; color: #fff; }
.gallery-info .gallery-links a { color: #fff; margin: 0 10px; font-size: 22px; display: inline-block; transition: 0.3s; }
.gallery-info .gallery-links a:hover { color: var(--accent-color); }

.gallery-info .gallery-links .details-link {
    color: #fff;
}
</style>

<?php include './include/footer.php'; ?>