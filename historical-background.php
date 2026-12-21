<?php
    include 'include/header.php';
    require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'historical-background');
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title bg-success text-white">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Historical Background</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li><a href="#">About Us</a></li>
            <li class="current">Historical Background</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Historical Background Section -->
    <section id="historical-background" class="historical-background section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
          <div class="col-lg-8">
            <div class="historical-content">
              <h2>The Ancient City-State of Kano</h2>
              <p>The history of Kano is a rich tapestry that dates back over a millennium, making it one of the oldest major cities in West Africa. Its origins are traced to the Dala Hill, a significant landmark where early settlers practiced ironworking. According to the Kano Chronicle, the first King of Kano, Bagauda, a grandson of the mythical hero Bayajidda, established his rule in the year 999 AD, marking the beginning of the Hausa Kingdom of Kano.</p>

              <figure class="figure float-lg-end ms-lg-4 mb-3" style="max-width: 300px;">
                <img src="assets/img/culture/kano-chronicle.webp" class="figure-img img-fluid rounded shadow-sm" alt="An illustration representing the Kano Chronicle.">
                <figcaption class="figure-caption text-center">The Kano Chronicle documents centuries of Hausa history.</figcaption>
              </figure>

              <h3>The Hausa Kingdom and Trans-Saharan Trade</h3>
              <p>Under a long line of Hausa kings, Kano grew into a formidable city-state. Its strategic location made it a crucial hub for the trans-Saharan trade route. Merchants from across North Africa and the Sahel converged on Kano to trade in goods such as salt, gold, ivory, leather, and slaves. The city became renowned for its skilled artisans, particularly in leatherwork, textile dyeing (at the famous Kofar Mata Dye Pits), and metalworking. The construction of the great city walls (Ganuwar Kano) in the 11th and 12th centuries further solidified its status as a major commercial and defensive powerhouse.</p>
              
              <h3>The Fulani Jihad and the Kano Emirate</h3>
              <p>The 19th century brought a significant transformation with the Fulani Jihad, led by Usman dan Fodio. In 1807, the last Hausa king was overthrown, and Kano was incorporated into the Sokoto Caliphate. The Fulani established the Kano Emirate, with Suleiman as the first Emir. This period saw the consolidation of Islamic law and learning, and the Emir's Palace (Gidan Rumfa) became the center of political and religious authority, a role it maintains to this day.</p>

              <h3>Colonial Era and Modern Nigeria</h3>
              <p>In 1903, the British Empire conquered the Kano Emirate and incorporated it into the Protectorate of Northern Nigeria. The British established a new administrative system but largely ruled through the existing Emirate structure. The arrival of the railway from Lagos in 1911 further boosted Kano's commercial importance, connecting it to the sea and global markets.</p>
              <p>After Nigeria gained independence in 1960, Kano continued to be a vital center for commerce, culture, and politics. It was the capital of the Northern Region and later became the capital of the newly created Kano State in 1967. Today, Kano remains a bustling metropolis, a testament to its enduring legacy as the "Centre of Commerce" and a cradle of Hausa civilization.</p>

            </div>
          </div>
          <div class="col-lg-4">
            <div class="historical-sidebar p-3 rounded" style="background-color: #f8f9fa;">
              <div class="sidebar-item mb-4">
                <h4>Key Historical Periods</h4>
                <ul class="list-unstyled">
                  <li><i class="bi bi-check-circle text-success"></i> <span>Hausa Kingdom (999 - 1807)</span></li>
                  <li><i class="bi bi-check-circle text-success"></i> <span>Kano Emirate (1807 - 1903)</span></li>
                  <li><i class="bi bi-check-circle text-success"></i> <span>British Colonial Rule (1903 - 1960)</span></li>
                  <li><i class="bi bi-check-circle text-success"></i> <span>Post-Independence (1960 - Present)</span></li>
                </ul>
              </div>
              <div class="sidebar-item">
                <h4>Notable Landmarks</h4>
                <div class="landmark-item mb-3">
                  <img src="assets/img/culture/city-walls.webp" alt="Kano City Walls" class="img-fluid rounded mb-2">
                  <h6>Ancient City Walls</h6>
                  <p class="mb-0">A UNESCO World Heritage site candidate.</p>
                </div>
                <div class="landmark-item">
                  <img src="assets/img/culture/dye-pits.webp" alt="Kofar Mata Dye Pits" class="img-fluid rounded mb-2">
                  <h6>Kofar Mata Dye Pits</h6>
                  <p class="mb-0">In continuous use for over 500 years.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Historical Background Section -->

</main>

<?php
    include 'include/footer.php';
?>