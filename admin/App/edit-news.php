<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';

$article_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$article_id) {
    $_SESSION['error_message'] = "Invalid article ID.";
    header('Location: news.php');
    exit();
}

// Fetch article data
$stmt = $conn->prepare("SELECT * FROM news_articles WHERE id = ?");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();
$stmt->close();

if (!$article) {
    $_SESSION['error_message'] = "Article not found.";
    header('Location: news.php');
    exit();
}

// Fetch users to populate the author dropdown
$users_result = $conn->query("SELECT id, full_name FROM users WHERE role IN ('admin', 'editor', 'author') ORDER BY full_name");
$authors = [];
if ($users_result) {
    $authors = $users_result->fetch_all(MYSQLI_ASSOC);
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Article</h5>
            </div>
            <div class="card-body">
                <form action="actions/news_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($article_id); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Excerpt</label>
                        <textarea class="form-control" id="excerpt" name="excerpt" rows="3"><?php echo htmlspecialchars($article['excerpt']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea id="content" name="content" class="form-control" rows="15"><?php echo htmlspecialchars($article['content']); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <input type="text" class="form-control" id="category" name="category" value="<?php echo htmlspecialchars($article['category']); ?>" placeholder="e.g., Agriculture, Technology">
                            </div>
                        </div>
                        <div class="col-md-6">
                             <div class="mb-3">
                                <label for="featured_image" class="form-label">Featured Image</label>
                                <input class="form-control" type="file" id="featured_image" name="featured_image" accept="image/*">
                                <?php if (!empty($article['featured_image'])): ?>
                                    <small class="form-text text-muted">Current image: <a href="../../<?php echo htmlspecialchars($article['featured_image']); ?>" target="_blank"><?php echo basename($article['featured_image']); ?></a>. Leave blank to keep the current image.</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="author_id" class="form-label">Author</label>
                                <select class="form-select" id="author_id" name="author_id" required>
                                    <?php foreach ($authors as $author): ?>
                                        <option value="<?php echo $author['id']; ?>" <?php echo ($author['id'] == $article['author_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($author['full_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="draft" <?php echo ($article['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                    <option value="published" <?php echo ($article['status'] === 'published') ? 'selected' : ''; ?>>Published</option>
                                    <option value="archived" <?php echo ($article['status'] === 'archived') ? 'selected' : ''; ?>>Archived</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="published_at" class="form-label">Publish Date (optional)</label>
                        <input type="datetime-local" class="form-control" id="published_at" name="published_at" value="<?php echo $article['published_at'] ? date('Y-m-d\TH:i', strtotime($article['published_at'])) : ''; ?>">
                        <small class="form-text text-muted">If status is 'Published' and this is empty, the current time will be used.</small>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Article</button>
                    <a href="news.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$users_result->close();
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