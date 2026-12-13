<!-- includes/sidebar.php -->
<nav id="sidebar" class="fade-in">
    <div class="sidebar-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold"><i class="fas fa-chart-pie me-2" style="color: var(--primary-color);"></i> EduMetrics</h4>
    </div>

    <ul class="list-unstyled components">
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_students.php' ? 'active' : ''; ?>">
            <a href="manage_students.php"><i class="fas fa-users"></i> Manage P. Students</a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'enter_marks.php' ? 'active' : ''; ?>">
            <a href="enter_marks.php"><i class="fas fa-edit"></i> Enter Marks</a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'results.php' ? 'active' : ''; ?>">
            <a href="results.php"><i class="fas fa-file-alt"></i> View Results</a>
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
