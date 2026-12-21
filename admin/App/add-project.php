<?php
require_once __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Add New Project</h5>
            </div>
            <div class="card-body">
                <?php
                if (isset($_SESSION['error_msg'])) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $_SESSION['error_msg'] . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                    unset($_SESSION['error_msg']);
                }
                ?>
                <form action="actions/project_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">

                    <div class="mb-3">
                        <label for="title" class="form-label">Project Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>

                    <div class="mb-3">
                        <label for="lead" class="form-label">Lead Paragraph</label>
                        <textarea class="form-control" id="lead" name="lead" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="overview" class="form-label">Overview</label>
                        <textarea id="overview" name="overview" class="form-control" rows="10"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?php
                            $is_required = true;
                            include __DIR__ . '/partials/ministry-select.php';
                            ?>
                        </div>
                        <?php
                            $categories = [
                            'Infrastructure', 'Health', 'Education', 'Economy',
                            'Agriculture', 'Environment', 'Civil Service', 'Human Development'
                        ];
                        ?>
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Not Started">Not Started</option>
                                <option value="In Progress">In Progress</option>
                                <option value="On Hold">On Hold</option>
                                <option value="Completed">Completed</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="progress" class="form-label">Progress (%)</label>

                            <input type="number" class="form-control" id="progress" name="progress" value="0" min="0" max="100">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="completion_date" class="form-label">Completion Date</label>
                            <input type="date" class="form-control" id="completion_date" name="completion_date">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="featured_image" class="form-label">Featured Image</label>
                            <input class="form-control" type="file" id="featured_image" name="featured_image" accept="image/*">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="gallery" class="form-label">Image Gallery</label>
                            <input class="form-control" type="file" id="gallery" name="gallery[]" multiple accept="image/*">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="video_url" class="form-label">Video URL</label>
                            <input type="text" class="form-control" id="video_url" name="video_url" placeholder="e.g., https://youtube.com/watch?v=...">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="map_embed" class="form-label">Map Embed Code</label>
                        <textarea class="form-control" id="map_embed" name="map_embed" rows="3"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Milestones</label>
                        <div id="milestones-container">
                            <!-- Milestones will be added here dynamically -->
                        </div>
                        <button type="button" id="add-milestone-btn" class="btn btn-sm btn-outline-secondary mt-2"><i class="bi bi-plus"></i> Add Milestone</button>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Project</button>
                    <a href="projects.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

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
                <div class="col-md-4">
                    <label class="form-label small">Title</label>
                    <input type="text" class="form-control" name="milestone_title[]">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Date</label>
                    <input type="date" class="form-control" name="milestone_date[]">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Description</label>
                    <input type="text" class="form-control" name="milestone_description[]">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-milestone-btn">&times;</button>
                </div>
            `;
            milestonesContainer.appendChild(milestoneGroup);
            milestoneGroup.querySelector('.remove-milestone-btn').addEventListener('click', () => milestoneGroup.remove());
        };

        addMilestoneBtn.addEventListener('click', addMilestone);
    });
</script>