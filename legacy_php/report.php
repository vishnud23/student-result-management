<?php
require_once 'config.php';

// Allow access if admin, or if student accessing their OWN report
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['student_id'])) {
    setAlert("No student selected.", "warning");
    header("Location: dashboard.php");
    exit;
}

$student_id = $_GET['student_id'];

// If logged in as student, verify they are only viewing their own ID
if ($_SESSION['role'] === 'student') {
    // Need to get student_id for the current user
    $sStmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
    $sStmt->execute([$_SESSION['user_id']]);
    $my_student_id = $sStmt->fetchColumn();

    if ($my_student_id != $student_id) {
        setAlert("Unauthorized access.", "danger");
        header("Location: student_dashboard.php");
        exit;
    }
}

// Fetch Student & Result Details
try {
    // Student Info
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$student_id]);
    $student = $stmt->fetch();

    if (!$student) {
        throw new Exception("Student not found");
    }

    // Result Info
    $stmt = $pdo->prepare("SELECT * FROM results WHERE student_id = ?");
    $stmt->execute([$student_id]);
    $result = $stmt->fetch();

    if (!$result) {
        throw new Exception("Result not found for this student");
    }

    // Marks Info
    $stmt = $pdo->prepare("SELECT * FROM marks WHERE student_id = ? ORDER BY id ASC");
    $stmt->execute([$student_id]);
    $marks = $stmt->fetchAll();

} catch (Exception $e) {
    setAlert($e->getMessage(), "danger");
    if ($_SESSION['role'] === 'admin') {
        header("Location: results.php");
    } else {
        header("Location: student_dashboard.php");
    }
    exit;
}

// Determine base URL or includes based on role. 
// For report.php we might skip the sidebar if we want a clean printable view, 
// or just hide the sidebar during PDF generation.

include 'includes/header.php';
// Render sidebar only for admin to keep UI consistent, student has different sidebar, 
// wait, student should just open report in new tab or same page. 
// Let's hide the sidebar using CSS for printable area.
if ($_SESSION['role'] === 'admin') {
    include 'includes/sidebar.php';
} else {
    // We haven't created student_sidebar.php yet, but let's include it here if available, or just a back button
    // It's better to just show a "Back" button for non-admin on the top bar
     include 'includes/student_sidebar.php'; // We'll make this later
}
?>

<!-- Page Content -->
<div id="content" style="<?php echo $_SESSION['role'] === 'admin' ? '' : 'width:100%;'; ?>">
    <nav class="content-navbar d-print-none">
        <div class="d-flex align-items-center">
             <?php if ($_SESSION['role'] === 'admin'): ?>
                <button type="button" id="sidebarCollapse" class="btn btn-outline-secondary me-3">
                    <i class="fas fa-bars"></i>
                </button>
            <?php endif; ?>
            <h5 class="mb-0">Report Card</h5>
        </div>
        <div class="d-flex align-items-center">
            <button onclick="downloadPDF()" class="btn btn-success me-3">
                <i class="fas fa-file-pdf"></i> Download PDF
            </button>
            <button id="themeToggle" class="theme-toggle-btn" title="Toggle Theme">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </nav>

    <div class="container-fluid fade-in">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Printable document container -->
                <div id="reportCard" class="card shadow" style="border: 2px solid #ccc; padding: 20px;">
                    <div class="card-body" style="background-color: white; color: black !important;">
                        
                        <!-- Header -->
                        <div class="text-center mb-4 border-bottom pb-3">
                            <h2><i class="fas fa-graduation-cap"></i> Student Result Management System</h2>
                            <h4 class="text-uppercase mt-2 text-secondary">Official Report Card</h4>
                        </div>

                        <!-- Student Details -->
                        <div class="row mb-4">
                            <div class="col-sm-6">
                                <p class="mb-1"><strong>Student Name:</strong> <?php echo htmlspecialchars($student['name']); ?></p>
                                <p class="mb-1"><strong>Roll Number:</strong> <?php echo htmlspecialchars($student['roll_no']); ?></p>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <p class="mb-1"><strong>Class/Grade:</strong> <?php echo htmlspecialchars($student['class']); ?></p>
                                <p class="mb-1"><strong>Date of Issue:</strong> <?php echo date('d M Y'); ?></p>
                            </div>
                        </div>

                        <!-- Marks Table -->
                        <table class="table table-bordered border-dark text-black align-middle text-center mb-4">
                            <thead class="table-light border-dark">
                                <tr>
                                    <th class="text-start">Subject</th>
                                    <th>Max Marks</th>
                                    <th>Marks Obtained</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($marks as $m): ?>
                                    <tr>
                                        <td class="text-start"><?php echo htmlspecialchars($m['subject']); ?></td>
                                        <td>100</td>
                                        <td><?php echo htmlspecialchars($m['marks']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light border-dark fw-bold">
                                <tr>
                                    <td class="text-start">Total</td>
                                    <td>500</td>
                                    <td><?php echo htmlspecialchars($result['total']); ?></td>
                                </tr>
                            </tfoot>
                        </table>

                        <!-- Result Summary -->
                        <div class="row text-center mt-4 border p-3 rounded bg-light border-dark">
                            <div class="col-sm-4 border-end border-dark">
                                <h6 class="mb-1 text-muted">Percentage</h6>
                                <h4><?php echo htmlspecialchars($result['percentage']); ?>%</h4>
                            </div>
                            <div class="col-sm-4 border-end border-dark">
                                <h6 class="mb-1 text-muted">Final Grade</h6>
                                <h4>
                                    <?php if($result['grade'] === 'Fail'): ?>
                                        <span class="text-danger">Fail</span>
                                    <?php else: ?>
                                        <span class="text-success"><?php echo htmlspecialchars($result['grade']); ?></span>
                                    <?php endif; ?>
                                </h4>
                            </div>
                            <div class="col-sm-4">
                                <h6 class="mb-1 text-muted">Result Status</h6>
                                <h4>
                                    <?php echo $result['grade'] === 'Fail' ? '<span class="text-danger">Failed</span>' : '<span class="text-success">Passed</span>'; ?>
                                </h4>
                            </div>
                        </div>

                        <!-- Signatures -->
                        <div class="row mt-5 pt-5 text-center">
                            <div class="col-6">
                                <div class="border-top border-dark d-inline-block pt-2 w-50">Class Teacher Signature</div>
                            </div>
                            <div class="col-6">
                                <div class="border-top border-dark d-inline-block pt-2 w-50">Principal Signature</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function downloadPDF() {
    const element = document.getElementById('reportCard');
    
    // Check if body is in dark mode, remove it temporarily for printing since report should be white
    const isDark = document.body.classList.contains('dark-mode');
    if(isDark) document.body.classList.remove('dark-mode');

    const opt = {
        margin:       0.5,
        filename:     'ReportCard_<?php echo htmlspecialchars($student['roll_no']); ?>.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save().then(() => {
        // Restore dark mode if it was active
        if(isDark) document.body.classList.add('dark-mode');
    });
}
</script>

<?php include 'includes/footer.php'; ?>
