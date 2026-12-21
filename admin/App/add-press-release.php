<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Add New Press Release</h5>
            </div>
            <div class="card-body">
                <form action="actions/press_release_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea id="content" name="content" class="form-control tinymice" rows="15"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?php
                            // For press releases, ministry is optional.
                            $is_required = false;
                            include __DIR__ . '/partials/ministry-select.php';
                            ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="release_date" class="form-label">Release Date</label>
                            <input type="date" class="form-control" id="release_date" name="release_date" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="featured_image" class="form-label">Featured Image (optional)</label>
                            <input class="form-control" type="file" id="featured_image" name="featured_image" accept="image/*">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="pdf_path" class="form-label">PDF Document (optional)</label>
                            <input class="form-control" type="file" id="pdf_path" name="pdf_path" accept=".pdf">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Press Release</button>
                    <a href="press-releases" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<script src="../assets/vendor/tinymce/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#content',
        plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
    });
</script>