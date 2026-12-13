<?php
require_once 'config.php';
requireAdmin();

// Handle Delete Result
if (isset($_POST['delete_result'])) {
    $student_id = $_POST['student_id'];
    try {
        // Only delete marks and result for the student
        $pdo->beginTransaction();
        $delMStmt = $pdo->prepare("DELETE FROM marks WHERE student_id = ?");
        $delMStmt->execute([$student_id]);
        
        $delRStmt = $pdo->prepare("DELETE FROM results WHERE student_id = ?");
        $delRStmt->execute([$student_id]);
        $pdo->commit();
        setAlert("Result deleted successfully.", "success");
    } catch (PDOException $e) {
        $pdo->rollBack();
        setAlert("Error deleting result.", "danger");
    }
    header("Location: results.php");
    exit;
}

// Filter inputs
$filter_class = isset($_GET['class']) ? trim($_GET['class']) : '';
$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';

// Build Query
$query = "
    SELECT r.*, s.name, s.roll_no, s.class 
    FROM results r
    JOIN students s ON r.student_id = s.id
    WHERE 1=1
";
$params = [];

if ($filter_class !== '') {
    $query .= " AND s.class = ?";
    $params[] = $filter_class;
}

if ($filter_status === 'Pass') {
    $query .= " AND r.grade != 'Fail'";
} elseif ($filter_status === 'Fail') {
    $query .= " AND r.grade = 'Fail'";
}

$query .= " ORDER BY r.percentage DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$results = $stmt->fetchAll();

// Get unique classes for the filter dropdown
$classes = $pdo->query("SELECT DISTINCT class FROM students")->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<!-- Page Content -->
<div id="content">
    <nav class="content-navbar">
        <div class="d-flex align-items-center">
            <button type="button" id="sidebarCollapse" class="btn btn-outline-secondary me-3">
                <i class="fas fa-bars"></i>
            </button>
            <h5 class="mb-0">All Student Results</h5>
        </div>
        <div class="d-flex align-items-center">
             <button id="themeToggle" class="theme-toggle-btn" title="Toggle Theme">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </nav>

    <div class="container-fluid fade-in">
        <?php displayAlert(); ?>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <form method="GET" class="row gx-2 align-items-center">
                    <div class="col-auto">
                        <label class="visually-hidden" for="classFilter">Class</label>
                        <select name="class" id="classFilter" class="form-select">
                            <option value="">All Classes</option>
                            <?php foreach($classes as $cls): ?>
                                <option value="<?php echo htmlspecialchars($cls); ?>" <?php if($filter_class === $cls) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($cls); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <label class="visually-hidden" for="statusFilter">Status</label>
                        <select name="status" id="statusFilter" class="form-select">
                            <option value="">Any Status</option>
                            <option value="Pass" <?php if($filter_status === 'Pass') echo 'selected'; ?>>Pass</option>
                            <option value="Fail" <?php if($filter_status === 'Fail') echo 'selected'; ?>>Fail</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </div>
                    <?php if($filter_class !== '' || $filter_status !== ''): ?>
                        <div class="col-auto">
                            <a href="results.php" class="btn btn-outline-secondary">Clear</a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Roll No</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Total M.</th>
                                <th>Percentage</th>
                                <th>Grade</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($results) > 0): ?>
                                <?php foreach ($results as $r): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($r['roll_no']); ?></td>
                                        <td><?php echo htmlspecialchars($r['name']); ?></td>
                                        <td><?php echo htmlspecialchars($r['class']); ?></td>
                                        <td><?php echo htmlspecialchars($r['total']); ?> / 500</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="me-2"><?php echo htmlspecialchars($r['percentage']); ?>%</span>
                                                <div class="progress w-100" style="height: 6px;">
                                                    <?php 
                                                        $bg = 'bg-success';
                                                        if($r['percentage'] < 50) $bg = 'bg-danger';
                                                        elseif($r['percentage'] < 60) $bg = 'bg-warning';
                                                        elseif($r['percentage'] < 75) $bg = 'bg-info';
                                                    ?>
                                                    <div class="progress-bar <?php echo $bg; ?>" role="progressbar" style="width: <?php echo $r['percentage']; ?>%"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($r['grade'] === 'Fail'): ?>
                                                <span class="badge bg-danger">Fail</span>
                                            <?php else: ?>
                                                <span class="badge bg-success"><?php echo htmlspecialchars($r['grade']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="report.php?student_id=<?php echo $r['student_id']; ?>" class="btn btn-info btn-sm text-white" data-bs-toggle="tooltip" title="View Report">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form method="POST" class="d-inline delete-form">
                                                <input type="hidden" name="student_id" value="<?php echo $r['student_id']; ?>">
                                                <button type="submit" name="delete_result" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" title="Delete Result">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No results found for applied filters.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
