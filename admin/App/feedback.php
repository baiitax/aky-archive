<?php
require_once __DIR__ . '/includes/header.php';

// Handle status updates
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    $allowed_actions = ['read', 'unread', 'archive'];

    if (in_array($action, $allowed_actions)) {
        $newStatus = $action === 'archive' ? 'archived' : $action;
        try {
            $stmt = $pdo->prepare("UPDATE contact_messages SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $id]);
            // Redirect to avoid re-processing on refresh
            header('Location: feedback.php');
            exit();
        } catch (PDOException $e) {
            // Handle error
            echo "Error updating status: " . $e->getMessage();
        }
    }
}

// Fetch feedback messages
try {
    $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Handle error
    $messages = [];
    echo "Error fetching messages: " . $e->getMessage();
}
?>

<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Citizens Feedback</h5>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($messages)): ?>
                            <tr>
                                <td colspan="7" class="text-center">No feedback messages found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($messages as $index => $message): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($message['name']); ?></td>
                                    <td><?php echo htmlspecialchars($message['email']); ?></td>
                                    <td><?php echo htmlspecialchars($message['subject']); ?></td>
                                    <td><?php echo date('M j, Y, g:i a', strtotime($message['created_at'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            switch ($message['status']) {
                                                case 'unread': echo 'primary'; break;
                                                case 'read': echo 'success'; break;
                                                case 'archived': echo 'secondary'; break;
                                            }
                                        ?>"><?php echo ucfirst($message['status']); ?></span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#messageModal<?php echo $message['id']; ?>">
                                            View
                                        </button>
                                        <?php if ($message['status'] !== 'read'): ?>
                                            <a href="feedback.php?action=read&id=<?php echo $message['id']; ?>" class="btn btn-sm btn-success">Mark as Read</a>
                                        <?php endif; ?>
                                        <?php if ($message['status'] !== 'unread'): ?>
                                            <a href="feedback.php?action=unread&id=<?php echo $message['id']; ?>" class="btn btn-sm btn-warning">Mark as Unread</a>
                                        <?php endif; ?>
                                        <?php if ($message['status'] !== 'archived'): ?>
                                            <a href="feedback.php?action=archive&id=<?php echo $message['id']; ?>" class="btn btn-sm btn-secondary">Archive</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- Modal for each message -->
                                <div class="modal fade" id="messageModal<?php echo $message['id']; ?>" tabindex="-1" aria-labelledby="messageModalLabel<?php echo $message['id']; ?>" aria-hidden="true">
                                  <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="messageModalLabel<?php echo $message['id']; ?>"><?php echo htmlspecialchars($message['subject']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                      </div>
                                      <div class="modal-body">
                                        <p><strong>From:</strong> <?php echo htmlspecialchars($message['name']); ?> &lt;<?php echo htmlspecialchars($message['email']); ?>&gt;</p>
                                        <p><strong>Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($message['created_at'])); ?></p>
                                        <hr>
                                        <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>