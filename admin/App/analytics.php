<?php
require_once __DIR__ . '/includes/header.php';
?>
<!--  Row 1 -->
<div class="row">
    <div class="col-lg-12">
        <div class="card bg-light-info shadow-none">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Analytics Dashboard</h5>
                <p class="card-subtitle">Select a category to view detailed analytics and charts.</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="ti ti-chart-bar me-2"></i>Page Visitations</h5>
                <p class="card-text">Analyze page traffic and popular content across the website.</p>
                <a href="page-visits-analytics.php" class="btn btn-primary">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="ti ti-building-arch me-2"></i>Projects Analytics</h5>
                <p class="card-text">Insights into project views, status, and categories.</p>
                <a href="projects-analytics.php" class="btn btn-primary">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="ti ti-news me-2"></i>News Analytics</h5>
                <p class="card-text">Track news article performance and engagement.</p>
                <a href="news-analytics.php" class="btn btn-primary">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="ti ti-gavel me-2"></i>Council Meetings</h5>
                <p class="card-text">View statistics on council meetings and their engagement.</p>
                <a href="council-meetings-analytics.php" class="btn btn-primary">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="ti ti-microphone me-2"></i>Press Releases</h5>
                <p class="card-text">Analyze the reach and impact of official press releases.</p>
                <a href="press-releases-analytics.php" class="btn btn-primary">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="ti ti-photo me-2"></i>Governor's Visitations</h5>
                <p class="card-text">Track engagement with the governor's visitation records.</p>
                <a href="governor-visitations-analytics.php" class="btn btn-primary">View Report</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>