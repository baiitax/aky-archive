<?php
    include 'include/header.php';

    require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'governors-gallery');
    
    // Fetch total number of images
    $total_images_result = $conn->query("SELECT COUNT(id) as total FROM governors_gallery");
    $total_images = $total_images_result->fetch_assoc()['total'];

    $limit = 8; // Number of images to show initially and per "load more" click

    // Fetch initial gallery images
    $stmt = $conn->prepare("SELECT id, title, description, image_path FROM governors_gallery ORDER BY created_at DESC LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $images = [];
    if ($result) {
        $images = $result->fetch_all(MYSQLI_ASSOC);
    }
    $stmt->close();
?>

<link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">
<style>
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
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0) 100%);
        color: white;
        padding: 25px 20px 20px 20px;
        transition: opacity 0.4s ease, transform 0.4s ease;
        opacity: 0;
        transform: translateY(20px);
    }
    .gallery-item:hover .gallery-info {
        opacity: 1;
        transform: translateY(0);
    }
    .gallery-info h4 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 5px;
        color: #fff;
    }
    .gallery-info p {
        font-size: 0.9rem;
        margin-bottom: 0;
        color: #eee;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<main class="main">

    <!-- Page Title -->
    <div class="page-title bg-success text-white">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Governor's Gallery</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Governor's Gallery</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Gallery Section -->
    <section id="gallery" class="gallery section">
      <div class="container">
        <div class="row gy-4 justify-content-center">
            <?php if (!empty($images)): foreach ($images as $image): ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="gallery-item">
                        <a href="<?php echo htmlspecialchars($image['image_path']); ?>" class="gallery-lightbox" data-gallery="governors-gallery" title="<?php echo htmlspecialchars($image['title']); ?>" data-description="<?php echo htmlspecialchars($image['description']); ?>">
                            <img src="<?php echo htmlspecialchars($image['image_path']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($image['title']); ?>">
                            <div class="gallery-info">
                                <h4><?php echo htmlspecialchars($image['title']); ?></h4>
                                <?php if (!empty($image['description'])): ?>
                                    <p><?php echo htmlspecialchars($image['description']); ?></p>
                                <?php endif; ?>
                                <div class="gallery-links d-flex align-items-center justify-content-center">
                                    <?php
                                        $description_html = htmlspecialchars("<div class='text-start'><h5>" . addslashes($image['title']) . "</h5><p>" . addslashes($image['description']) . "</p><a href='" . $image['image_path'] . "' download='" . basename($image['image_path']) . "' class='btn btn-success btn-sm mt-2'><i class='bi bi-download'></i> Download</a></div>", ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <a href="<?= htmlspecialchars($image['image_path']) ?>" title="<?= htmlspecialchars($image['title']) ?>" class="glightbox preview-link" data-description="<?= $description_html ?>"><i class="bi bi-arrows-angle-expand"></i></a>
                                    <a href="<?= htmlspecialchars($image['image_path']) ?>" class="details-link" download="<?= basename($image['image_path']) ?>" title="Download Image"><i class="bi bi-download"></i></a>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <div class="col-12 text-center">
                    <p>The gallery is currently empty.</p>
                </div>
            <?php endif; ?>
        </div>
      </div>
    </section><!-- End Gallery Section -->

    <?php if ($total_images > $limit): ?>
    <div class="text-center mb-5" id="load-more-container">
        <button id="load-more-btn" class="btn btn-outline-success">
            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            Load More</button>
    </div>
    <?php endif; ?>

</main>

<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loadMoreBtn = document.getElementById('load-more-btn');
    const spinner = loadMoreBtn ? loadMoreBtn.querySelector('.spinner-border') : null;
    const galleryContainer = document.querySelector('#gallery .row');
    let offset = <?php echo $limit; ?>;
    const limit = <?php echo $limit; ?>;
    const totalImages = <?php echo $total_images; ?>;
    const lightbox = GLightbox({ selector: '.gallery-lightbox' });

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            spinner.classList.remove('d-none');
            loadMoreBtn.disabled = true;
            loadMoreBtn.firstChild.textContent = ' Loading... ';

            fetch(`load-more-gallery.php?offset=${offset}&limit=${limit}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.images.length > 0) {
                        data.images.forEach(image => {
                            const col = document.createElement('div');
                            col.className = 'col-xl-3 col-lg-4 col-md-6';
                            col.innerHTML = `
                                <div class="gallery-item">
                                    <a href="${image.image_path}" class="gallery-lightbox" data-gallery="governors-gallery" title="${image.title}" data-description="${escapeHtml(image.description)}">
                                        <img src="${image.image_path}" class="img-fluid" alt="${image.title}">
                                        <div class="gallery-info"><h4>${image.title}</h4>${image.description ? `<p>${image.description}</p>` : ''}</div>
                                    </a>
                                </div>`;
                            galleryContainer.appendChild(col);
                        });

                        offset += data.images.length;

                        // Refresh lightbox to include new items
                        lightbox.reload();

                        if (offset >= totalImages) {
                            loadMoreBtn.parentElement.style.display = 'none';
                        } else {
                            loadMoreBtn.firstChild.textContent = 'Load More';
                            loadMoreBtn.disabled = false;
                        }
                    } else {
                        loadMoreBtn.parentElement.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error fetching more images:', error);
                    loadMoreBtn.firstChild.textContent = 'Error. Try Again.';
                    loadMoreBtn.disabled = false;
                })
                .finally(() => {
                    spinner.classList.add('d-none');
                });
        });
    }

    function escapeHtml(unsafe) {
        return unsafe
             .replace(/&/g, "&amp;")
             .replace(/</g, "&lt;")
             .replace(/>/g, "&gt;")
             .replace(/"/g, "&quot;")
             .replace(/'/g, "&#039;");
    }
});
</script>

<?php include 'include/footer.php'; ?>
