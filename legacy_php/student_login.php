<?php
require_once 'config.php';
// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: dashboard.php');
        exit;
    } else {
        header('Location: student_dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduMetrics | Student Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="login-body">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="col-md-5 col-lg-4">
            <div class="card glass-card p-4 fade-in">
                <a href="index.php" class="text-white text-decoration-none mb-3 d-inline-block"><i class="fas fa-arrow-left"></i> Back</a>
                <div class="text-center mb-4">
                    <h2><i class="fas fa-user-graduate"></i></h2>
                    <h4 class="mb-0 fw-bold tracking-widest">Student Login</h4>
                </div>

                <?php displayAlert(); ?>

                <form action="auth.php" method="POST">
                    <input type="hidden" name="login_type" value="student">
                    <div class="mb-3">
                        <label for="email" class="form-label text-white">Student Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-white border-end-0"><i class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control bg-transparent text-white border-start-0" name="email" required placeholder="student@school.com">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="form-label text-white">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-white border-end-0"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control bg-transparent text-white border-start-0" name="password" required placeholder="********">
                        </div>
                    </div>

                    <button type="submit" name="login" class="btn btn-primary w-100 mb-3" style="border-radius: 20px; font-weight: bold; background-color: var(--success-color); border-color: var(--success-color);">
                        Login <i class="fas fa-sign-in-alt ms-1"></i>
                    </button>
                    <div class="text-center">
                        <small class="text-white-50">Log in to view your detailed academic results.</small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
