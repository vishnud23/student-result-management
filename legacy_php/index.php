<?php
require_once 'config.php';
// If already logged in, redirect to respective dashboard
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
    <title>EduMetrics | Portal Selection</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="login-body">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="col-md-7 col-lg-6">
            <div class="card glass-card p-5 fade-in text-center">
                <i class="fas fa-chart-pie fa-3x mb-3 text-white"></i>
                <h2 class="mb-4 fw-bold tracking-widest text-white">Welcome to EduMetrics</h2>
                <p class="text-white-50 mb-5">Please select your portal to continue.</p>

                <div class="row g-4">
                    <div class="col-6">
                        <a href="admin_login.php" class="btn btn-outline-light w-100 py-4" style="border-radius: 16px; transition: 0.3s; background: rgba(255,255,255,0.1);">
                            <i class="fas fa-user-shield fa-2x mb-2 d-block"></i>
                            <span class="fs-5 fw-bold">Admin Portal</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="student_login.php" class="btn btn-outline-light w-100 py-4" style="border-radius: 16px; transition: 0.3s; background: rgba(255,255,255,0.1);">
                            <i class="fas fa-user-graduate fa-2x mb-2 d-block"></i>
                            <span class="fs-5 fw-bold">Student Portal</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
