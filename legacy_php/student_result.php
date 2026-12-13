<?php
require_once 'config.php';
requireStudent();

try {
    // Get student info
    $sStmt = $pdo->prepare("SELECT * FROM students WHERE user_id = ?");
    $sStmt->execute([$_SESSION['user_id']]);
    $student = $sStmt->fetch();

    if (!$student) {
        die("Student profile not found.");
    }

    $student_id = $student['id'];

    // Get Result
    $rStmt = $pdo->prepare("SELECT * FROM results WHERE student_id = ?");
    $rStmt->execute([$student_id]);
    $result = $rStmt->fetch();

} catch (PDOException $e) {
    die("Database Error.");
}

include 'includes/header.php';
include 'includes/student_sidebar.php';
?>

<!-- Page Content -->
<div id="content">
    <nav class="content-navbar">
        <div class="d-flex align-items-center">
            <button type="button" id="sidebarCollapse" class="btn btn-outline-secondary me-3">
                <i class="fas fa-bars"></i>
            </button>
            <h5 class="mb-0">My Result</h5>
        </div>
        <div class="d-flex align-items-center">
             <button id="themeToggle" class="theme-toggle-btn" title="Toggle Theme">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </nav>

    <div class="container-fluid fade-in">
        <div class="row justify-content-center mt-4">
            <div class="col-lg-8">
                <?php if ($result): ?>
                    <div class="card shadow p-4 text-center" style="border-top: 5px solid var(--primary-color);">
                        <i class="fas fa-trophy fa-4x text-warning mb-3"></i>
                        <h3 class="mb-3">Results Declared!</h3>
                        
                        <div class="row justify-content-center mb-4">
                            <div class="col-md-4">
                                <div class="p-3 border rounded">
                                    <h5 class="text-muted mb-1">Percentage</h5>
                                    <h2><?php echo htmlspecialchars($result['percentage']); ?>%</h2>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 border rounded">
                                    <h5 class="text-muted mb-1">Grade</h5>
                                    <h2>
                                        <?php if ($result['grade'] === 'Fail'): ?>
                                            <span class="text-danger">Fail</span>
                                        <?php else: ?>
                                            <span class="text-success"><?php echo htmlspecialchars($result['grade']); ?></span>
                                        <?php endif; ?>
                                    </h2>
                                </div>
                            </div>
                        </div>

                        <p class="text-muted mb-4">You can download your detailed official report card using the button below.</p>
                        
                        <a href="report.php?student_id=<?php echo $student_id; ?>" class="btn btn-primary btn-lg" target="_blank" style="border-radius: 30px;">
                            <i class="fas fa-file-pdf"></i> View & Download Report Card
                        </a>
                    </div>
                <?php else: ?>
                    <div class="card shadow p-5 text-center">
                        <i class="fas fa-clock fa-5x text-secondary mb-4"></i>
                        <h2>Results Not Yet Declared</h2>
                        <p class="text-muted fs-5">Your marks have not been processed yet. Please check back later or contact your administrator.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
