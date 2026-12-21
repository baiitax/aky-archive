<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/header.php';

// Fetch the governor's profile. We assume there's only one, with id=1.
$profile_id = 1;
$stmt = $conn->prepare("SELECT * FROM governor_profile WHERE id = ?");
$stmt->bind_param("i", $profile_id);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();
$stmt->close();

if (!$profile) {
    // Handle case where profile doesn't exist
    echo '<div class="alert alert-danger">Governor profile not found. Please seed the database.</div>';
    require_once __DIR__ . '/includes/footer.php';
    exit();
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Governor's Profile</h5>
            </div>
            <div class="card-body">
                <form action="actions/governor_profile_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_profile">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($profile['name']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($profile['title']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="profile_image" class="form-label">Profile Image</label>
                                <input class="form-control" type="file" id="profile_image" name="profile_image" accept="image/*">
                                <?php if (!empty($profile['profile_image'])): ?>
                                    <div class="mt-2">
                                        <img src="/kanoarchieve/<?php echo htmlspecialchars($profile['profile_image']); ?>" alt="Current Profile Image" style="max-height: 150px; border-radius: 8px;">
                                        <p class="form-text text-muted">Current image. Uploading a new one will replace it.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="biography" class="form-label">Biography</label>
                        <textarea id="biography" name="biography" class="form-control" rows="15"><?php echo htmlspecialchars($profile['biography']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="priorities" class="form-label">Key Priorities</label>
                        <textarea id="priorities" name="priorities" class="form-control" rows="8"><?php echo htmlspecialchars($profile['priorities']); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<script src="../assets/vendor/tinymce/tinymce.min.js"></script>
<script>
    const tinymceConfig = {
        plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
    };
    tinymce.init({ selector: '#biography', ...tinymceConfig });
    tinymce.init({ selector: '#priorities', ...tinymceConfig });
</script>