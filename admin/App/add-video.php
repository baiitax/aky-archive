<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../includes/db.php';
?>
 
 <div class="row">
     <div class="col-lg-12">
         <div class="card">
             <div class="card-header">
                 <h5 class="card-title mb-0">Add New Video</h5>
             </div>
             <div class="card-body">
                 <?php include_once __DIR__ . '/../includes/messages.php'; ?>
                 <form action="actions/video_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                    <div class="alert alert-info">
                        <strong>Instructions:</strong><br>
                        1. Select one or more video files to upload.<br>
                        2. For each video, you can provide a title and description.<br>
                        3. You can also upload a custom thumbnail for each video. If no thumbnail is provided, a default will be used.
                    </div>

                    <div class="mb-3">
                        <label for="videos" class="form-label">Select Video Files</label>
                        <input class="form-control" type="file" id="videos" name="videos[]" multiple required accept="video/mp4,video/webm,video/ogg" onchange="handleFileSelection(this.files)">
                    </div>

                    <div id="video-previews" class="row g-3 mb-3">
                        <!-- Video previews will be inserted here by JavaScript -->
                    </div>

                     <button type="submit" class="btn btn-primary">Add Video</button>
                     <a href="video-gallery.php" class="btn btn-secondary">Cancel</a>
                 </form>
             </div>
         </div>
     </div>
 </div>

<script>
function handleFileSelection(files) {
    const previewsContainer = document.getElementById('video-previews');
    previewsContainer.innerHTML = ''; // Clear existing previews

    Array.from(files).forEach((file, index) => {
        if (!file.type.startsWith('video/')) { return; }

        const videoURL = URL.createObjectURL(file);

        const previewWrapper = document.createElement('div');
        previewWrapper.className = 'col-lg-6';
        previewWrapper.innerHTML = `
            <div class="card">
                <div class="card-header small">Preview for: <strong>${escapeHTML(file.name)}</strong></div>
                <div class="card-body">
                    <div class="mb-3 text-center">
                        <video id="video_preview_${index}" src="${videoURL}" controls="autoplay" style="max-width: 100%; height: 150px; background-color: #000;"></video>
                    </div>
                   
                    <div class="mb-2">
                        <label for="title_${index}" class="form-label small">Title</label>
                        <input type="text" id="title_${index}" class="form-control" name="titles[]" value="${escapeHTML(file.name.split('.').slice(0, -1).join('.'))}" required>
                    </div>
                    <div class="mb-2">
                        <label for="description_${index}" class="form-label small">Description (Optional)</label>
                        <textarea id="description_${index}" class="form-control" name="descriptions[]" rows="2"></textarea>
                    </div>
                    <div class="mb-2">
                        <label for="thumbnail_${index}" class="form-label small">Custom Thumbnail (Optional)</label>
                        <input type="file" id="thumbnail_${index}" class="form-control" name="thumbnails[]" accept="image/jpeg,image/png,image/gif" onchange="handleThumbnailPreview(this, ${index})">
                    </div>
                </div>
            </div>`;
        previewsContainer.appendChild(previewWrapper);

        // Revoke the object URL when the video element is removed to prevent memory leaks
        const videoElement = document.getElementById(`video_preview_${index}`);
        const observer = new MutationObserver((mutationsList, observer) => {
            for(const mutation of mutationsList) {
                if (mutation.type === 'childList') {
                    if (!document.body.contains(videoElement)) {
                        URL.revokeObjectURL(videoURL);
                        observer.disconnect();
                    }
                }
            }
        });
        observer.observe(document.body, { childList: true, subtree: true });
    });
}

function escapeHTML(str) {
    return str.replace(/[&<>"']/g, function(match) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[match];
    });
}

function handleThumbnailPreview(input, index) {
    const container = document.getElementById(`thumb_preview_container_${index}`);
    const img = document.getElementById(`thumb_preview_${index}`);
    const video = document.getElementById(`video_preview_${index}`);

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            container.style.display = 'block';
            video.poster = e.target.result; // Set video poster to the thumbnail
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
 
<?php
 require_once __DIR__ . '/includes/footer.php';
?>
