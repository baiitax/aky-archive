<?php
// This widget assumes $conn (database connection) is already available
// from the file that includes it (e.g., admin/index.php).

if (!function_exists('time_ago')) {
    function time_ago($timestamp) {
        $time_ago = strtotime($timestamp);
        $current_time = time();
        $time_difference = $current_time - $time_ago;
        $seconds = $time_difference;
        $minutes      = round($seconds / 60 );
        $hours        = round($seconds / 3600);
        $days         = round($seconds / 86400);
        $weeks        = round($seconds / 604800);
        $months       = round($seconds / 2629440);
        $years        = round($seconds / 31553280);

        if($seconds <= 60) return "Just Now";
        else if($minutes <=60) return $minutes==1 ? "one minute ago" : "$minutes minutes ago";
        else if($hours <=24) return $hours==1 ? "an hour ago" : "$hours hrs ago";
        else if($days <= 7) return $days==1 ? "yesterday" : "$days days ago";
        else if($weeks <= 4.3) return $weeks==1 ? "a week ago" : "$weeks weeks ago";
        else if($months <=12) return $months==1 ? "a month ago" : "$months months ago";
        else return $years==1 ? "one year ago" : "$years years ago";
    }
}

// Get count of unread messages
$unread_count_result = $conn->query("SELECT COUNT(id) as count FROM contact_messages WHERE status = 'unread'");
$unread_count = $unread_count_result->fetch_assoc()['count'];

// Get latest 5 messages
$latest_messages_result = $conn->query("SELECT id, name, subject, created_at, status FROM contact_messages ORDER BY created_at DESC LIMIT 5");
?>
<style>
.dashboard .activity .activity-item-link {
    text-decoration: none;
    display: block;
    transition: background-color 0.3s ease;
    border-radius: 5px;
}
.dashboard .activity .activity-item-link:hover {
    background-color: #f6f9ff;
}
</style>

<div class="col-lg-12">
    <div class="card">
        <div class="filter">
            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <li class="dropdown-header text-start">
                    <h6>Actions</h6>
                </li>
                <li><a class="dropdown-item" href="contact-messages.php">View All</a></li>
            </ul>
        </div>

        <div class="card-body">
            <h5 class="card-title">Recent Messages <?php if($unread_count > 0) echo "<span class='badge bg-primary rounded-pill'>{$unread_count} new</span>"; ?></h5>
        
            <div class="activity">
                <?php if ($latest_messages_result->num_rows > 0): ?>
                    <?php while($msg = $latest_messages_result->fetch_assoc()): ?>
                        <a href="./view-contact-message.php?id=<?php echo $msg['id']; ?>" class="activity-item-link">
                            <div class="activity-item d-flex p-2">
                                <div class="activite-label"><?php echo time_ago($msg['created_at']); ?></div>
                                <i class='ti ti-circle px-2 activity-badge <?php echo ($msg['status'] == 'unread' ? 'text-warning' : ($msg['status'] == 'read' ? 'text-success' : 'text-secondary')); ?> align-self-start'></i>
                                <div class="activity-content mx-4">
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars(substr($msg['subject'], 0, 50)); ?><?php if(strlen($msg['subject']) > 50) echo '...'; ?></div>
                                    <p class="mb-0">from <?php echo htmlspecialchars($msg['name']); ?></p>
                                </div>
                            </div><!-- End activity item-->
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center text-muted">No recent messages.</p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>