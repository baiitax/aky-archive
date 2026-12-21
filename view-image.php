<?php
include 'include/header.php';

$image_path = $_GET['path'] ?? '';
$image_title = $_GET['title'] ?? 'View Image';

// Basic security check: ensure the path is within expected directories and the file exists.
$allowed_dirs = ['uploads/', 'assets/img/'];
$is_allowed = false;
foreach ($allowed_dirs as $dir) {
    if (strpos($image_path, $dir) === 0) {
        $is_allowed = true;
        break;
    }
}

if (!$is_allowed || !file_exists($image_path)) {
    echo '<main class="main"><section class="section"><div class="container text-center" data-aos="fade-up"><div class="alert alert-danger">Image not found or access denied.</div><a href="javascript:history.back()" class="btn btn-success">Go Back</a></div></section></main>';
    include 'include/footer.php';
    exit;
}
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0"><?= htmlspecialchars($image_title) ?></h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">View Image</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <section id="image-viewer" class="image-viewer section">
        <div class="container text-center" data-aos="fade-up">
            <div class="mb-4">
                <img src="<?= htmlspecialchars($baseUrl . $image_path) ?>" alt="<?= htmlspecialchars($image_title) ?>" class="img-fluid rounded shadow-lg" style="max-height: 80vh;">
            </div>
            <a href="<?= htmlspecialchars($baseUrl . $image_path) ?>" class="btn btn-lg btn-success" download>
                <i class="bi bi-download"></i> Download Image
            </a>
            <a href="javascript:history.back()" class="btn btn-lg btn-secondary">
                <i class="bi bi-arrow-left"></i> Go Back
            </a>
        </div>
    </section>

</main>

<?php include 'include/footer.php'; ?>