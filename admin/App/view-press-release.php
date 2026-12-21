<?php
require_once __DIR__ . '/includes/init.php';

$release_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$release_id) {
    $_SESSION['error_message'] = "Invalid press release ID.";
    header('Location: press-releases.php');
    exit();
}

$stmt = $conn->prepare("SELECT * FROM press_releases WHERE id = ?");
$stmt->bind_param("i", $release_id);
$stmt->execute();
$release = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$release) {
    $_SESSION['error_message'] = "Press release not found.";
    header('Location: press-releases.php');
    exit();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">View Press Release: <?php echo htmlspecialchars($release['title']); ?></h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Title:</strong> <?php echo htmlspecialchars($release['title']); ?>
                </div>
                <div class="mb-3">
                    <strong>Release Date:</strong> <?php echo date('M j, Y', strtotime($release['release_date'])); ?>
                </div>
                
                <div class="mb-3 mt-5">
                    <strong>Content:</strong>
                    <div class="border p-3 mt-4 rounded" style="background-color: #f9f9f9;">
                        <?= ($release['content']); ?>
                    </div>
                </div>
                <?php if (!empty($release['pdf_path'])): ?>
                    <div class="mb-3">
                        <strong>PDF Document:</strong>
                        <a href="../<?php echo htmlspecialchars($release['pdf_path']); ?>" target="_blank" class="btn btn-sm btn-info">View PDF</a>
                    </div>
                <?php endif; ?>
                <div class="mt-4">
                    <a href="edit-press-release.php?id=<?php echo $release['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="press-releases.php" class="btn btn-sm btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
require_once __DIR__ . '/includes/footer.php';
?>