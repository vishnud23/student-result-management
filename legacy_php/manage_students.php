<?php
require_once 'config.php';
requireAdmin();

// Handle Delete Student
if (isset($_POST['delete_student'])) {
    $student_id = $_POST['student_id'];
    try {
        // Find user_id first
        $stmt = $pdo->prepare("SELECT user_id FROM students WHERE id = ?");
        $stmt->execute([$student_id]);
        $uid = $stmt->fetchColumn();

        if ($uid) {
            // Because of ON DELETE CASCADE, deleting user deletes student, marks, results
            $delStmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $delStmt->execute([$uid]);
            setAlert("Student deleted successfully.", "success");
        }
    } catch (PDOException $e) {
        setAlert("Error deleting student.", "danger");
    }
    header("Location: manage_students.php");
    exit;
}

// Handle Add Student
if (isset($_POST['add_student'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $roll_no = trim($_POST['roll_no']);
    $class = trim($_POST['class']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

    try {
        $pdo->beginTransaction();

        // 1. Create user
        $uStmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'student')");
        $uStmt->execute([$name, $email, $password]);
        $user_id = $pdo->lastInsertId();

        // 2. Create student
        $sStmt = $pdo->prepare("INSERT INTO students (user_id, name, roll_no, class) VALUES (?, ?, ?, ?)");
        $sStmt->execute([$user_id, $name, $roll_no, $class]);

        $pdo->commit();
        setAlert("Student added successfully.", "success");
    } catch (PDOException $e) {
        $pdo->rollBack();
        // Simple error handling for duplicate entries
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
             setAlert("Error: Email or Roll Number already exists.", "danger");
        } else {
             setAlert("Error adding student: " . $e->getMessage(), "danger");
        }
    }
    header("Location: manage_students.php");
    exit;
}

// Fetch all students (with optional search)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query = "SELECT s.*, u.email FROM students s JOIN users u ON s.user_id = u.id";
$params = [];

if ($search !== '') {
    $query .= " WHERE s.name LIKE ? OR s.roll_no LIKE ? OR s.class LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%"];
}
$query .= " ORDER BY s.id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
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
            <h5 class="mb-0">Manage Students</h5>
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
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Student List</h6>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                    <i class="fas fa-plus"></i> Add Student
                </button>
            </div>
            <div class="card-body">
                <form method="GET" class="mb-3 d-flex">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search by name, roll no, or class..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i></button>
                    <?php if ($search !== ''): ?>
                        <a href="manage_students.php" class="btn btn-outline-secondary ms-2">Clear</a>
                    <?php endif; ?>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Roll No</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Email (Login ID)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($students) > 0): ?>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($student['roll_no']); ?></td>
                                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                                        <td><?php echo htmlspecialchars($student['class']); ?></td>
                                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                                        <td>
                                            <form method="POST" class="d-inline delete-form">
                                                <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                                <button type="submit" name="delete_student" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" title="Delete Student">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No students found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="background-color: var(--card-bg-light); color: var(--text-color-light);">
      <div class="modal-header border-bottom-0">
        <h5 class="modal-title" id="addStudentModalLabel">Add New Student</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" onsubmit="showLoading()">
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Full Name</label>
                  <input type="text" name="name" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Roll Number</label>
                  <input type="text" name="roll_no" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Class / Grade</label>
                  <input type="text" name="class" class="form-control" required>
              </div>
              <hr class="text-secondary">
              <h6 class="text-muted mb-3">Login Credentials</h6>
              <div class="mb-3">
                  <label class="form-label">Email Address</label>
                  <input type="email" name="email" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Password</label>
                  <input type="password" name="password" class="form-control" required minlength="6">
              </div>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="add_student" class="btn btn-primary">Save Student</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
