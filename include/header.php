<?php
  require_once __DIR__ . '/../init/init.php';
  if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }
  $currentPage = basename($_SERVER['PHP_SELF']);

  // Define the base URL to fix asset paths
  $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
  $baseUrl = $protocol . $_SERVER['HTTP_HOST'] . '/kanoarchieve/';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>AKY Archive -- Kano State</title>
  <meta content="A digital archive of the projects, activities, and achievements of the Kano State Government under Governor Abba K. Yusuf." name="description">
  <meta content="Kano State, Abba Kabir Yusuf, Projects, News, Archive, Government" name="keywords">
  

  <!-- Favicons -->
  <link href="<?= $baseUrl ?>assets/img/logo.jpg" rel="icon">
  <link href="<?= $baseUrl ?>assets/img/logo.jpg" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= $baseUrl ?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $baseUrl ?>assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= $baseUrl ?>assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?= $baseUrl ?>assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="<?= $baseUrl ?>assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?= $baseUrl ?>assets/css/main.css" rel="stylesheet">

</head>

<body class="index-page">

  <div class="top-bar d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl d-flex justify-content-center justify-content-lg-end align-items-center">
      <span class="hashtag me-3">#AbbaIsWorking</span>
      <div class="social-links d-flex align-items-center">
        <a href="https://twitter.com/search?q=%23AbbaIsWorking" target="_blank" class="twitter"><i class="bi bi-twitter"></i></a>
        <a href="https://www.facebook.com/hashtag/abbaisworking" target="_blank" class="facebook"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/explore/tags/abbaisworking/" target="_blank" class="instagram"><i class="bi bi-instagram"></i></a>
      </div>
    </div>
  </div>

  <div class="top-bar d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl d-flex justify-content-center justify-content-lg-end align-items-center">
      <span class="hashtag me-3">Governor's Official Handles</span>
      <div class="social-links d-flex align-items-center">
        <a href="https://x.com/kyusufabba" target="_blank" class="twitter"><i class="bi bi-twitter"></i></a>
        <a href="https://www.facebook.com/shere/abba_kabir_yusuf" target="_blank" class="facebook"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/abba_kabir_yusuf/" target="_blank" class="instagram"><i class="bi bi-instagram"></i></a>
      </div>
    </div>
  </div>

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
      <a href="index" class="logo d-flex align-items-center">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <img src="<?= $baseUrl ?>assets/img/logo.jpg" class="img-fluid align-self-center mx-auto" alt="Kano Archive Logo">
        <!-- <h1 class="sitename">Kano Archive</h1> -->
      </a>

    <nav id="navmenu" class="navmenu">
        <?php
          $aboutPages = ['about-kano.php', 'historical-background.php', 'local-government-areas.php', 'economy-and-investment.php', 'culture-and-tourism.php'];
        ?>
        <ul>
          <li><a href="index.php" class="<?= ($currentPage == 'index.php' ? 'active' : '') ?>">Home</a></li>
          <li><a href="meet-the-governor.php" class="<?= ($currentPage == 'meet-the-governor.php' ? 'active' : '') ?>">Meet The Governor</a></li>
          <li class="dropdown"><a href="project-tracker.php" class="<?= (in_array($currentPage, ['project-tracker.php', 'project-details.php', 'project-updates.php']) ? 'active' : '') ?>"><span>Projects</span> </a></li>
          <li class="dropdown"><a href="#" class="<?= (in_array($currentPage, $aboutPages) ? 'active' : '') ?>"><span>About Us</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="about-kano.php">About Kano</a></li>
                <li><a href="historical-background.php">Historical Background</a></li>
                <li><a href="local-government-areas.php">Local Government Areas</a></li>
                <li><a href="economy-and-investment.php">Economy and Investment</a></li>
                <li><a href="culture-and-tourism.php">Culture and Tourism</a></li>
              </ul>
            </li>
            <li><a href="governors-gallery.php" class="<?= ($currentPage == 'governors-gallery.php' ? 'active' : '') ?>">Gallery</a></li>
            <li><a href="video-gallery.php" class="<?= ($currentPage == 'video-gallery.php' ? 'active' : '') ?>">Video's Gallery</a></li>
          <li><a href="weekly-recap.php" class="<?= ($currentPage == 'weekly-recap.php' ? 'active' : '') ?>">Weekly Recap</a></li>
          <li><a href="council-meetings.php" class="<?= (in_array($currentPage, ['council-meetings.php', 'council-meeting-details.php']) ? 'active' : '') ?>">Council Meetings</a></li>
          <li><a href="contact.php" class="<?= ($currentPage == 'contact.php' ? 'active' : '') ?>">Feedback <i class="bi bi-chat-left-text text-danger"></i></a></li>
        </ul>
    </nav>

      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </div>
  </header>

  
