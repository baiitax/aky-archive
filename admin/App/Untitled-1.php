<!-- 
    This is the HTML file that posts data to your actions/videos.php script.
    Ensure you use the enctype="multipart/form-data" and the array notation (e.g., videos[]).
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Videos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
    </style>
</head>
<body class="p-6">

<div class="max-w-4xl mx-auto bg-white shadow-xl rounded-lg p-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800 border-b pb-2">Upload New Video(s)</h1>

    <!-- Display Session Message if available (crucial for debugging) -->
    <div id="session-message-container" class="mb-6">
        <!-- PHP placeholder for displaying message -->
        <?php if (isset($_SESSION['message'])): ?>
            <p class="p-3 rounded-lg text-sm font-medium bg-red-100 text-red-700 border border-red-300">
                <?= htmlspecialchars($_SESSION['message']) ?>
            </p>
            <?php unset($_SESSION['message']); // Clear the message after displaying ?>
        <?php endif; ?>
    </div>
    
    <!-- The form structure -->
    <form action="actions/videos.php" method="POST" enctype="multipart/form-data" id="video-upload-form">
        <input type="hidden" name="action" value="create">
        
        <!-- CSRF Token (Assuming you generate this in the actual page load) -->
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">

        <div id="video-fields-container" class="space-y-6">
            <!-- Initial set of fields -->
            <div class="video-item p-4 border border-gray-200 rounded-md">
                <h3 class="font-semibold text-lg mb-4 text-gray-700">Video 1 Details</h3>

                <!-- Video File Input (MUST be videos[]) -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="video-1">Video File (MP4, WEBM, OGG)</label>
                    <input type="file" name="videos[]" id="video-1" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Title Input (MUST be titles[]) -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="title-1">Title</label>
                    <input type="text" name="titles[]" id="title-1" placeholder="Title for Video 1" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Thumbnail Input (MUST be thumbnails[]) -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="thumbnail-1">Thumbnail (JPG, PNG, GIF)</label>
                    <input type="file" name="thumbnails[]" id="thumbnail-1" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Description Input (MUST be descriptions[]) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="description-1">Description</label>
                    <textarea name="descriptions[]" id="description-1" rows="3" placeholder="Description for Video 1"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
            </div>
        </div>

        <button type="button" id="add-video-btn" class="mt-4 px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition duration-150">
            Add Another Video
        </button>

        <button type="submit" class="mt-6 w-full py-3 bg-blue-600 text-white font-semibold rounded-md shadow-lg hover:bg-blue-700 transition duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Upload All Videos
        </button>
    </form>
</div>

<script>
    let videoCount = 1;
    document.getElementById('add-video-btn').addEventListener('click', () => {
        videoCount++;
        const container = document.getElementById('video-fields-container');
        const newItem = document.createElement('div');
        newItem.className = 'video-item p-4 border border-gray-200 rounded-md';
        newItem.innerHTML = `
            <h3 class="font-semibold text-lg mb-4 text-gray-700">Video ${videoCount} Details</h3>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1" for="video-${videoCount}">Video File (MP4, WEBM, OGG)</label>
                <input type="file" name="videos[]" id="video-${videoCount}" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1" for="title-${videoCount}">Title</label>
                <input type="text" name="titles[]" id="title-${videoCount}" placeholder="Title for Video ${videoCount}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1" for="thumbnail-${videoCount}">Thumbnail (JPG, PNG, GIF)</label>
                <input type="file" name="thumbnails[]" id="thumbnail-${videoCount}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="description-${videoCount}">Description</label>
                <textarea name="descriptions[]" id="description-${videoCount}" rows="3" placeholder="Description for Video ${videoCount}"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>
            <button type="button" class="remove-video-btn mt-3 text-red-600 text-sm hover:text-red-800">Remove</button>
        `;
        container.appendChild(newItem);
    });

    document.getElementById('video-fields-container').addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-video-btn')) {
            e.target.closest('.video-item').remove();
            // Note: videoCount is not decremented to keep unique IDs simple
        }
    });
</script>

</body>
</html>
