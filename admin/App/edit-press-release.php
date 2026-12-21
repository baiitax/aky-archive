<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';

$release_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$release_id) {
    $_SESSION['error_message'] = "Invalid press release ID.";
    header('Location: press-releases.php');
    exit();
}

// Fetch release data
$stmt = $conn->prepare("SELECT * FROM press_releases WHERE id = ?");
$stmt->bind_param("i", $release_id);
$stmt->execute();
$result = $stmt->get_result();
$release = $result->fetch_assoc();
$stmt->close();

if (!$release) {
    $_SESSION['error_message'] = "Press release not found.";
    header('Location: press-releases.php');
    exit();
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Press Release</h5>
            </div>
            <div class="card-body">
                <form action="actions/press_release_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($release_id); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($release['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea id="content" name="content" class="form-control" rows="15"><?php echo htmlspecialchars($release['content']); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="release_date" class="form-label">Release Date</label>
                            <input type="date" class="form-control" id="release_date" name="release_date" value="<?php echo htmlspecialchars($release['release_date']); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="featured_image" class="form-label">Featured Image</label>
                            <input class="form-control" type="file" id="featured_image" name="featured_image" accept="image/*">
                            <?php if (!empty($release['featured_image'])): ?>
                                <small class="form-text text-muted">Current: <a href="../../<?php echo htmlspecialchars($release['featured_image']); ?>" target="_blank"><?php echo basename($release['featured_image']); ?></a>. Leave blank to keep.</small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="pdf_path" class="form-label">PDF Document</label>
                            <input class="form-control" type="file" id="pdf_path" name="pdf_path" accept=".pdf">
                             <?php if (!empty($release['pdf_path'])): ?>
                                <small class="form-text text-muted">Current: <a href="../../<?php echo htmlspecialchars($release['pdf_path']); ?>" target="_blank"><?php echo basename($release['pdf_path']); ?></a>. Leave blank to keep.</small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Press Release</button>
                    <a href="press-releases.php" class="btn btn-secondary">Cancel</a>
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
        selector: '#content',
        plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
    });
</script>