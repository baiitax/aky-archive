<?php
    include 'include/header.php';
    require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'economy-investment');
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Economy & Investment</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li><a href="#">About Us</a></li>
            <li class="current">Economy & Investment</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Economy Section -->
    <section id="economy-investment" class="economy-investment section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 align-items-center">
          <div class="col-lg-7">
            <div class="content">
              <h3>Kano: The Commercial Nerve Center of Northern Nigeria</h3>
              <p>
                For centuries, Kano has been a pivotal hub of commerce and industry in West Africa. Its strategic location, vast market, and industrious population have cemented its status as the economic powerhouse of Northern Nigeria. The state's economy is diverse, with strong foundations in agriculture, trade, and manufacturing.
              </p>
              <p>
                The current administration is dedicated to creating a more favorable business environment by investing in infrastructure, security, and technology. We invite local and international investors to explore the immense opportunities Kano has to offer.
              </p>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="image-container text-center">
              <img src="assets/img/culture/kurmi-market.webp" class="img-fluid rounded shadow-sm" alt="Kurmi Market, a hub of commerce">
              <p class="mt-2 fst-italic"><em>Kurmi Market, one of the oldest markets in West Africa.</em></p>
            </div>
          </div>
        </div>

        <div class="section-header mt-5 text-center">
            <h2>Key Economic Sectors</h2>
            <p>Kano's economy is built on several key pillars, each offering unique investment potential.</p>
        </div>

        <div class="row gy-4 justify-content-center">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card h-100 text-center p-4">
                    <div class="feature-icon"><i class="bi bi-flower1 fs-2 text-success"></i></div>
                    <h4 class="mt-3">Agriculture</h4>
                    <p>A leading producer of groundnuts, sorghum, millet, and livestock. Opportunities exist in processing, storage, and export.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card h-100 text-center p-4">
                    <div class="feature-icon"><i class="bi bi-shop fs-2 text-success"></i></div>
                    <h4 class="mt-3">Commerce & Trade</h4>
                    <p>Home to numerous markets, including the historic Kurmi Market. A major distribution center for goods across the Sahel region.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-card h-100 text-center p-4">
                    <div class="feature-icon"><i class="bi bi-gear-wide-connected fs-2 text-success"></i></div>
                    <h4 class="mt-3">Manufacturing</h4>
                    <p>A strong industrial base in textiles, leather tanning, and food processing. The state is reviving its industrial parks.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="feature-card h-100 text-center p-4">
                    <div class="feature-icon"><i class="bi bi-laptop fs-2 text-success"></i></div>
                    <h4 class="mt-3">Technology & Innovation</h4>
                    <p>A growing tech ecosystem with a focus on fintech and agritech, supported by a young, tech-savvy population.</p>
                </div>
            </div>
        </div>

      </div>
    </section><!-- End Economy Section -->

</main>

<?php
    include 'include/footer.php';
?>
