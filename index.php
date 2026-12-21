<?php
    include 'include/header.php';

require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'Homepage');
    
    $breadcrumbs = [
        ['text' => 'Home', 'link' => 'index']
    ];
    
    // --- Fetch latest items for "At a Glance" section ---
    // Fetch latest project
    $project_result = $conn->query("SELECT id, title, overview, LEFT(overview, 70) as detail FROM projects WHERE status IN ('Completed', 'In Progress', 'Ongoing') LIMIT 6");
    $latest_project = $project_result->fetch_assoc();

    // Fetch latest news article
    $news_result = $conn->query("SELECT id, title, featured_image AS image, LEFT(excerpt, 70) as detail FROM news_articles WHERE status = 'published' ORDER BY published_at DESC LIMIT 1");
    $latest_news = $news_result->fetch_assoc();

    // Fetch latest press release
    $press_release_result = $conn->query("SELECT id, title, featured_image as image, LEFT(content, 70) as detail FROM press_releases ORDER BY release_date DESC LIMIT 1");
    $latest_press_release = $press_release_result->fetch_assoc();

    // Fetch latest council meeting
    $meeting_result = $conn->query("SELECT id, title, featured_image as image, LEFT(description, 70) as detail FROM council_meetings ORDER BY date DESC LIMIT 1");
    $latest_meeting = $meeting_result->fetch_assoc();

    // Fetch latest governor visitation
    $visitation_result = $conn->query("SELECT id, title, featured_image as image, LEFT(description, 70) as detail FROM governor_visitations ORDER BY visitation_date DESC LIMIT 1");
    $latest_visitation = $visitation_result->fetch_assoc();

    $glance_items = [
        'Projects' => [
            'data' => $latest_project,
            'link' => 'project-tracker.php',
            'details_link_base' => 'project-details?id=',
            'default_image' => 'assets/img/archive/projects.jpeg'
        ],
        'News' => [
            'data' => $latest_news,
            'link' => 'news.php',
            'details_link_base' => 'news-details?id=',
            'default_image' => 'assets/img/archive/press_release.jpeg'
        ],
        'Press Releases' => [
            'data' => $latest_press_release,
            'link' => 'press-releases.php',
            'details_link_base' => 'press-release-details?id=',
            'default_image' => 'assets/img/archive/press_release.jpeg'
        ],
        'Council Meetings' => [
            'data' => $latest_meeting,
            'link' => 'council-meetings.php',
            'details_link_base' => 'council-meeting-details?id=',
            'default_image' => 'assets/img/archive/Council 1.jpg'
        ],
        'Visitations' => [
            'data' => $latest_visitation,
            'link' => 'governor-visitations.php',
            'details_link_base' => 'visitation-details?id=',
            'default_image' => 'assets/img/archive/Visitation.jpeg'
        ]
    ];

    // --- Fetch Upcoming Governor's Routine ---
    $today = date('Y-m-d');
    $seven_days_later = date('Y-m-d', strtotime('+7 days'));
   
?>

<main class="main">
    <!-- Carousel Section -->
    <section id="main-carousel" class="main-carousel section">
      <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="5" aria-label="Slide 6"></button>

        </div>
        <div class="carousel-inner">
          <div class="carousel-item" style="background-image: url(assets/img/archive/Slider-6.jpeg)"></div>
          <div class="carousel-item" style="background-image: url(assets/img/archive/Slider-5.jpeg)"></div>
          <div class="carousel-item active" style="background-image: url(assets/img/archive/Slider-1.jpeg)"></div>
          <div class="carousel-item" style="background-image: url(assets/img/archive/Slider-2.jpeg)"></div>
          <div class="carousel-item" style="background-image: url(assets/img/archive/Slider-3.jpeg)"></div>
          <div class="carousel-item" style="background-image: url(assets/img/archive/Slider-4.jpeg)"></div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </section><!-- End Carousel Section -->

    <!-- Governor's Archive by Category Section -->
    <section id="governor-archive" class="governor-archive section">
        <div class="container" data-aos="fade-up">
            <div class="section-title text-center">
                <h2>Governor Abba K. Yusuf's Archive</h2>
                <p>A comprehensive repository of projects and initiatives categorized by sector.</p>
            </div>
            <div class="row gy-4">
                <?php
                $categories = [
                    'Infrastructure', 'Health', 'Education', 'Economy',
                    'Agriculture', 'Environment', 'Civil Service', 'Human Development'
                ];
                // I've created a mapping for categories to images.
                // You can update these paths to your desired images.
                $category_images = [
                    'Infrastructure' => 'assets/img/archive/INFRASTRUCTURE.png',
                    'Health' => 'assets/img/archive/HEALTH.png',
                    'Education' => 'assets/img/archive/EDUCATION.png',
                    'Economy' => 'assets/img/archive/Economy.jpeg',
                    'Agriculture' => 'assets/img/archive/AGRIC.png',
                    'Environment' => 'assets/img/archive/ENVIRONMENT.png',
                    'Civil Service' => 'assets/img/archive/CIVIL SERVICE.png',
                    'Human Development' => 'assets/img/archive/HUMAN DEV.png'
                ];
                ?>
                <?php foreach ($categories as $category): ?>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <a href="projects-by-category.php?category=<?= urlencode($category) ?>">
                        <div class="governor-archive-card" style="background-image: url('<?= htmlspecialchars($category_images[$category] ?? 'assets/img/Council/slider-1.jpeg') ?>');"></div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section><!-- End Governor's Archive Section -->

    <!-- ======= At a Glance Section ======= -->
    <section id="glance" class="glance-section section">
        <div class="container" data-aos="fade-up">
            <div class="section-title text-center">
                <h2>At a Glance</h2>
                <p>Quick links to the latest activities and information from the Kano State Government.</p>
            </div>

            <div class="row gy-4">
                <?php foreach ($glance_items as $category => $item): ?>
                    <div class="col-12">
                        <div class="glance-row-item">
                            <div class="row g-0">
                                <div class="col-md-3 glance-row-image">
                                    <?php
                                    $image_path = $item['default_image'];
                                    ?>
                                    <img src="<?= $image_path ?>" alt="<?= htmlspecialchars($category) ?>" class="img-fluid">
                                </div>
                                <div class="col-md-9 d-flex align-items-center">
                                    <div class="glance-row-content">
                                        <h3><a href="<?= $item['link'] ?>"><?= htmlspecialchars($category) ?></a></h3>
                                        <p class="mb-2">
                                            <?php if ($item['data']): ?>
                                                <strong>Latest:</strong> <a href="<?= $item['details_link_base'] . $item['data']['id'] ?>"><?= htmlspecialchars($item['data']['title']) ?></a>
                                                <br>
                                                <small class="text-muted"><?= htmlspecialchars(strip_tags($item['data']['detail'])) ?>...</small>
                                            <?php else: ?>
                                                No recent updates.
                                            <?php endif; ?>
                                        </p>
                                        <a href="<?= $item['link'] ?>" class="read-more">View All <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section><!-- End At a Glance Section -->

   

</main>


<?php
    include 'include/footer.php';
?>