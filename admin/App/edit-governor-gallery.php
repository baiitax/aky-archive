<?php
require_once __DIR__ . '/includes/header.php';

$item_id = $_GET['id'] ?? null;
if (!$item_id || !filter_var($item_id, FILTER_VALIDATE_INT)) {
    $_SESSION['error_message'] = "Invalid gallery item ID.";
    header('Location: governors-gallery.php');
    exit();
}

$stmt = $conn->prepare("SELECT * FROM governors_gallery WHERE id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

if (!$item) {
    $_SESSION['error_message'] = "Gallery item not found.";
    header('Location: governors-gallery.php');
    exit();
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Gallery Item</h5>
            </div>
            <div class="card-body">
                <form action="actions/governors_gallery_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($item_id); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($item['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="5"><?php echo htmlspecialchars($item['description']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image">
                    </div>

                    <div class="mb-3">
                        <label for="current_image" class="form-label">Current Image</label>
                        <div>
                            <img src="../../<?php echo htmlspecialchars($item['image_path']); ?>" alt="Current Image" class="img-fluid" style="max-width: 500px;">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Gallery Item</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/includes/footer.php';
?>
