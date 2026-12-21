<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Add New Council Meeting</h5>
            </div>
            <div class="card-body">
                <form action="actions/council_meeting_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="10"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date" class="form-label">Meeting Date</label>
                            <input type="date" class="form-control" id="date" name="date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="video" class="form-label">Video URL (optional)</label>
                            <input type="text" class="form-control" id="video" name="video" placeholder="e.g., https://youtube.com/watch?v=...">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="featured_image" class="form-label">Featured Image</label>
                            <input class="form-control" type="file" id="featured_image" name="featured_image" accept="image/*">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="pdf_path" class="form-label">PDF Document</label>
                            <input class="form-control" type="file" id="pdf_path" name="pdf_path" accept=".pdf">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="gallery" class="form-label">Image Gallery (optional)</label>
                        <input class="form-control" type="file" id="gallery" name="gallery[]" multiple accept="image/*">
                        <small class="form-text text-muted">You can select multiple images.</small>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Meeting</button>
                    <a href="council-meetings.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<script src="../assets/vendor/tinymce/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#description',
        plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
    });
</script>