<?php
    include 'include/header.php';
    require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'culture-tourism');
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Culture &amp; Tourism</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Culture & Tourism</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Campus Facilities Section -->
    <section id="campus-facilities" class="campus-facilities section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!-- Hero Introduction Row -->
        <div class="hero-intro">
          <div class="row g-0 align-items-center">
            <div class="col-lg-8" data-aos="fade-right" data-aos-delay="200">
              <div class="content-wrapper">
                <div class="badge-highlight">Heart of Hausaland</div>
                <h1>Explore the Rich Culture of Kano State</h1>
                <p class="lead-text">Kano, a historic city-state, is a vibrant hub of culture, tradition, and commerce in Northern Nigeria. With a history stretching back over a thousand years, it offers a unique blend of ancient and modern life.</p>
                <div class="feature-highlights">
                  <div class="highlight-item">
                    <i class="bi bi-award"></i>
                    <div>
                      <span class="number">1000+</span>
                      <span class="label">Years of History</span>
                    </div>
                  </div>
                  <div class="highlight-item">
                    <i class="bi bi-geo-alt"></i>
                    <div>
                      <span class="number">44</span>
                      <span class="label">Local Governments</span>
                    </div>
                  </div>
                  <div class="highlight-item">
                    <i class="bi bi-people"></i>
                    <div>
                      <span class="number">20M+</span>
                      <span class="label">People</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4" data-aos="fade-left" data-aos-delay="300">
              <div class="hero-visual">
                <div class="image-stack">
                  <img src="assets/img/Council/Kano.webp" alt="Kano City Gate" class="img-fluid primary-img">
                  <div class="floating-card">
                    <i class="bi bi-bank"></i>
                    <span>Center of Commerce</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Facilities Categories Grid -->
        <div class="facilities-grid" data-aos="fade-up" data-aos-delay="200">
          <div class="category-card" data-aos="zoom-in" data-aos-delay="100">
            <div class="card-header">
              <div class="icon-wrapper">
                <i class="bi bi-landmark"></i>
              </div>
              <h3>Historical Landmarks</h3>
            </div>
            <div class="card-content">
              <div class="facility-image">
                <img src="assets/img/culture/gidan-makama.webp" alt="Gidan Makama Museum" class="img-fluid">
              </div>
              <div class="facility-list">
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Ancient Kano City Walls</span>
                </div>
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Gidan Makama Museum</span>
                </div>
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Emir's Palace (Gidan Rumfa)</span>
                </div>
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Dala and Goron Dutse Hills</span>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <a href="#" class="explore-btn">Explore Landmarks <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>

          <div class="category-card" data-aos="zoom-in" data-aos-delay="200">
            <div class="card-header">
              <div class="icon-wrapper">
                <i class="bi bi-trophy"></i>
              </div>
              <h3>Vibrant Festivals</h3>
            </div>
            <div class="card-content">
              <div class="facility-image">
                <img src="assets/img/culture/durbar.webp" alt="Durbar Festival" class="img-fluid">
              </div>
              <div class="facility-list">
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Hawan Sallah (Durbar)</span>
                </div>
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Kano Day Celebration</span>
                </div>
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Traditional Wrestling (Kokawa)</span>
                </div>
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Cultural Music and Dance</span>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <a href="#" class="explore-btn">Discover Festivals <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>

          <div class="category-card" data-aos="zoom-in" data-aos-delay="300">
            <div class="card-header">
              <div class="icon-wrapper">
                <i class="bi bi-palette"></i>
              </div>
              <h3>Traditional Crafts</h3>
            </div>
            <div class="card-content">
              <div class="facility-image">
                <img src="assets/img/culture/dye-pits.webp" alt="Kofar Mata Dye Pits" class="img-fluid">
              </div>
              <div class="facility-list">
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Kofar Mata Dye Pits</span>
                </div>
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Kurmi Market</span>
                </div>
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Leatherwork and Pottery</span>
                </div>
                <div class="facility-item">
                  <i class="bi bi-check2-circle"></i>
                  <span>Traditional Weaving</span>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <a href="#" class="explore-btn">See Local Crafts <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <!-- Interactive Campus Tour -->
        <div class="campus-tour-section" data-aos="fade-up" data-aos-delay="100">
          <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
              <div class="tour-content">
                <h2>Experience the Durbar Festival</h2>
                <p>The Hawan Sallah, or Durbar, is a spectacular royal parade of thousands of horsemen in colorful attire, celebrating the end of Ramadan. It's a testament to Kano's rich equestrian and royal traditions.</p>
                <div class="tour-features">
                  <div class="tour-feature">
                    <i class="bi bi-binoculars"></i>
                    <div>
                      <strong>Royal Procession</strong>
                      <p>See the Emir and his entourage.</p>
                    </div>
                  </div>
                  <div class="tour-feature">
                    <i class="bi bi-music-note-beamed"></i>
                    <div>
                      <strong>Traditional Music</strong>
                      <p>Hear the sounds of trumpets and drums.</p>
                    </div>
                  </div>
                  <div class="tour-feature">
                    <i class="bi bi-info-circle"></i>
                    <div>
                      <strong>Colorful Pageantry</strong>
                      <p>A feast for the eyes.</p>
                    </div>
                  </div>
                </div>
                <div class="tour-actions">
                  <a href="#" class="btn-primary">Watch Durbar Video</a>
                  <a href="#" class="btn-outline">Plan Your Visit</a>
                </div>
              </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
              <div class="tour-visual">
                <div class="video-container">
                  <video autoplay="" muted="" loop="">
                    <source src="assets/img/culture/durbar-video.mp4" type="video/mp4">
                  </video>
                  <div class="play-overlay">
                    <button class="play-btn">
                      <i class="bi bi-play-fill"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Campus Highlights Carousel -->
        <div class="highlights-carousel" data-aos="fade-up" data-aos-delay="200">
          <div class="section-header">
            <h2>Cultural Highlights</h2>
            <p>Discover the iconic sites and experiences that define Kano's cultural landscape.</p>
          </div>

          <div class="campus-slider swiper init-swiper">
            <script type="application/json" class="swiper-config">
              {
                "loop": true,
                "speed": 800,
                "autoplay": {
                  "delay": 4000
                },
                "slidesPerView": 1,
                "spaceBetween": 30,
                "navigation": {
                  "nextEl": ".swiper-button-next",
                  "prevEl": ".swiper-button-prev"
                },
                "breakpoints": {
                  "768": {
                    "slidesPerView": 2
                  },
                  "1024": {
                    "slidesPerView": 3
                  }
                }
              }
            </script>
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="highlight-card">
                  <div class="card-image">
                    <img src="assets/img/culture/emir-palace.webp" alt="Emir's Palace" class="img-fluid" loading="lazy">
                    <div class="image-overlay">
                      <span class="category-tag">Royalty</span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h4>The Emir's Palace</h4>
                    <p>A stunning example of traditional Hausa architecture and the home of the Emir of Kano.</p>
                    <div class="card-stats">
                      <div class="stat">
                        <i class="bi bi-building"></i>
                        <span>Historic Structure</span>
                      </div>
                      <div class="stat">
                        <i class="bi bi-shield-check"></i>
                        <span>Seat of Power</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="highlight-card">
                  <div class="card-image">
                    <img src="assets/img/culture/dala-hill.webp" alt="Dala Hill" class="img-fluid" loading="lazy">
                    <div class="image-overlay">
                      <span class="category-tag">History</span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h4>Dala Hill</h4>
                    <p>The legendary hill where Kano's history began, offering panoramic views of the city.</p>
                    <div class="card-stats">
                      <div class="stat">
                        <i class="bi bi-compass"></i>
                        <span>Ancient Settlement</span>
                      </div>
                      <div class="stat">
                        <i class="bi bi-camera"></i>
                        <span>Scenic Views</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="highlight-card">
                  <div class="card-image">
                    <img src="assets/img/culture/kurmi-market.webp" alt="Kurmi Market" class="img-fluid" loading="lazy">
                    <div class="image-overlay">
                      <span class="category-tag">Commerce</span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h4>Kurmi Market</h4>
                    <p>One of West Africa's oldest markets, a bustling center for trade in traditional goods.</p>
                    <div class="card-stats">
                      <div class="stat">
                        <i class="bi bi-shop"></i>
                        <span>Vibrant Stalls</span>
                      </div>
                      <div class="stat">
                        <i class="bi bi-gem"></i>
                        <span>Local Crafts</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="highlight-card">
                  <div class="card-image">
                    <img src="assets/img/culture/city-walls.webp" alt="Ancient City Walls" class="img-fluid" loading="lazy">
                    <div class="image-overlay">
                      <span class="category-tag">Defense</span>
                    </div>
                  </div>
                  <div class="card-body">
                    <h4>Ancient City Walls</h4>
                    <p>The impressive earthen fortifications that once protected the ancient city of Kano.</p>
                    <div class="card-stats">
                      <div class="stat">
                        <i class="bi bi-bricks"></i>
                        <span>14km Long</span>
                      </div>
                      <div class="stat">
                        <i class="bi bi-shield-shaded"></i>
                        <span>Historical Monument</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
          </div>
        </div>

        <!-- Traditional Arts and Cuisine -->
        <div class="traditional-arts-section" data-aos="fade-up" data-aos-delay="100">
          <div class="row">
            <div class="col-12">
              <div class="section-header">
                <h2>Traditional Arts and Cuisine</h2>
                <p>Experience the authentic flavors and artistic expressions of Kano.</p>
              </div>
            </div>
            <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
              <h3>A Taste of Kano</h3>
              <p>Kano's cuisine is rich and flavorful, reflecting its agricultural abundance. Popular dishes include:</p>
              <ul>
                <li><strong>Tuwo Shinkafa:</strong> A thick rice pudding often served with various soups (Miyan Kuka, Miyan Taushe).</li>
                <li><strong>Suya:</strong> Spicy skewered meat, a popular street food.</li>
                <li><strong>Fura da Nono:</strong> A refreshing drink made from millet and fermented milk.</li>
              </ul>
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
              <h3>Artistic Heritage</h3>
              <p>Kano is renowned for its traditional arts and crafts, passed down through generations. Key art forms include:</p>
              <ul>
                <li><strong>Textile Dyeing:</strong> The famous Kofar Mata dye pits have been in use for over 500 years.</li>
                <li><strong>Leatherwork:</strong> High-quality leather goods, from bags to footwear, are a specialty.</li>
                <li><strong>Pottery:</strong> Intricately designed pots and ceramics for both functional and decorative use.</li>
              </ul>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Campus Facilities Section -->

  </main>


<?php
    include 'include/footer.php';
?>