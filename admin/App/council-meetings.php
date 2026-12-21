<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../includes/db.php';

// Fetch all council meetings
$search_term = $_GET['search'] ?? '';
$where_clause = '';
if (!empty($search_term)) {
    $search_term = $conn->real_escape_string($search_term);
    $where_clause = "WHERE title LIKE '%$search_term%' OR description LIKE '%$search_term%'";
}
$query = "
    SELECT id, title, date, views
    FROM council_meetings
    {$where_clause} ORDER BY date DESC
";
$result = $conn->query($query);
$meetings = [];
if ($result) {
    $meetings = $result->fetch_all(MYSQLI_ASSOC);
}
$conn->close();
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Manage Council Meetings</h5>
                     <form method="GET" action="" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Search..." value="<?php echo htmlspecialchars($search_term); ?>">
                        <button type="submit" class="btn btn-info">Search</button>
                    </form>
                    <a href="add-council-meeting.php" class="btn btn-primary">Add New Meeting</a>
                </div>
            </div>
            <div class="card-body">
                <?php include_once __DIR__ . '/../includes/messages.php'; ?>

                <div class="table-responsive">
                    <table id="meetings-table" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Views</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($meetings as $meeting): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($meeting['title']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($meeting['date'])); ?></td>
                                    <td><?php echo htmlspecialchars($meeting['views']); ?></td>
                                    <td>
                                        <a href="view-council-meeting.php?id=<?php echo $meeting['id']; ?>" class="btn btn-sm btn-success">View</a>
                                        <a href="edit-council-meeting.php?id=<?php echo $meeting['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                        <a href="actions/council_meeting_actions.php?action=delete&id=<?php echo $meeting['id']; ?>&csrf_token=<?php echo $_SESSION['csrf_token']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this meeting?');">Delete</a>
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
      new simpleDatatables.DataTable("#meetings-table");
  });
</script>