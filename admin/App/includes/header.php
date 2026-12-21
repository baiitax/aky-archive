<?php
require_once __DIR__ . '/init.php';

// --- Breadcrumb Logic ---
$page_titles = [
    'index.php' => 'Dashboard',
    'profile.php' => 'My Profile',
    'edit-profile.php' => 'Edit Profile',
    'projects.php' => 'Projects',
    'add-project.php' => 'Add Project',
    'edit-project.php' => 'Edit Project',
    'council-meetings.php' => 'Council Meetings',
    'add-council-meeting.php' => 'Add Council Meeting',
    'edit-council-meeting.php' => 'Edit Council Meeting',
    'news.php' => 'News',
    'add-news.php' => 'Add News Article',
    'edit-news.php' => 'Edit News Article',
    'press-releases.php' => 'Press Releases',
    'add-press-release.php' => 'Add Press Release',
    'edit-press-release.php' => 'Edit Press Release',
    'governor-visitations.php' => "Governor's Visitations",
    'add-visitation.php' => 'Add Visitation',
    'edit-visitation.php' => 'Edit Visitation',
    'governors-gallery.php' => "Governor's Gallery",
    'add-governor-gallery.php' => 'Add Gallery Image',
    'edit-gallery-image.php' => 'Edit Gallery Image',
    'contact-messages.php' => 'Citizens Feedback',
    'users.php' => 'Users',
    'add-user.php' => 'Add User',
    'edit-user.php' => 'Edit User',
];

$page_hierarchy = [
    'edit-profile.php' => 'profile.php',
    'add-project.php' => 'projects.php', 'edit-project.php' => 'projects.php',
    'add-council-meeting.php' => 'council-meetings.php', 'edit-council-meeting.php' => 'council-meetings.php',
    'add-news.php' => 'news.php', 'edit-news.php' => 'news.php',
    'add-press-release.php' => 'press-releases.php', 'edit-press-release.php' => 'press-releases.php',
    'add-visitation.php' => 'governor-visitations.php', 'edit-visitation.php' => 'governor-visitations.php',
    'add-governor-gallery.php' => 'governors-gallery.php', 'edit-gallery-image.php' => 'governors-gallery.php',
    'add-user.php' => 'users.php', 'edit-user.php' => 'users.php',
];

$current_page_file = basename($_SERVER['PHP_SELF']);
$current_page_title = $page_title ?? ($page_titles[$current_page_file] ?? 'Details');

$breadcrumbs = [];
if ($current_page_file !== 'index.php') { $breadcrumbs['Dashboard'] = 'index.php'; }
if (isset($page_hierarchy[$current_page_file])) { $parent_file = $page_hierarchy[$current_page_file]; $breadcrumbs[$page_titles[$parent_file] ?? 'Parent'] = $parent_file; }
$breadcrumbs[$current_page_title] = '#';
?>
<!-- Dashboard Header HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="keywords" content="Kano Archive, Admin Dashboard" />
  <title>Admin Dashboard - Kano Archive</title>
  <link rel="icon" type="image/jpg" href="../assets/images/logo.jpg">
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const mainWrapper = document.getElementById('main-wrapper');
      if (!mainWrapper) return;

      document.querySelectorAll('.sidebartoggler').forEach(toggler => {
        toggler.addEventListener('click', function() {
          if (window.innerWidth >= 1200) { // Bootstrap's xl breakpoint
            mainWrapper.classList.toggle('mini-sidebar');
            if (mainWrapper.classList.contains('mini-sidebar')) {
              mainWrapper.setAttribute('data-sidebartype', 'mini-sidebar');
            } else {
              mainWrapper.setAttribute('data-sidebartype', 'full');
            }
          } else {
            mainWrapper.classList.toggle('show-sidebar');
          }
        });
      });
    });
  </script>
  
</head>
<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="./index.php" class="text-nowrap logo-img">
            <img src="../assets/images/logos/logo.jpg" width="180" alt="" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">Home</span></li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="index.php" aria-expanded="false"><span><i class="ti ti-layout-dashboard"></i></span><span class="hide-menu">Dashboard</span></a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="profile.php" aria-expanded="false"><span><i class="ti ti-user-circle"></i></span><span class="hide-menu">My Profile</span></a>
            </li>
            
            
            <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">Content Management</span></li>
            <li class="sidebar-item"><a class="sidebar-link" href="projects.php" aria-expanded="false"><span><i class="ti ti-building-arch"></i></span><span class="hide-menu">Projects</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="council-meetings.php" aria-expanded="false"><span><i class="ti ti-gavel"></i></span><span class="hide-menu">Council Meetings</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="news.php" aria-expanded="false"><span><i class="ti ti-news"></i></span><span class="hide-menu">News</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="press-releases.php" aria-expanded="false"><span><i class="ti ti-microphone"></i></span><span class="hide-menu">Press Releases</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="governor-visitations.php" aria-expanded="false"><span><i class="ti ti-map-pin"></i></span><span class="hide-menu">Governor's Visitations</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="governors-gallery.php" aria-expanded="false"><span><i class="ti ti-photo"></i></span><span class="hide-menu">Governor's Gallery</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="video-gallery.php" aria-expanded="false"><span><i class="ti ti-video"></i></span><span class="hide-menu">Video's Gallery</span></a></li>

            <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">User Interaction</span></li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="contact-messages.php" aria-expanded="false"><span><i class="ti ti-message-2"></i></span><span class="hide-menu">Citizens Feedback</span></a>
            </li>

            <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">User Management</span></li>
            <li class="sidebar-item"><a class="sidebar-link" href="users.php" aria-expanded="false"><span><i class="ti ti-users"></i></span><span class="hide-menu">Users</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="logout.php" aria-expanded="false"><span><i class="ti ti-power"></i></span><span class="hide-menu">Logout</span></a></li>
          </ul>
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            <li class="nav-item d-none d-xl-block">
              <a class="nav-link sidebartoggler nav-icon-hover" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
          </ul>
          <div class="navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
              <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">                  
                  <?php
                    $profile_image_path = '../assets/images/profile/user-1.jpg'; // Default image
                    if (isset($_SESSION['user_profile_image']) && !empty($_SESSION['user_profile_image'])) {
                        $profile_image_path = '../' . htmlspecialchars(str_replace('admin/', '', $_SESSION['user_profile_image']));
                    }
                  ?>
                  <img src="<?php echo $profile_image_path; ?>" alt="User Profile" width="35" height="35" class="rounded-circle">
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <a href="profile.php" class="d-flex align-items-center gap-2 dropdown-item"><i class="ti ti-user fs-6"></i><p class="mb-0 fs-3">My Profile</p></a>
                    <a href="edit-profile.php" class="d-flex align-items-center gap-2 dropdown-item"><i class="ti ti-settings fs-6"></i><p class="mb-0 fs-3">Account Settings</p></a>
                    <a href="../App/logout.php" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <!--  Header End -->
      <!-- Main Content -->
      <div class="container-fluid">
        <?php if ($current_page_file !== 'index.php'): ?>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <?php foreach ($breadcrumbs as $title => $link): ?>
                    <?php if ($link === '#'): ?>
                        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($title) ?></li>
                    <?php else: ?>
                        <li class="breadcrumb-item"><a href="<?= $link ?>"><?= htmlspecialchars($title) ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </nav>
        <?php endif; ?>
