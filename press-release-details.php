<?php
    include 'include/header.php';

   require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'press-release-details');

    // --- Fetch Press Release Details ---
    $release_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $sql = "SELECT * FROM press_releases WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $release_id);
    $stmt->execute();
    $press_release = $stmt->get_result()->fetch_assoc();
    $stmt->close();
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title bg-success text-white">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0"><?= htmlspecialchars($press_release['title']) ?></h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li><a href="press-releases.php">Press Releases</a></li>
            <li class="current"><?= htmlspecialchars($press_release['title']) ?></li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Press Release Details Section -->
    <section id="press-release-details" class="press-release-details section">
      <div class="container">
        <div class="row">
          <div class="col-lg-4 mx-auto">
              <img src="./<?= htmlspecialchars($press_release['featured_image']) ?>" class="img-fluid h-100" alt="">
          </div>
          <div class="col-lg-8 mx-auto">
            <div class="press-release-content">
              <h2><?= htmlspecialchars($press_release['title']) ?></h2>
              <p class="release-date"><?= date('F j, Y', strtotime($press_release['release_date'])) ?></p>
              <div class="release-excerpt"><?= htmlspecialchars($press_release['content']) ?></div>
            </div>
          </div>
        </div>
        <a href="press-releases.php" class="active-link mt-5"><< Back to Press Releases</a>
      </div>
    </section><!-- End Press Release Details Section -->

</main>

<?php
    include 'include/footer.php';
?>