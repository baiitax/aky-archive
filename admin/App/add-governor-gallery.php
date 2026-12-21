<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Add New Image(s) to Governor's Gallery</h5>
            </div>
            <div class="card-body">
                <?php include_once __DIR__ . '/../includes/messages.php'; ?>
                <form action="actions/governors_gallery_actions.php" method="POST" enctype="multipart/form-data" id="gallery-upload-form">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                    <div class="mb-3">
                        <label for="images" class="form-label">Select Images</label>
                        <input class="form-control" type="file" id="images" name="images[]" multiple accept="image/*" required>
                        <small class="form-text text-muted">You can select multiple images to upload at once.</small>
                    </div>

                    <div id="image-previews" class="row g-3 mb-3">
                        <!-- Image previews will be inserted here by JavaScript -->
                    </div>

                    <button type="submit" class="btn btn-primary">Upload Images</button>
                    <a href="governors-gallery.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('images');
    const previewsContainer = document.getElementById('image-previews');

    imageInput.addEventListener('change', function() {
        previewsContainer.innerHTML = ''; // Clear existing previews
        const files = this.files;

        Array.from(files).forEach(file => {
            if (!file.type.startsWith('image/')){ return; }

            const reader = new FileReader();
            reader.onload = function(e) {
                const previewWrapper = document.createElement('div');
                previewWrapper.className = 'col-lg-3 col-md-4 col-sm-6';
                previewWrapper.innerHTML = `
                    <div class="card">
                        <img src="${e.target.result}" class="card-img-top img-fluid" alt="Preview of ${file.name}" style="height: 180px; object-fit: cover;">
                        <div class="card-body p-2">
                            <p class="card-text small text-truncate" title="${file.name}">${file.name}</p>
                        </div>
                    </div>
                `;
                previewsContainer.appendChild(previewWrapper);
            }
            reader.readAsDataURL(file);
        });
    });
});
</script>
