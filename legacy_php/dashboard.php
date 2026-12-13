<?php
require_once 'config.php';
requireAdmin();

// Fetch Dashboard Stats
$stats = [
    'total_students' => 0,
    'pass_count' => 0,
    'fail_count' => 0,
    'pass_percentage' => 0,
    'fail_percentage' => 0
];

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM students");
    $stats['total_students'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM results WHERE grade != 'Fail'");
    $stats['pass_count'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM results WHERE grade = 'Fail'");
    $stats['fail_count'] = $stmt->fetchColumn();

    $total_results = $stats['pass_count'] + $stats['fail_count'];
    if ($total_results > 0) {
        $stats['pass_percentage'] = round(($stats['pass_count'] / $total_results) * 100, 2);
        $stats['fail_percentage'] = round(($stats['fail_count'] / $total_results) * 100, 2);
    }
} catch (PDOException $e) {
    setAlert("Failed to fetch dashboard stats.", "danger");
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<!-- Page Content  -->
<div id="content">
    <nav class="content-navbar">
        <div class="d-flex align-items-center">
            <button type="button" id="sidebarCollapse" class="btn btn-outline-secondary me-3">
                <i class="fas fa-bars"></i>
            </button>
            <h5 class="mb-0">Admin Dashboard</h5>
        </div>
        <div class="d-flex align-items-center">
            <span class="me-3">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
            <button id="themeToggle" class="theme-toggle-btn" title="Toggle Theme">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </nav>

    <div class="container-fluid fade-in">
        <?php displayAlert(); ?>

        <!-- Stats row -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card h-100 py-2" style="border-left: 0.25rem solid var(--primary-color);">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: var(--primary-color);">
                                    Total Students</div>
                                <div class="h5 mb-0 font-weight-bold"><?php echo $stats['total_students']; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card h-100 py-2" style="border-left: 0.25rem solid var(--success-color);">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: var(--success-color);">
                                    Passed</div>
                                <div class="h5 mb-0 font-weight-bold"><?php echo $stats['pass_count']; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card h-100 py-2" style="border-left: 0.25rem solid var(--danger-color);">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: var(--danger-color);">
                                    Failed</div>
                                <div class="h5 mb-0 font-weight-bold"><?php echo $stats['fail_count']; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-times-circle fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card h-100 py-2" style="border-left: 0.25rem solid var(--info-color);">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: var(--info-color);">
                                    Pass Percentage</div>
                                <div class="h5 mb-0 font-weight-bold"><?php echo $stats['pass_percentage']; ?>%</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-percentage fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts row -->
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Performance Overview</h6>
                    </div>
                    <div class="card-body">
                        <div style="height: 300px; display: flex; justify-content: center; align-items: center;">
                             <canvas id="passFailPieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('passFailPieChart').getContext('2d');
    const passCount = <?php echo $stats['pass_count']; ?>;
    const failCount = <?php echo $stats['fail_count']; ?>;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Passed', 'Failed'],
            datasets: [{
                data: [passCount, failCount],
                backgroundColor: ['#1cc88a', '#e74a3b'],
                hoverBackgroundColor: ['#17a673', '#e02d1b'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                tooltip: {
                    backgroundColor: "rgb(255,255,255)",
                    bodyColor: "#858796",
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    padding: 15,
                    displayColors: false,
                },
                legend: {
                    display: true,
                    position: 'bottom'
                }
            },
            cutout: '70%',
        },
    });
});
</script>

<?php include 'includes/footer.php'; ?>
