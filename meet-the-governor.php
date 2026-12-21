<?php
include 'include/header.php';
require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'meet-the-governor');

// Static Governor Information for H.E. Abba Kabir Yusuf
$profile = [
    'name' => 'H.E. Abba Kabir Yusuf',
    'title' => 'Executive Governor of Kano State',
    'profile_image' => 'assets/img/AbbaKYusuf.jpg', // Please add the governor's image to this path
    'biography' => "<p>His Excellency, Engr. Abba Kabir Yusuf, born on January 5, 1963, is the Executive Governor of Kano State. A seasoned civil engineer and politician, he has dedicated his career to public service and the development of Kano State.</p>
                    <p>Governor Yusuf's journey in public service includes his tenure as the Commissioner of Works, Housing, and Transport from 2011 to 2015, where he oversaw numerous infrastructure projects that have had a lasting impact on the state. His deep understanding of urban and rural development challenges has shaped his people-centric approach to governance.</p>
                    <p>A graduate of Civil Engineering from Kaduna Polytechnic, he furthered his education with a postgraduate diploma and a master's degree in Business Administration from Bayero University, Kano. His technical expertise, combined with his administrative acumen, provides a solid foundation for his leadership.</p>
                    <p>As the gubernatorial candidate for the New Nigeria Peoples Party (NNPP) in 2023, his campaign resonated with the people of Kano, leading to his election as the state's leader. His administration is founded on the principles of transparency, accountability, and inclusive development.</p>",
    'priorities' => "<ul>
                        <li><i class='bi bi-check-circle-fill'></i> Revitalizing the education sector to provide quality learning for all.</li>
                        <li><i class='bi bi-check-circle-fill'></i> Improving healthcare services and infrastructure across the state.</li>
                        <li><i class='bi bi-check-circle-fill'></i> Fostering economic growth through support for commerce, industry, and agriculture.</li>
                        <li><i class='bi bi-check-circle-fill'></i> Enhancing security to ensure the safety and well-being of all citizens.</li>
                        <li><i class='bi bi-check-circle-fill'></i> Investing in critical infrastructure, including roads, water supply, and urban renewal.</li>
                        <li><i class='bi bi-check-circle-fill'></i> Empowering youth and women through skills acquisition and employment opportunities.</li>
                    </ul>"
];
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade" style="background-image: url(assets/img/page-title-bg.webp);">
        <div class="container position-relative">
            <h1>Meet The Governor</h1>
            <p>An insight into the life, work, and vision of Kano State's leader.</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="index.php">Home</a></li>
                    <li class="current">Meet The Governor</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->

    <!-- Governor Profile Section -->
    <section id="governor-profile" class="governor-profile section">
        <div class="container">
            <div class="row gy-4 align-items-center">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="profile-image-wrapper text-center">
                        <img src="<?php echo htmlspecialchars($profile['profile_image'] ?: 'assets/img/default-avatar.png'); ?>" class="img-fluid rounded-3 shadow-lg" alt="Profile image of <?php echo htmlspecialchars($profile['name']); ?>">
                        <h3 class="mt-3"><?php echo htmlspecialchars($profile['name']); ?></h3>
                        <p class="text-muted"><?php echo htmlspecialchars($profile['title']); ?></p>
                    </div>

                      <div class="top-bar d-flex align-items-center sticky-top">
                        <div class="container-fluid container-xl d-flex justify-content-center justify-content-lg-end align-items-center">
                        <span class="hashtag me-3">Governor's Official Handles</span>
                        <div class="social-links d-flex align-items-center">
                            <a href="https://x.com/kyusufabba" target="_blank" class="twitter"><i class="bi bi-twitter"></i></a>
                            <a href="https://www.facebook.com/share/1JGSfR3Z4E/" target="_blank" class="facebook"><i class="bi bi-facebook"></i></a>
                            <a href="https://www.instagram.com/abba_kabir_yusuf/" target="_blank" class="instagram"><i class="bi bi-instagram"></i></a>
                        </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="100">
                    <div class="profile-content">
                        <h2>Biography</h2>
                        <div class="biography-text">
                            <?php echo $profile['biography']; ?>
                        </div>

                        <h3 class="mt-4">Key Priorities</h3>
                        <div class="priorities-list">
                            <?php echo $profile['priorities']; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Governor Profile Section -->


</main>

<?php
include 'include/footer.php';
?>