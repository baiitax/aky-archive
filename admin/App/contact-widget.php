<?php
// This file should be included from a file that has already connected to the DB.

$unread_count_stmt = $conn->query("SELECT COUNT(id) as count FROM contact_messages WHERE status = 'unread'");
$unread_count = $unread_count_stmt->fetch_assoc()['count'];

$recent_messages_stmt = $conn->query("SELECT id, name, subject, created_at FROM contact_messages WHERE status = 'unread' ORDER BY created_at DESC LIMIT 5");

?>
<div class="card">
    <div class="card-body">
        <h4 class="card-title">Recent Contact Messages</h4>
        <h6 class="card-subtitle">You have <?php echo $unread_count; ?> unread messages.</h6>
        <div class="list-group">
            <?php if ($recent_messages_stmt->num_rows > 0): ?>
                <?php while ($msg = $recent_messages_stmt->fetch_assoc()): ?>
                    <a href="contact-messages.php?id=<?php echo $msg['id']; ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1"><?php echo htmlspecialchars($msg['subject']); ?></h5>
                            <small><?php echo date('M j', strtotime($msg['created_at'])); ?></small>
                        </div>
                        <p class="mb-1">From: <?php echo htmlspecialchars($msg['name']); ?></p>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="list-group-item">
                    <p class="mb-0">No new messages.</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-3">
            <a href="contact-messages.php" class="btn btn-info">View All Messages</a>
        </div>
    </div>
</div>
<?php
$unread_count_stmt->close();
$recent_messages_stmt->close();
?>