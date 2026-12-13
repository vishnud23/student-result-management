<?php
session_start();

/* 
   FRONTEND PREVIEW MODE: Database connection mocked so the UI can run.
   Uncomment the block below and remove the Mock classes to restore the real database connection.
*/

/*
$db_host = 'localhost';
$db_user = 'root'; // Change if required
$db_pass = ''; // Change if required
$db_name = 'student_result_system';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database Connection failed: " . $e->getMessage());
}
*/

class MockPDO {
    public function query($sql) { return new MockPDOStatement(); }
    public function prepare($sql) { return new MockPDOStatement(); }
    public function lastInsertId() { return 1; }
    public function beginTransaction() {}
    public function commit() {}
    public function rollBack() {}
    public function setAttribute() {}
}

class MockPDOStatement {
    public function execute($params = null) { return true; }
    public function fetchColumn() { return rand(10, 50); }
    public function fetch() { return ['student_id'=>1, 'id'=>1, 'name'=>'Demo Student', 'email'=>'demo@student.com', 'password'=>'', 'role'=>'admin', 'roll_no'=>'10A', 'class'=>'10th Grade', 'total'=>420, 'percentage'=>84, 'grade'=>'A', 'created_at'=>date('Y-m-d')]; }
    public function fetchAll() { 
        return [
            ['student_id'=>1, 'id'=>1, 'name'=>'John Doe', 'email'=>'john@school.com', 'roll_no'=>'R101', 'class'=>'10th Grade', 'total'=>400, 'percentage'=>80, 'grade'=>'A', 'subject'=>'Mathematics', 'marks'=>85],
            ['student_id'=>2, 'id'=>2, 'name'=>'Jane Smith', 'email'=>'jane@school.com', 'roll_no'=>'R102', 'class'=>'10th Grade', 'total'=>200, 'percentage'=>40, 'grade'=>'Fail', 'subject'=>'Science', 'marks'=>40]
        ];
    }
}

$pdo = new MockPDO();

// Mock session assignment removed to allow login pages to display.
// The actual frontend preview login will occur in auth.php using Mock classes.

// Helper function to check admin access
function requireAdmin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: index.php');
        exit;
    }
}

// Helper function to check student access
function requireStudent() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
        header('Location: index.php');
        exit;
    }
}

// Reusable alert display function
function displayAlert() {
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'];
        $msg = $_SESSION['message'];
        echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>
                {$msg}
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

function setAlert($message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}
?>
