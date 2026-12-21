<?php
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
                <form action="actions/governors_gallery_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                    <div class="mb-3">
                        <label for="images" class="form-label">Select Images</label>
                        <input type="file" class="form-control" id="images" name="images[]" multiple required accept="image/*">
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

        if (files.length === 0) {
            return;
        }

        Array.from(files).forEach((file, index) => {
            if (!file.type.startsWith('image/')){ return; }

            const reader = new FileReader();

            reader.onload = function(e) {
                const previewWrapper = document.createElement('div');
                previewWrapper.className = 'col-lg-6';
                
                const card = document.createElement('div');
                card.className = 'card';

                const row = document.createElement('div');
                row.className = 'row g-0';

                const imgCol = document.createElement('div');
                imgCol.className = 'col-md-4';
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-fluid rounded-start w-100 h-100';
                img.style.objectFit = 'cover';
                imgCol.appendChild(img);

                const bodyCol = document.createElement('div');
                bodyCol.className = 'col-md-8';

                const cardBody = document.createElement('div');
                cardBody.className = 'card-body';

                cardBody.innerHTML = `
                    <div class="mb-2">
                        <label class="form-label small">Title</label>
                        <input type="text" class="form-control" name="titles[]" value="${file.name.split('.').slice(0, -1).join('.')}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Description (Optional)</label>
                        <textarea class="form-control" name="descriptions[]" rows="2"></textarea>
                    </div>
                `;

                bodyCol.appendChild(cardBody);
                row.append(imgCol, bodyCol);
                card.appendChild(row);
                previewWrapper.appendChild(card);
                previewsContainer.appendChild(previewWrapper);
            }

            reader.readAsDataURL(file);
        });
    });
});
</script>