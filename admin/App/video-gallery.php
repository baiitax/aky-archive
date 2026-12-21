<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../includes/db.php';

 // Fetch all videos from the database
 $sql = "SELECT id, title, video_url, thumbnail_url, created_at FROM video_gallery ORDER BY created_at DESC";
 $result = $conn->query($sql);
 $videos = [];
 if ($result) {
     $videos = $result->fetch_all(MYSQLI_ASSOC);
 }
 $conn->close();
 ?>
 
 <div class="row">
     <div class="col-lg-12">
         <div class="card">
             <div class="card-header">
                 <div class="d-flex justify-content-between align-items-center">
                     <h5 class="card-title mb-0">Manage Video Gallery</h5>
                     <a href="add-video.php" class="btn btn-primary">Add New Video</a>
                 </div>
             </div>
             <div class="card-body">
                 <?php include_once __DIR__ . '/../includes/messages.php'; ?>
 
                 <div class="table-responsive">
                     <table id="video-table" class="table table-striped table-bordered">
                         <thead>
                             <tr>
                                 <th>Title</th>
                                 <th>Video URL</th>
                                 <th>Thumbnail</th>
                                 <th>Uploaded At</th>
                                 <th>Actions</th>
                             </tr>
                         </thead>
                         <tbody>
                             <?php foreach ($videos as $video): ?>
                                 <tr>
                                     <td><?php echo htmlspecialchars($video['title']); ?></td>
                                     <td><a href="<?php echo htmlspecialchars($video['video_url']); ?>" target="_blank">View Video</a></td>
                                     <td>
                                         <?php if (!empty($video['thumbnail_url'])): ?>
                                             <img class="img-fluid thumbnail-img w-25" src="../../<?php echo htmlspecialchars($video['thumbnail_url']); ?>" alt="Thumbnail">
                                         <?php else: ?>
                                             No Thumbnail
                                         <?php endif; ?>
                                     </td>
                                     <td><?php echo date('M j, Y, g:i a', strtotime($video['created_at'])); ?></td>
                                     <td>
                                         <a href="edit-video.php?id=<?php echo $video['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                         <form action="actions/video_actions.php" method="POST" class="d-inline">
                                             <input type="hidden" name="action" value="delete">
                                             <input type="hidden" name="id" value="<?php echo $video['id']; ?>">
                                             <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                             <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this video?');">Delete</button>
                                         </form>
                                     </td>
                                 </tr>
                             <?php endforeach; ?>
                         </tbody>
                     </table>
                 </div>
             </div>
         </div>
     </div>
 </div>
 
 <?php require_once __DIR__ . '/includes/footer.php'; ?>
 
 <script src="../assets/vendor/simple-datatables/simple-datatables.js"></script>
 <script>
    document.addEventListener("DOMContentLoaded", function() {
         new simpleDatatables.DataTable("#video-table");
     });
 </script>
