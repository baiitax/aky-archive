<?php
    include 'include/header.php';
    require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'about-us');
?>
<main class="main">

    <!-- Page Title -->
    <div class="page-title bg-success text-white">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">About Kano State</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li><a href="#">About Us</a></li>
            <li class="current">About Kano State</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- About Section -->
    <section id="about-page" class="about-page section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 align-items-center">
          <div class="col-lg-7">
            <div class="content">
              <h3>The Commercial Nerve Center of Northern Nigeria</h3>
              <p>
                Kano State, located in the North-Western region of Nigeria, is the most populous state in the country. Created on May 27, 1967, from part of the Northern Region, it has a rich history that dates back to the ancient Kingdom of Kano.
              </p>
              <p>
                The state is known as the "Centre of Commerce" due to its long-standing position as a major hub for trade and industry. Its economy is driven by agriculture, manufacturing, and a vibrant informal sector. Key agricultural products include groundnuts, cotton, millet, and sorghum.
              </p>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i> <strong>Capital:</strong> Kano City</li>
                <li><i class="bi bi-check-circle-fill"></i> <strong>Population:</strong> Over 20 million people</li>
                <li><i class="bi bi-check-circle-fill"></i> <strong>Local Government Areas:</strong> 44</li>
                <li><i class="bi bi-check-circle-fill"></i> <strong>Languages:</strong> Hausa is the predominant language.</li>
              </ul>
              <p>
                The government of Kano State is committed to fostering sustainable development, improving infrastructure, and creating an enabling environment for investment and growth. This digital archive is part of our commitment to transparency, preserving our heritage, and engaging with our citizens.
              </p>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="image-container text-center">
              <img src="assets/img/kano-map.webp" class="img-fluid rounded shadow-sm" alt="Map of Kano State">
              <p class="mt-2 fst-italic"><em>Map illustrating the 44 Local Government Areas of Kano State.</em></p>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End About Section -->

</main>
<?php
    include 'include/footer.php';
?>