<?php
    include 'include/header.php';
    require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'governor-routine');

    // --- Fetch Routine Data ---
    // Get the selected date, default to today
    $selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

    $stmt = $conn->prepare("SELECT * FROM governor_routine WHERE routine_date = ? ORDER BY start_time ASC, created_at ASC");
    $stmt->bind_param("s", $selected_date);
    $stmt->execute();
    $routines = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Governor's Daily Routine</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Governor's Routine</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Routine Section -->
    <section id="routine-section" class="routine-section section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row justify-content-center mb-5">
            <div class="col-lg-6">
                <div class="section-header text-center">
                    <h2>Official Schedule for <?= htmlspecialchars(date('l, F j, Y', strtotime($selected_date))) ?></h2>
                    <p>Stay updated with the Governor's official engagements. Select a date to view the schedule.</p>
                </div>
                <form class="d-flex justify-content-center" method="GET" action="governor-daily-routine.php">
                    <input class="form-control me-2" type="date" name="date" value="<?= htmlspecialchars($selected_date) ?>" style="max-width: 250px;">
                    <button class="btn btn-success" type="submit">View Schedule</button>
                </form>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="timeline-container">
                    <?php if (!empty($routines)): ?>
                        <?php foreach ($routines as $item): ?>
                            <div class="timeline-item">
                                <div class="timeline-item-time">
                                    <?php if ($item['start_time']): ?>
                                        <?= htmlspecialchars(date("g:i A", strtotime($item['start_time']))) ?>
                                        <?php if ($item['end_time']): ?>
                                            - <?= htmlspecialchars(date("g:i A", strtotime($item['end_time']))) ?>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        All Day
                                    <?php endif; ?>
                                </div>
                                <div class="timeline-item-content">
                                    <h3><?= htmlspecialchars($item['title']) ?></h3>
                                    <?php if (!empty($item['location'])): ?>
                                        <p class="location"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($item['location']) ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($item['description'])): ?>
                                        <p class="description"><?= nl2br(htmlspecialchars($item['description'])) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center p-5 bg-light rounded">
                            <i class="bi bi-calendar-x fs-1 text-muted"></i>
                            <h4 class="mt-3">No Schedule Found</h4>
                            <p class="text-muted">There are no official routines scheduled for this date.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

      </div>
    </section>

</main>

<style>
.timeline-container { position: relative; padding: 20px 0; }
.timeline-container::before { content: ''; position: absolute; top: 0; left: 100px; height: 100%; width: 4px; background: #e9ecef; border-radius: 2px; }
.timeline-item { padding: 10px 0 20px 140px; position: relative; }
.timeline-item-time { position: absolute; left: 0; top: 12px; text-align: right; width: 90px; font-weight: bold; color: var(--accent-color); }
.timeline-item-content { padding: 20px 30px; background: var(--surface-color); position: relative; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.05); border-left: 4px solid var(--accent-color); }
.timeline-item-content h3 { font-size: 18px; font-weight: 600; margin-bottom: 5px; color: var(--default-color); }
.timeline-item-content .location { font-size: 14px; color: #6c757d; margin-bottom: 10px; }
.timeline-item-content .description { margin-bottom: 0; }
@media (max-width: 768px) {
    .timeline-container::before { left: 20px; }
    .timeline-item { padding-left: 50px; }
    .timeline-item-time { position: static; width: auto; text-align: left; margin-bottom: 10px; font-size: 14px; }
}
</style>

<?php
    include 'include/footer.php';
?>