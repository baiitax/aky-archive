<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';

// --- Search and Pagination Logic ---
$search_term = $_GET['search'] ?? '';
$items_per_page = 10;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $items_per_page;

// Build WHERE clause for search
$where_clause = '';
$params = [];
$types = '';
if (!empty($search_term)) {
    $like_term = "%{$search_term}%";
    $where_clause = "WHERE title LIKE ? OR category LIKE ?";
    $params = [$like_term, $like_term];
    $types = 'ss';
}

// Get total count for pagination
$count_sql = "SELECT COUNT(id) as total FROM projects {$where_clause}";
$stmt_count = $conn->prepare($count_sql);
if (!empty($params)) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$total_items = $stmt_count->get_result()->fetch_assoc()['total'];
$stmt_count->close();

$total_pages = ceil($total_items / $items_per_page);

// Fetch paginated projects
$sql = "SELECT id, title, image, category, status, status_class, progress, updated_at FROM projects {$where_clause} ORDER BY updated_at DESC LIMIT ? OFFSET ?";
$final_params = $params;
$final_params[] = $items_per_page;
$final_params[] = $offset;
$final_types = $types . 'ii';

$stmt = $conn->prepare($sql);
$stmt->bind_param($final_types, ...$final_params);
$stmt->execute();
$result = $stmt->get_result();
$projects = [];
if ($result) {
    $projects = $result->fetch_all(MYSQLI_ASSOC);
}
$stmt->close();
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="card-title mb-0">Manage Projects</h5>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-md-end">
                            <form method="GET" action="" class="me-2">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Search..." value="<?php echo htmlspecialchars($search_term); ?>">
                                    <button type="submit" class="btn btn-info"><i class="ti ti-search"></i></button>
                                </div>
                            </form>
                            <a href="add-project.php" class="btn btn-primary">Add New Project</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?php include_once __DIR__ . '/../includes/messages.php'; ?>

                <div class="table-responsive">
                    <table id="projects-table" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Last Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($projects)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No projects found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td style="width: 10%;">
                                        <img class="w-25" src="../../<?php echo htmlspecialchars($project['image'] ?? 'assets/img/archive/projects.jpeg'); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                                    </td>
                                    <td><?php echo htmlspecialchars($project['title']); ?></td>
                                    <td><?php echo htmlspecialchars($project['category']); ?></td>
                                    <td><span class="badge <?php echo htmlspecialchars($project['status_class'] ?? 'bg-secondary'); ?>"><?php echo htmlspecialchars($project['status']); ?></span></td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar" role="progressbar" style="width: <?php echo $project['progress']; ?>%;" aria-valuenow="<?php echo $project['progress']; ?>" aria-valuemin="0" aria-valuemax="100"><?php echo $project['progress']; ?>%</div>
                                        </div>
                                    </td>
                                    <td><?php echo date('M j, Y, g:i a', strtotime($project['updated_at'])); ?></td>
                                    <td>
                                        <a href="edit-project.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                        <form action="actions/project_actions.php" method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $project['id']; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this project?');">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php if ($i == $current_page) echo 'active'; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search_term); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/includes/footer.php';
?>