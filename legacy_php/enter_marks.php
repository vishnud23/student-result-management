<?php
require_once 'config.php';
requireAdmin();

$subjects = ['Mathematics', 'Science', 'English', 'History', 'Geography'];
$max_marks_per_subject = 100;
$total_max_marks = count($subjects) * $max_marks_per_subject;

if (isset($_POST['submit_marks'])) {
    $student_id = $_POST['student_id'];
    $marks_data = $_POST['marks']; // Array like ['Mathematics' => 80, ...]
    
    // Check if result already exists for this student
    $checkStmt = $pdo->prepare("SELECT id FROM results WHERE student_id = ?");
    $checkStmt->execute([$student_id]);
    if ($checkStmt->fetch()) {
        setAlert("Marks already entered for this student. Please delete existing result to re-enter.", "warning");
        header("Location: enter_marks.php");
        exit;
    }

    try {
        $pdo->beginTransaction();

        $total_obtained = 0;

        // Insert marks
        $mStmt = $pdo->prepare("INSERT INTO marks (student_id, subject, marks) VALUES (?, ?, ?)");
        foreach ($subjects as $subject) {
            $m = isset($marks_data[$subject]) ? (float)$marks_data[$subject] : 0;
            if($m > $max_marks_per_subject) $m = $max_marks_per_subject;
            if($m < 0) $m = 0;

            $mStmt->execute([$student_id, $subject, $m]);
            $total_obtained += $m;
        }

        // Calculate Result
        $percentage = ($total_obtained / $total_max_marks) * 100;

        if ($percentage >= 90) {
            $grade = 'A+';
        } elseif ($percentage >= 75) {
            $grade = 'A';
        } elseif ($percentage >= 60) {
            $grade = 'B';
        } elseif ($percentage >= 50) {
            $grade = 'C';
        } else {
            $grade = 'Fail';
        }

        // Check if any single subject is below pass mark (e.g. 35) to override Fail grade
        // (Optional logic, let's keep it simple based strictly on percentage as requested or add individual fail check)
        foreach ($subjects as $subject) {
            $m = (float)$marks_data[$subject];
            if ($m < 35) {
                $grade = 'Fail';
            }
        }

        // Insert Results
        $rStmt = $pdo->prepare("INSERT INTO results (student_id, total, percentage, grade) VALUES (?, ?, ?, ?)");
        $rStmt->execute([$student_id, $total_obtained, $percentage, $grade]);

        $pdo->commit();
        setAlert("Marks successfully recorded and results calculated.", "success");
    } catch (PDOException $e) {
        $pdo->rollBack();
        setAlert("Error processing marks: " . $e->getMessage(), "danger");
    }

    header("Location: enter_marks.php");
    exit;
}

// Fetch all students who do not have results yet
$stmt = $pdo->query("
    SELECT s.id, s.name, s.roll_no, s.class 
    FROM students s 
    LEFT JOIN results r ON s.id = r.student_id 
    WHERE r.id IS NULL 
    ORDER BY s.class, s.name
");
$students = $stmt->fetchAll();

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
            <h5 class="mb-0">Enter Marks</h5>
        </div>
        <div class="d-flex align-items-center">
            <button id="themeToggle" class="theme-toggle-btn">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </nav>

    <div class="container-fluid fade-in">
        <?php displayAlert(); ?>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Enter Subject Marks</h6>
                        <small class="text-muted">Maximum 100 marks per subject. Minimum 35 to pass.</small>
                    </div>
                    <div class="card-body">
                        <form method="POST" onsubmit="showLoading()">
                            <div class="mb-4">
                                <label for="student_id" class="form-label fw-bold">Select Student</label>
                                <select name="student_id" id="student_id" class="form-select" required>
                                    <option value="" disabled selected>-- Choose a Student --</option>
                                    <?php foreach ($students as $s): ?>
                                        <option value="<?php echo $s['id']; ?>">
                                            <?php echo htmlspecialchars("{$s['roll_no']} - {$s['name']} - {$s['class']}"); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if(empty($students)): ?>
                                    <div class="form-text text-danger">No pending students found. All students have their marks entered.</div>
                                <?php endif; ?>
                            </div>

                            <h6 class="border-bottom pb-2 mb-3">Marks Entry</h6>
                            
                            <?php foreach ($subjects as $subject): ?>
                                <div class="row align-items-center mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label mb-0"><?php echo $subject; ?></label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="input-group">
                                            <input type="number" name="marks[<?php echo $subject; ?>]" class="form-control" min="0" max="100" step="0.01" required>
                                            <span class="input-group-text bg-light text-secondary">/ 100</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <hr>
                            <div class="text-end">
                                <button type="submit" name="submit_marks" class="btn btn-primary px-4" <?php echo empty($students) ? 'disabled' : ''; ?>>
                                    Calculate & Save Results
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
