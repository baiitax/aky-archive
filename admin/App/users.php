<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';

// Fetch all users
$result = $conn->query("SELECT id, full_name, username, email, role, status, created_at FROM users ORDER BY created_at DESC");
$users = [];
if ($result) {
    $users = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Manage Users</h5>
                    <a href="add-user.php" class="btn btn-primary">Add New User</a>
                </div>
            </div>
            <div class="card-body">
                <?php include_once __DIR__ . '/../includes/messages.php'; ?>

                <div class="table-responsive">
                    <table id="users-table" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars(ucfirst($user['role'])); ?></span></td>
                                    <td><span class="badge bg-<?php echo $user['status'] === 'Active' ? 'success' : 'warning'; ?>"><?php echo htmlspecialchars($user['status']); ?></span></td>
                                    <td><?php echo date('M j, Y, g:i a', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <a href="edit-user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                        <?php if ($user['id'] != $_SESSION['user_id']): // Prevent deleting self ?>
                                            <a href="actions/user_actions.php?action=delete&id=<?php echo $user['id']; ?>&csrf_token=<?php echo $_SESSION['csrf_token']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">Delete</a>
                                        <?php endif; ?>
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

<?php
$result->close();
$conn->close();
require_once __DIR__ . '/includes/footer.php';
?>

<script src="../assets/vendor/simple-datatables/simple-datatables.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        new simpleDatatables.DataTable("#users-table");
    });
</script>