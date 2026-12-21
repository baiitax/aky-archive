<?php 
include './include/header.php'; 

require_once 'include/functions.php';

// Log page visit
log_page_visit($conn, 'project-tracker');

// --- Search, Filter, and Pagination Logic ---
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? trim($_GET['status']) : '';
$category_filter = isset($_GET['category']) ? trim($_GET['category']) : '';

// Pagination settings
$items_per_page = 20;
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $items_per_page;

// Build the base SQL query
$sql = "FROM projects WHERE 1=1";   
$params = [];
$types = "";
if ($search_query) {
    $sql .= " AND (title LIKE ? OR ministry LIKE ?)";
    $like_search = '%' . $search_query . '%';
    $params[] = $like_search;
    $params[] = $like_search;
    $types .= "ss";
}

if ($status_filter) {
    $sql .= " AND status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

if ($category_filter) {
    $sql .= " AND category = ?";
    $params[] = $category_filter;
    $types .= "s";
}

// Get total count for pagination
$stmt_count = $conn->prepare("SELECT COUNT(*) AS total " . $sql);
if ($params) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$result_count = $stmt_count->get_result();
$total_items = $result_count->fetch_assoc()['total'];
$total_pages = ceil($total_items / $items_per_page);
$stmt_count->close();

// Fetch filtered projects with pagination
$stmt = $conn->prepare("SELECT * " . $sql . " ORDER BY start_date DESC LIMIT ? OFFSET ?");
if ($params) {
    $types .= "ii";
    $params[] = $items_per_page;
    $params[] = $offset;
    $stmt->bind_param($types, ...$params);
} else {
    $stmt->bind_param("ii", $items_per_page, $offset);
}
$stmt->execute();
$result = $stmt->get_result();
$projects = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();

// Fetch distinct statuses and categories for filter dropdowns
$statuses = $conn->query("SELECT DISTINCT status FROM projects ORDER BY status ASC")->fetch_all(MYSQLI_ASSOC);
$categories = $conn->query("SELECT DISTINCT category FROM projects ORDER BY category ASC")->fetch_all(MYSQLI_ASSOC);

// Fetch analytics data
$analytics = $conn->query("SELECT 
    COUNT(*) AS total_projects,
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed_projects,
    SUM(CASE WHEN status IN ('In Progress', 'Ongoing') THEN 1 ELSE 0 END) AS inprogress_projects
    FROM projects")->fetch_assoc();

// Fetch data for the category chart
$category_chart_data_result = $conn->query("SELECT category, COUNT(id) as count FROM projects GROUP BY category ORDER BY count DESC");
$category_chart_data = $category_chart_data_result->fetch_all(MYSQLI_ASSOC);
?>
<style>
    .metric-card {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        padding: 20px;
        text-align: center;
        transition: transform 0.2s;
    }
    .metric-card:hover {
        transform: translateY(-5px);
    }
    .metric-icon-wrapper {
        font-size: 40px;
        color: #28a745;
        margin-bottom: 10px;
    }
    .metric-value {
        font-size: 32px;
        font-weight: bold;
    }
    .metric-info h4 {
        margin-top: 10px;
        font-size: 18px;
        font-weight: 600;
    }
    .metric-info p {
        color: #666;
        font-size: 14px;
    }
    .filters-bar .form-control, .filters-bar .form-select {
        border-radius: 4px;
    }
    .filters-bar .btn {
        border-radius: 4px;
    }

    .table-hover tbody tr:hover {
        background-color: #f1f1f1;
    }
</style>

<main class="main">

    <!-- Page Title -->
    <div class="page-title bg-success">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Projects</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Projects</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Project Analytics Section -->
    <section id="stats" class="stats section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row g-4">
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="metric-card">
                        <div class="metric-header">
                            <div class="metric-icon-wrapper">
                                <i class="bi bi-kanban-fill"></i>
                            </div>
                            <div class="metric-value">
                                <span data-purecounter-start="0" data-purecounter-end="<?= (int)($analytics['total_projects'] ?? 0) ?>" data-purecounter-duration="1" class="purecounter"></span>
                            </div>
                        </div>
                        <div class="metric-info">
                            <h4>Total Projects</h4>
                            <p>All government initiatives</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="metric-card">
                        <div class="metric-header">
                            <div class="metric-icon-wrapper">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <div class="metric-value">
                                <span data-purecounter-start="0" data-purecounter-end="<?= (int)($analytics['completed_projects'] ?? 0) ?>" data-purecounter-duration="1" class="purecounter"></span>
                            </div>
                        </div>
                        <div class="metric-info">
                            <h4>Completed</h4>
                            <p>Successfully delivered projects</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="metric-card">
                        <div class="metric-header">
                            <div class="metric-icon-wrapper">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <div class="metric-value">
                                <span data-purecounter-start="0" data-purecounter-end="<?= (int)($analytics['inprogress_projects'] ?? 0) ?>" data-purecounter-duration="1" class="purecounter"></span>
                            </div>
                        </div>
                        <div class="metric-info">
                            <h4>In Progress</h4>
                            <p>Projects currently underway</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section><!-- /Project Analytics Section -->

    <!-- Project Category Chart Section -->
    <section id="project-charts" class="project-charts section light-background">
        <div class="container" data-aos="fade-up" data-aos-delay="200">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Projects by Category</h5>
                            <div id="categoryChart" style="height: 400px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Project Progress Report Section -->
    <section id="project-progress" class="project-progress section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <div class="section-title">
                        <h2>Projects Overview</h2>
                        <p>Detailed report of all ongoing and completed projects.</p>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="filters-bar mb-4 p-3 bg-light rounded border">
                <form class="row g-3 align-items-end" method="GET" action="project-tracker.php">
                    <div class="col-md-4">
                        <label for="search" class="form-label fw-bold">Search</label>
                        <input class="form-control" type="search" name="search" id="search" placeholder="Project title or ministry..." value="<?= htmlspecialchars($search_query) ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label fw-bold">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?= htmlspecialchars($s['status']) ?>" <?= ($status_filter == $s['status']) ? 'selected' : '' ?>><?= htmlspecialchars($s['status']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="category" class="form-label fw-bold">Category</label>
                        <select name="category" id="category" class="form-select">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= htmlspecialchars($c['category']) ?>" <?= ($category_filter == $c['category']) ? 'selected' : '' ?>><?= htmlspecialchars($c['category']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex">
                        <button class="btn btn-success w-100 me-2" type="submit"><i class="bi bi-funnel-fill"></i> Filter</button>
                        <a href="project-tracker.php" class="btn btn-secondary w-100" title="Clear Filters"><i class="bi bi-x-lg"></i></a>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Project Name</th>
                            <th scope="col">Category</th>
                            <th scope="col">Ministry/Agency</th>
                        </tr>
                    </thead>
                    <tbody>
                       
                        <?php foreach ($projects as $project): ?>

                            <tr>
                                <td><a href="project-details.php?id=<?= $project['id'] ?>"><?= htmlspecialchars($project['title']) ?></a></td>
                                <td><?= htmlspecialchars($project['category']) ?></td>
                                <td><?= htmlspecialchars($project['ministry']) ?></td> 
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($projects) && (!empty($search_query) || !empty($status_filter) || !empty($category_filter))): ?>
                            <tr>
                                <td colspan="6" class="text-center">No projects found matching your criteria. <a href="project-tracker.php">Clear Filters</a></td>
                            </tr>
                        <?php elseif (empty($projects)): ?>
                            <tr>
                                <td colspan="6" class="text-center">No projects to display.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <nav class="d-flex justify-content-center mt-4">
                    <ul class="pagination">
                        <?php for ($i = 1; $i <= $total_pages; $i++):
                            $page_params = ['page' => $i] + ($search_query ? ['search' => $search_query] : []) + ($status_filter ? ['status' => $status_filter] : []) + ($category_filter ? ['category' => $category_filter] : []);
                        ?>
                        <li class="page-item <?= ($i == $current_page) ? 'active' : '' ?>"><a class="page-link" href="?<?= http_build_query($page_params) ?>"><?= $i ?></a></li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </section><!-- /Project Progress Report Section -->

</main>

<script src="https://cdn.jsdelivr.net/npm/echarts@5.3.2/dist/echarts.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var categoryChartDom = document.getElementById('categoryChart');
    if (categoryChartDom) {
        var categoryChart = echarts.init(categoryChartDom);
        var categoryData = <?php echo json_encode($category_chart_data); ?>;

        var chartData = categoryData.map(item => ({
            name: item.category,
            value: item.count
        }));

        var option = {
            tooltip: {
                trigger: 'item',
                formatter: '{b}: {c} ({d}%)'
            },
            legend: {
                orient: 'vertical',
                left: 'left',
                data: chartData.map(item => item.name)
            },
            series: [
                {
                    name: 'Projects',
                    type: 'pie',
                    radius: ['50%', '70%'],
                    avoidLabelOverlap: false,
                    label: { show: false, position: 'center' },
                    emphasis: { label: { show: true, fontSize: '20', fontWeight: 'bold' } },
                    labelLine: { show: false },
                    data: chartData
                }
            ]
        };
        categoryChart.setOption(option);
        window.addEventListener('resize', () => categoryChart.resize());
    }
});
</script>
<?php include './include/footer.php'; ?>
