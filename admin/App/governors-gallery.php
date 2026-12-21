<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../includes/db.php';
// Fetch all gallery images
$result = $conn->query("SELECT id, title, description, image_path, created_at FROM governors_gallery ORDER BY created_at DESC");
$images = [];
if ($result) {
    $images = $result->fetch_all(MYSQLI_ASSOC);
}
$conn->close();
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Manage Governor's Gallery</h5>
                    <a href="add-governor-gallery.php" class="btn btn-primary">Add New Image(s)</a>
                </div>
            </div>
            <div class="card-body">
                <?php include_once __DIR__ . '/../includes/messages.php'; ?>
                
                
                <div class="table-responsive">
                    <table id="gallery-table" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Uploaded At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($images as $image): ?>
                                <tr>
                                    <td><img class="w-100" src="../../<?php echo htmlspecialchars($image['image_path']); ?>" alt="<?php echo htmlspecialchars($image['title']); ?>" style="width: 100px; height: 60px; object-fit: cover;"></td>
                                    <td class="w-25"><?php echo htmlspecialchars($image['title']); ?></td>
                                    <td class="w-25" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($image['description'] ?? 'N/A'); ?></td>
                                    <td class="w-25"><?php echo date('M j, Y, g:i a', strtotime($image['created_at'])); ?></td>
                                    <td class="w-25">
                                        <a href="edit-governor-gallery.php?id=<?php echo $image['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                        <form action="actions/governors_gallery_actions.php" method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $image['id']; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this image?');">Delete</button>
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
        new simpleDatatables.DataTable("#gallery-table");
    });
</script>
