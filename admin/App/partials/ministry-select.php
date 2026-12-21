<?php
// This file assumes $conn is available from an included init.php or similar.
// It also assumes $is_required and $selected_ministry (the name, optional) are set before inclusion.

// Fetch ministries from the database
$ministries_query = "SELECT id, name FROM ministries ORDER BY name ASC";
$ministries_result = $conn->query($ministries_query);

$ministries = [];
if ($ministries_result) {
    while ($row = $ministries_result->fetch_assoc()) {
        $ministries[] = $row;
    }
    $ministries_result->close();
}
?>

<div class="mb-3">
    <label for="ministry" class="form-label">Ministry</label>
    <select class="form-select" id="ministry" name="ministry" <?php echo $is_required ? 'required' : ''; ?>>
        <option value="">Select Ministry</option>
        <?php foreach ($ministries as $ministry): ?>
            <option value="<?php echo htmlspecialchars($ministry['name']); ?>"
                <?php echo (isset($selected_ministry) && $selected_ministry == $ministry['name']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($ministry['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
