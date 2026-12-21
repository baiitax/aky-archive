<?php
require_once __DIR__ . '/includes/init.php';

// Function to fetch settings from the database.
function get_settings($conn) {
    $settings = [];
    $result = $conn->query("SELECT * FROM settings");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $settings[$row['setting_name']] = $row['setting_value'];
        }
    }
    return $settings;
}

// Retrieve the current settings
$settings = get_settings($conn);

require_once __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Application Settings</h5>
            </div>
            <div class="card-body">
                <?php include_once __DIR__ . '/../../includes/messages.php'; ?>

                <form action="actions/settings_actions.php" method="POST">
                    <input type="hidden" name="action" value="update_settings">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                    <div class="mb-3">
                        <label for="site_name" class="form-label">Site Name</label>
                        <input type="text" class="form-control" id="site_name" name="site_name" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="admin_email" class="form-label">Admin Email</label>
                        <input type="email" class="form-control" id="admin_email" name="admin_email" value="<?php echo htmlspecialchars($settings['admin_email'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="default_theme" class="form-label">Default Theme</label>
                        <select class="form-select" id="default_theme" name="default_theme">
                            <option value="light" <?php echo ($settings['default_theme'] ?? '') === 'light' ? 'selected' : ''; ?>>Light</option>
                            <option value="dark" <?php echo ($settings['default_theme'] ?? '') === 'dark' ? 'selected' : ''; ?>>Dark</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Settings</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/includes/footer.php';
?>