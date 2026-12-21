<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../includes/db.php';

// Fetch all news articles with author's name
$query = "
    SELECT na.id, na.title, na.category, na.status, na.published_at, u.full_name AS author_name
    FROM news_articles na
    LEFT JOIN users u ON na.author_id = u.id
    ORDER BY na.published_at DESC
";
$result = $conn->query($query);
$articles = [];
if ($result) {
    $articles = $result->fetch_all(MYSQLI_ASSOC);
}
$conn->close();
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Manage News Articles</h5>
                    <a href="add-news.php" class="btn btn-primary">Add New Article</a>
                </div>
            </div>
            <div class="card-body">
                <?php include_once __DIR__ . '/../includes/messages.php'; ?>

                <div class="table-responsive">
                    <table id="news-table" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Published Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articles as $article): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($article['title']); ?></td>
                                    <td><?php echo htmlspecialchars($article['author_name']); ?></td>
                                    <td><?php echo htmlspecialchars($article['category']); ?></td>
                                    <td><span class="badge bg-<?php echo $article['status'] === 'published' ? 'success' : ($article['status'] === 'draft' ? 'warning' : 'secondary'); ?>"><?php echo htmlspecialchars(ucfirst($article['status'])); ?></span></td>
                                    <td><?php echo $article['published_at'] ? date('M j, Y, g:i a', strtotime($article['published_at'])) : 'Not Published'; ?></td>
                                    <td>
                                        <a href="edit-news.php?id=<?php echo $article['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                        <a href="actions/news_actions.php?action=delete&id=<?php echo $article['id']; ?>&csrf_token=<?php echo $_SESSION['csrf_token']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this article?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<script src="../assets/vendor/simple-datatables/simple-datatables.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        new simpleDatatables.DataTable("#news-table");
    });
</script>