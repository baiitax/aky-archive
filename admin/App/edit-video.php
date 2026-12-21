 <?php
 require_once __DIR__ . '/includes/init.php';
 require_once __DIR__ . '/includes/header.php';

 $video_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
 if (!$video_id) {
     $_SESSION['error_message'] = "Invalid video ID.";
     header('Location: video-gallery.php');
     exit();
 }

 // Fetch video data
 $stmt = $conn->prepare("SELECT id, title, description, video_url, thumbnail_url FROM video_gallery WHERE id = ?");
 $stmt->bind_param("i", $video_id);
 $stmt->execute();
 $result = $stmt->get_result();
 $video = $result->fetch_assoc();
 $stmt->close();

 if (!$video) {
     $_SESSION['error_message'] = "Video not found.";
     header('Location: video-gallery.php');
     exit();
 }
 ?>
 
 <div class="row">
     <div class="col-lg-12">
         <div class="card">
             <div class="card-header">
                 <h5 class="card-title mb-0">Edit Video</h5>
             </div>
             <div class="card-body">
                 <?php include_once __DIR__ . '/../includes/messages.php'; ?>
                 <form action="actions/video_actions.php" method="POST" enctype="multipart/form-data">
                     <input type="hidden" name="action" value="update">
                     <input type="hidden" name="id" value="<?php echo htmlspecialchars($video['id']); ?>">
                     <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
 
                     <div class="mb-3">
                         <label for="title" class="form-label">Title</label>
                         <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($video['title']); ?>" required>
                     </div>
                     <div class="mb-3">
                         <label for="description" class="form-label">Description</label>
                         <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($video['description']); ?></textarea>
                     </div>
                     <div class="mb-3">
                         <label for="video_url" class="form-label">Video URL</label>
                         <input type="url" class="form-control" id="video_url" name="video_url" value="<?php echo htmlspecialchars($video['video_url']); ?>" required>
                     </div>
                     <div class="mb-3">
                         <label for="thumbnail_url" class="form-label">Thumbnail URL (Optional)</label>
                         <input type="url" class="form-control" id="thumbnail_url" name="thumbnail_url" value="<?php echo htmlspecialchars($video['thumbnail_url']); ?>">
                     </div>
 
                     <button type="submit" class="btn btn-primary">Update Video</button>
                     <a href="video-gallery.php" class="btn btn-secondary">Cancel</a>
                 </form>
             </div>
         </div>
     </div>
 </div>
 
 <?php
 $conn->close();
 require_once __DIR__ . '/includes/footer.php';
 ?>
