<?php
require_once 'config.php';
requireStudent();

// Fetch student details
try {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $student = $stmt->fetch();

    if (!$student) {
        // If student profile not linked correctly
        die("Student profile not found. Please contact admin.");
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

include 'includes/header.php';
include 'includes/student_sidebar.php';
?>

<!-- Page Content  -->
<div id="content">
    <nav class="content-navbar">
        <div class="d-flex align-items-center">
            <button type="button" id="sidebarCollapse" class="btn btn-outline-secondary me-3">
                <i class="fas fa-bars"></i>
            </button>
            <h5 class="mb-0">Student Profile</h5>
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

        <div class="row justify-content-center mt-4">
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="fas fa-user-circle fa-3x me-3"></i>
                        <h4 class="mb-0">My Information</h4>
                    </div>
                    <div class="card-body p-4">
                        <table class="table table-borderless fs-5">
                            <tbody>
                                <tr>
                                    <th class="w-50 text-muted">Full Name:</th>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Roll Number:</th>
                                    <td><?php echo htmlspecialchars($student['roll_no']); ?></td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Class/Grade:</th>
                                    <td><?php echo htmlspecialchars($student['class']); ?></td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Account Created:</th>
                                    <td><?php echo date('d M Y', strtotime($student['created_at'])); ?></td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <div class="text-center mt-4">
                            <a href="student_result.php" class="btn btn-success btn-lg px-5" style="border-radius: 30px;">
                                <i class="fas fa-eye"></i> View My Results
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
