 <?php
 include 'include/header.php';

 // Database connection
 require_once 'init/init.php';
 

 // Fetch videos from the database
 $sql = "SELECT * FROM video_gallery ORDER BY created_at DESC";
 $result = $conn->query($sql);
 $videos = [];
 if ($result) {
     $videos = $result->fetch_all(MYSQLI_ASSOC);
 }
 ?>
 
 <main class="main">
     <!-- Page Title -->
     <div class="page-title bg-success text-white">
       <div class="container d-lg-flex justify-content-between align-items-center">
         <h1 class="mb-2 mb-lg-0">Video Gallery</h1>
         <nav class="breadcrumbs">
           <ol>
             <li><a href="index.php">Home</a></li>
             <li class="current">Video Gallery</li>
           </ol>
         </nav>
       </div>
     </div><!-- End Page Title -->
 
     <section id="video-gallery" class="video-gallery section">
         <div class="container" data-aos="fade-up">
             <div class="row gy-4">
                 <?php if (empty($videos)): ?>
                     <div class="col-12 text-center">
                         <p>No videos available.</p>
                     </div>
                 <?php else: ?>
                     <?php foreach ($videos as $video): ?>
                         <div class="col-xl-4 col-lg-6 col-md-6">
                             <div class="video-item">
                                <div class="video-container">
                                    <?php 
                                        $video_path = $video['video_path'] ?? ($video['video_url'] ?? '');
                                        if (strpos($video_path, 'youtube.com') !== false || strpos($video_path, 'youtu.be') !== false) {
                                            // It's a YouTube URL
                                            $embed_url = 'https://www.youtube.com/embed/' . basename(parse_url($video_path, PHP_URL_PATH));
                                            echo '<iframe src="' . htmlspecialchars($embed_url) . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
                                        } else {
                                            // It's a local file

                                            echo '<video controls width="100%" poster="' . $baseUrl . htmlspecialchars($video['thumbnail_url'] ?? 'assets/img/default-video-thumb.jpg') . '"><source src="' . $baseUrl . htmlspecialchars($video_path) . '" type="video/mp4">Your browser does not support the video tag.</video>';
                                        }
                                    ?>
                                </div>
                                 <div class="video-info">
                                     <h4><?php echo htmlspecialchars($video['title']); ?></h4>
                                     <p><?php echo htmlspecialchars($video['description']); ?></p>
                                 </div>
                             </div>
                         </div>
                     <?php endforeach; ?>
                 <?php endif; ?>
             </div>
         </div>
     </section>
 </main>
 
 <style>
 .video-item {
     margin-bottom: 20px;
     border-radius: 10px;
     overflow: hidden;
     box-shadow: 0 4px 15px rgba(0,0,0,0.1);
 }
 
 .video-container {
     position: relative;
     padding-bottom: 56.25%; /* 16:9 aspect ratio */
     height: 0;
     overflow: hidden;
 }
 
 .video-container iframe {
     position: absolute;
     top: 0;
     left: 0;
     width: 100%;
     height: 100%;
     border: 0;
 }
 
 .video-info {
     padding: 15px;
     background-color: #f8f9fa;
 }
 
 .video-info h4 {
     font-size: 1.2rem;
     margin-bottom: 8px;
 }
 
 .video-info p {
     font-size: 0.9rem;
     color: #6c757d;
 }
 </style>
 
 <?php include 'include/footer.php'; ?>
