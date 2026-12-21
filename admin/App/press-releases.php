<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../includes/db.php';

// Fetch all press releases
$search_term = $_GET['search'] ?? '';
$query = "
    SELECT id, title, release_date, views
    FROM press_releases
";

if (!empty($search_term)) {
    $query .= " WHERE title LIKE ? OR content LIKE ?";
}
$query .= " ORDER BY release_date DESC";

$stmt = $conn->prepare($query);
if (!empty($search_term)) {
    $like_term = "%{$search_term}%";
    $stmt->bind_param("ss", $like_term, $like_term);
}
$stmt->execute();
$result = $stmt->get_result();
$releases = [];
if ($result) {
    $releases = $result->fetch_all(MYSQLI_ASSOC);
}
$conn->close();
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Manage Press Releases</h5>
                    <form method="GET" action="" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Search..." value="<?php echo htmlspecialchars($search_term); ?>">
                        <button type="submit" class="btn btn-info">Search</button>
                    </form>
                    <a href="add-press-release.php" class="btn btn-primary">Add New Press Release</a>
                </div>
            </div>
            <div class="card-body">
                <?php include_once __DIR__ . '/../includes/messages.php'; ?>

                <div class="table-responsive">
                    <table id="releases-table" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Release Date</th>
                                <th>Views</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($releases as $release): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($release['title']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($release['release_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($release['views']); ?></td>
                                    <td>
                                        <a href="view-press-release.php?id=<?php echo $release['id']; ?>" class="btn btn-sm btn-success">View</a>
                                        <a href="edit-press-release.php?id=<?php echo $release['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                        <a href="actions/press_release_actions.php?action=delete&id=<?php echo $release['id']; ?>&csrf_token=<?php echo $_SESSION['csrf_token']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this press release?');">Delete</a>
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
        new simpleDatatables.DataTable("#releases-table");
    });
</script>