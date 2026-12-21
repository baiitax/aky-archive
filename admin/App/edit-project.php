<?php
require_once __DIR__ . '/includes/header.php';

$project_id = $_GET['id'] ?? null;
if (!$project_id || !filter_var($project_id, FILTER_VALIDATE_INT)) {
    $_SESSION['error_message'] = "Invalid project ID.";
    header('Location: projects');
    exit();
}

$stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->bind_param("i", $project_id);
$stmt->execute();
$result = $stmt->get_result();
$project = $result->fetch_assoc();
$stmt->close();

$project_milestones = json_decode($project['milestones'], true) ?: [];
if (!$project) {
    $_SESSION['error_message'] = "Project not found.";
    header('Location: projects');
    exit();
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Project</h5>
            </div>
            <div class="card-body">
                <form action="actions/project_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($project_id); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                    <div class="mb-3">
                        <label for="title" class="form-label">Project Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($project['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="lead" class="form-label">Lead Paragraph</label>
                        <textarea class="form-control" id="lead" name="lead" rows="2"><?php echo htmlspecialchars($project['lead']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="overview" class="form-label">Overview</label>
                        <textarea id="overview" name="overview" class="form-control" rows="10"><?php echo htmlspecialchars($project['overview']); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?php
                                $is_required = true;
                                // The 'projects' table has a 'ministry' VARCHAR column, not a 'ministry_id'.
                                $selected_ministry = $project['ministry'] ?? null;
                                include __DIR__ . '/partials/ministry-select.php';
                            ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select a Category</option>
                                <?php
                                    $categories = ['Infrastructure', 'Health', 'Education', 'Economy', 'Agriculture', 'Environment', 'Technology', 'Human Development'];
                                    foreach ($categories as $cat) {
                                        $selected = ($project['category'] === $cat) ? 'selected' : '';
                                        echo "<option value=\"{$cat}\" {$selected}>" . htmlspecialchars($cat) . "</option>";
                                    }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="Not Started" <?php echo ($project['status'] === 'Not Started') ? 'selected' : ''; ?>>Not Started</option>
                                <option value="In Progress" <?php echo ($project['status'] === 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                                <option value="Ongoing" <?php echo ($project['status'] === 'Ongoing') ? 'selected' : ''; ?>>Ongoing</option>
                                <option value="On Hold" <?php echo ($project['status'] === 'On Hold') ? 'selected' : ''; ?>>On Hold</option>
                                <option value="Completed" <?php echo ($project['status'] === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="progress" class="form-label">Progress (%)</label>
                            <input type="number" class="form-control" id="progress" name="progress" value="<?php echo htmlspecialchars($project['progress']); ?>" min="0" max="100">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo htmlspecialchars($project['start_date']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="completion_date" class="form-label">Completion Date</label>
                            <input type="date" class="form-control" id="completion_date" name="completion_date" value="<?php echo htmlspecialchars($project['completion_date']); ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="featured_image" class="form-label">Featured Image</label>
                            <input class="form-control" type="file" id="featured_image" name="featured_image" accept="image/*">
                            <?php if (!empty($project['image'])): ?>
                                <div class="mt-2">
                                    <img class="w-25" src="../../<?php echo htmlspecialchars($project['image']); ?>" alt="Current Image">
                                    <p class="form-text text-muted mb-0">Current Image. Upload a new one to replace it.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="gallery" class="form-label">Image Gallery</label>
                            <input class="form-control" type="file" id="gallery" name="gallery[]" multiple accept="image/*">
                            <small class="form-text text-muted">Upload new images to add to the gallery.</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="video" class="form-label">Video URL</label>
                            <input type="text" class="form-control" id="video" name="video_url" value="<?php echo htmlspecialchars($project['video']); ?>" placeholder="e.g., https://youtube.com/watch?v=...">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="map_embed" class="form-label">Map Embed Code</label>
                        <textarea class="form-control" id="map_embed" name="map_embed" rows="3"><?php echo htmlspecialchars($project['map_embed']); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Milestones</label>
                        <div id="milestones-container">
                            <?php if (!empty($project_milestones)): ?>
                                <?php foreach ($project_milestones as $key => $milestone): ?>
                                    <div class="row milestone-group mb-3 align-items-end">
                                        <div class="col-md-4">
                                            <label class="form-label small">Title</label>
                                            <input type="text" class="form-control" name="milestone_title[]" value="<?php echo htmlspecialchars($milestone['title'] ?? ''); ?>">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">Date</label>
                                            <input type="date" class="form-control" name="milestone_date[]" value="<?php echo htmlspecialchars($milestone['date'] ?? ''); ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">Description</label>
                                            <input type="text" class="form-control" name="milestone_description[]" value="<?php echo htmlspecialchars($milestone['description'] ?? ''); ?>">
                                        </div>
                                        <div class="col-md-1"><button type="button" class="btn btn-danger btn-sm remove-milestone-btn">&times;</button></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <button type="button" id="add-milestone-btn" class="btn btn-sm btn-outline-secondary mt-2"><i class="bi bi-plus"></i> Add Milestone</button>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Project</button>
                    <a href="projects.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/includes/footer.php';
?>

<script src="../assets/vendor/tinymce/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#overview',
        plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
    });

    document.addEventListener('DOMContentLoaded', function() {
        const milestonesContainer = document.getElementById('milestones-container');
        const addMilestoneBtn = document.getElementById('add-milestone-btn');

        const addMilestone = () => {
            const milestoneGroup = document.createElement('div');
            milestoneGroup.classList.add('row', 'milestone-group', 'mb-3', 'align-items-end');
            milestoneGroup.innerHTML = `
                <div class="col-md-4"><label class="form-label small">Title</label><input type="text" class="form-control" name="milestone_title[]"></div>
                <div class="col-md-3"><label class="form-label small">Date</label><input type="date" class="form-control" name="milestone_date[]"></div>
                <div class="col-md-4"><label class="form-label small">Description</label><input type="text" class="form-control" name="milestone_description[]"></div>
                <div class="col-md-1"><button type="button" class="btn btn-danger btn-sm remove-milestone-btn">&times;</button></div>
            `;
            milestonesContainer.appendChild(milestoneGroup);
            milestoneGroup.querySelector('.remove-milestone-btn').addEventListener('click', () => milestoneGroup.remove());
        };

        addMilestoneBtn.addEventListener('click', addMilestone);
        // Attach event listeners to existing remove buttons
        milestonesContainer.querySelectorAll('.remove-milestone-btn').forEach(button => button.addEventListener('click', (e) => e.target.closest('.milestone-group').remove()));
    });
</script>