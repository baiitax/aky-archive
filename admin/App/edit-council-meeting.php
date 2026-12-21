<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';

$meeting_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$meeting_id) {
    $_SESSION['error_message'] = "Invalid meeting ID.";
    header('Location: council-meetings.php');
    exit();
}

// Fetch meeting data
$stmt = $conn->prepare("SELECT * FROM council_meetings WHERE id = ?");
$stmt->bind_param("i", $meeting_id);
$stmt->execute();
$result = $stmt->get_result();
$meeting = $result->fetch_assoc();
$stmt->close();

if (!$meeting) {
    $_SESSION['error_message'] = "Meeting not found.";
    header('Location: council-meetings.php');
    exit();
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Council Meeting</h5>
            </div>
            <div class="card-body">
                <form action="actions/council_meeting_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($meeting_id); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($meeting['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="10"><?php echo htmlspecialchars($meeting['description']); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date" class="form-label">Meeting Date</label>
                            <input type="date" class="form-control" id="date" name="date" value="<?php echo htmlspecialchars($meeting['date']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="video" class="form-label">Video URL (optional)</label>
                            <input type="text" class="form-control" id="video" name="video" value="<?php echo htmlspecialchars($meeting['video']); ?>" placeholder="e.g., https://youtube.com/watch?v=...">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="featured_image" class="form-label">Featured Image</label>
                            <input class="form-control" type="file" id="featured_image" name="featured_image" accept="image/*">
                            <?php if (!empty($meeting['featured_image'])): ?>
                                <small class="form-text text-muted">Current: <a href="../<?php echo htmlspecialchars($meeting['featured_image']); ?>" target="_blank"><?php echo basename($meeting['featured_image']); ?></a>. Leave blank to keep.</small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="pdf_path" class="form-label">PDF Document</label>
                            <input class="form-control" type="file" id="pdf_path" name="pdf_path" accept=".pdf">
                             <?php if (!empty($meeting['pdf_path'])): ?>
                                <small class="form-text text-muted">Current: <a href="../<?php echo htmlspecialchars($meeting['pdf_path']); ?>" target="_blank"><?php echo basename($meeting['pdf_path']); ?></a>. Leave blank to keep.</small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="gallery" class="form-label">Image Gallery (optional)</label>
                        <input class="form-control" type="file" id="gallery" name="gallery[]" multiple accept="image/*">
                        <small class="form-text text-muted">Upload new images to add to the gallery. Existing images will be kept.</small>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Meeting</button>
                    <a href="council-meetings.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/includes/footer.php';
?>

<script src="../assets/vendor/tinymce/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#description',
        plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
    });
</script>