<?php
    include 'include/header.php';
    require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'visitation-details');

    $visitation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>

<link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">

<?php
    // --- Fetch Visitation Details ---
    $visitation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    increment_view_count($conn, 'governor_visitations', $visitation_id);
    $sql = "SELECT * FROM governor_visitations WHERE id = ?";    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $visitation_id);
    $stmt->execute();
    $visitation = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$visitation) {
        // Optional: Redirect to a 404 page or show an error
        echo "<p>Visitation not found.</p>";
        include 'include/footer.php';
        exit();
    }

    $gallery_images = json_decode($visitation['gallery'] ?? '[]', true);
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0"><?= htmlspecialchars($visitation['title']) ?></h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li><a href="governor-visitations.php">Visitations</a></li>
            <li class="current"><?= htmlspecialchars($visitation['title']) ?></li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Visitation Details Section -->
    <section id="visitation-details" class="visitation-details section">
      <div class="container">
        <div class="row">
          <div class="col-lg-8 mx-auto">
            <div class="visitation-content">
              <h2><?= htmlspecialchars($visitation['title']) ?></h2>
              <p class="visitation-date"><?= date('F j, Y', strtotime($visitation['visitation_date'])) ?></p>
              <div class="visitation-description"><?= $visitation['description'] ?></div>
              
              <?php if (!empty($gallery_images) && is_array($gallery_images)): ?>
              <div class="visitation-gallery mt-5">
                  <h3 class="mb-4">Gallery</h3>
                  <div class="row">
                      <?php foreach ($gallery_images as $image_path): ?>
                          <div class="col-lg-3 col-md-4 col-6 mb-4">
                              <div class="gallery-item">
                                  <a href="<?= $baseUrl . htmlspecialchars($image_path) ?>" class="gallery-lightbox" data-gallery="visitation-gallery">
                                      <img src="<?= $baseUrl . htmlspecialchars($image_path) ?>" class="img-fluid" alt="Gallery Image for <?= htmlspecialchars($visitation['title']) ?>">
                                  </a>
                                  <a href="<?= $baseUrl . htmlspecialchars($image_path) ?>" class="btn btn-sm btn-success download-gallery-btn" download><i class="bi bi-download"></i></a>
                              </div>
                          </div>
                      <?php endforeach; ?>
                  </div>
              </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Visitation Details Section -->

</main>

<?php
    include 'include/footer.php';
?>

<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
  const lightbox = GLightbox({ selector: '.gallery-lightbox' });
</script>
