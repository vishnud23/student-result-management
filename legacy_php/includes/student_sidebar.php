<!-- includes/student_sidebar.php -->
<nav id="sidebar" class="fade-in">
    <div class="sidebar-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold"><i class="fas fa-chart-pie me-2" style="color: var(--primary-color);"></i> EduMetrics</h4>
    </div>

    <ul class="list-unstyled components">
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'student_dashboard.php' ? 'active' : ''; ?>">
            <a href="student_dashboard.php"><i class="fas fa-user"></i> My Profile</a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'student_result.php' ? 'active' : ''; ?>">
            <a href="student_result.php"><i class="fas fa-chart-bar"></i> My Result</a>
        </li>
    </ul>

    <ul class="list-unstyled CTAs mt-auto px-3">
        <li>
            <a href="logout.php" class="btn btn-danger w-100 text-white mt-5">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</nav>
