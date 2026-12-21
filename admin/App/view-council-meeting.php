<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid meeting ID.";
    header('Location: council-meetings.php');
    exit;
}

$meeting_id = $_GET['id'];

// Fetch meeting details
$stmt = $conn->prepare("SELECT * FROM council_meetings WHERE id = ?");
$stmt->bind_param("i", $meeting_id);
$stmt->execute();
$result = $stmt->get_result();
$meeting = $result->fetch_assoc();
$stmt->close();

if (!$meeting) {
    $_SESSION['error_message'] = "Council meeting not found.";
    header('Location: council-meetings.php');
    exit;
}

// Decode gallery images
$gallery_images = json_decode($meeting['gallery'] ?? '[]', true);
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">View Council Meeting: <?php echo htmlspecialchars($meeting['title']); ?></h5>
            </div>
            <div class="card-body">
                <?php include_once __DIR__ . '/../includes/messages.php'; ?>

                <div class="mb-3">
                    <strong>Title:</strong> <?php echo htmlspecialchars($meeting['title']); ?>
                </div>
                <div class="mb-3">
                    <strong>Date:</strong> <?php echo date('F j, Y', strtotime($meeting['date'])); ?>
                </div>
                <div class="mb-3">
                    <strong>Description:</strong>
                    <p><?php echo nl2br(htmlspecialchars($meeting['description'])); ?></p>
                </div>
                <div class="mb-3">
                    <strong>Views:</strong> <?php echo htmlspecialchars($meeting['views']); ?>
                </div>

                <?php if (!empty($meeting['featured_image'])): ?>
                    <div class="mb-3">
                        <strong>Featured Image:</strong><br>
                        <img src="../../<?php echo htmlspecialchars($meeting['featured_image']); ?>" alt="Featured Image" class="img-fluid" style="max-width: 500px;">
                    </div>
                <?php endif; ?>
                <?php if (!empty($meeting['pdf_path'])): ?>
                    <div class="mb-3">
                        <strong>PDF:</strong><br>
                        <a href="../../<?php echo htmlspecialchars($meeting['pdf_path']); ?>" target="_blank">View PDF Document</a>
                    </div>
                <?php endif; ?>
                <?php if (!empty($gallery_images)): ?>
                    <div class="mb-3">
                        <strong>Gallery Images:</strong>
                        <div class="row g-3 mt-2">
                            <?php foreach ($gallery_images as $image): ?>
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="card">
                                        <img src="../../<?php echo htmlspecialchars($image); ?>" class="card-img-top img-fluid" alt="Gallery Image" style="height: 200px; object-fit: cover;">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <a href="council-meetings.php" class="btn btn-sm btn-outline-success">Back to List</a>
                <a href="edit-council-meeting.php?id=<?php echo $meeting['id']; ?>" class="btn btn-sm btn-outline-success">
                    Edit
                </a>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/includes/footer.php';
?>