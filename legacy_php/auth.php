<?php
require_once 'config.php';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $login_type = $_POST['login_type'] ?? 'student'; // 'admin' or 'student'

    if (empty($email) || empty($password)) {
        setAlert('Please enter email and password.', 'danger');
        header("Location: {$login_type}_login.php");
        exit;
    }

    // FRONTEND PREVIEW MODE MOCK:
    if ($pdo instanceof MockPDO) {
        $_SESSION['user_id'] = 1;
        $_SESSION['name'] = ($login_type === 'admin') ? 'Demo Admin' : 'Demo Student';
        $_SESSION['role'] = $login_type;
        
        if ($login_type === 'admin') {
            header('Location: dashboard.php');
        } else {
            header('Location: student_dashboard.php');
        }
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['role'] !== $login_type) {
                setAlert('Error: You are not authorized for this portal.', 'danger');
                header("Location: {$login_type}_login.php");
                exit;
            }

            // Valid login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: dashboard.php');
            } else {
                header('Location: student_dashboard.php');
            }
            exit;
        } else {
            // Invalid login
            setAlert('Invalid email or password.', 'danger');
            header("Location: {$login_type}_login.php");
            exit;
        }

    } catch (PDOException $e) {
        setAlert('An error occurred during login. Please try again.', 'danger');
        header("Location: {$login_type}_login.php");
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>
