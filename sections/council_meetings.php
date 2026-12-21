<?php
// Fetch meetings from database
$sql = "SELECT * FROM council_meetings ORDER BY date DESC"; // Assuming you have a 'council_meetings' table with 'date', 'title', 'description', 'pdf_path', 'views' columns
$result = $conn->query($sql);

$meetings = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $meetings[] = $row;
    }
}

// Function to increment views (you might want to handle this via AJAX for better user experience)
function incrementViews($conn, $id) {
    $sql = "UPDATE council_meetings SET views = views + 1 WHERE id = " . (int)$id; // Ensure $id is an integer
    $conn->query($sql);
}
?>

<section id="council-meetings" class="council-meetings section">
    <div class="container" data-aos="fade-up">
        <div class="section-title">
            <h2>Council Meeting Archives</h2>
            <p>Explore the records of past council meetings, showcasing the decisions and discussions that have shaped our community.  Total Meetings: <?= count($meetings) ?></p>
        </div>

        <div class="row">
            <?php
            if(count($meetings) > 0):
                foreach ($meetings as $meeting):
                    //  Increment view when displaying item
                    incrementViews($conn, $meeting['id']);
                    ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="meeting-item">
                            <div class="meeting-date"><?= htmlspecialchars(date("F j, Y", strtotime($meeting['date']))) ?></div>
                            <h3><?= htmlspecialchars($meeting['title']) ?></h3>
                            <p><?= htmlspecialchars(substr($meeting['description'], 0, 100)) ?>...</p>
                            <p>Views: <?= htmlspecialchars($meeting['views']) ?></p>
                            <?php if (!empty($meeting['pdf_path'])): ?>
                                <a href="<?= htmlspecialchars($meeting['pdf_path']) ?>" target="_blank" class="download-pdf">Download PDF <i class="bi bi-file-pdf"></i></a>
                            <?php else: ?>
                                <span class="no-pdf">PDF not available</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; 
            else: ?>
                <p>No council meetings found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $conn->close(); ?>