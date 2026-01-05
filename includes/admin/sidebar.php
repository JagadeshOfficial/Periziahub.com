<?php
$query = mysqli_query($conn, "select * from admin_login where admin_email='{$_SESSION['admin_email']}' and admin_type='1'");
$isAdmin = mysqli_num_rows($query) > 0;
?>

<div class="sidebar d-none d-md-block">
    <div class="sidebar-sticky">
        <div class="text-muted small fw-bold text-uppercase mb-3 ps-3" style="letter-spacing: 1px;">Main
        </div>

        <ul class="nav flex-column mb-4">
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : '' ?>"
                    href="admin_dashboard.php">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>

        <!-- ✅ STUDENT / JOBSEEKER SECTION -->
        <div class="text-muted small fw-bold text-uppercase mb-3 ps-3" style="letter-spacing: 1px;">Student Management
        </div>
        <ul class="nav flex-column mb-4">
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'students.php' ? 'active' : '' ?>"
                    href="students.php">
                    <i class="fas fa-user-graduate"></i>
                    <span>Students</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'applied_jobs.php' ? 'active' : '' ?>"
                    href="applied_jobs.php">
                    <i class="fas fa-file-signature"></i>
                    <span>Job Applications</span>
                </a>
            </li>
        </ul>

        <!-- ✅ ADMIN MANAGEMENT SECTION -->
        <div class="text-muted small fw-bold text-uppercase mb-3 ps-3" style="letter-spacing: 1px;">Admin Management
        </div>
        <ul class="nav flex-column mb-4">
            <?php if ($isAdmin): ?>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : '' ?>"
                        href="customers.php">
                        <i class="fas fa-user-shield"></i>
                        <span>Admins</span>
                    </a>
                </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'Job_create.php' ? 'active' : '' ?>"
                    href="Job_create.php">
                    <i class="fas fa-briefcase"></i>
                    <span>Jobs</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'create_company.php' ? 'active' : '' ?>"
                    href="create_company.php">
                    <i class="fas fa-building-circle-check"></i>
                    <span>Companies</span>
                </a>
            </li>
        </ul>

        <div class="text-muted small fw-bold text-uppercase mb-3 ps-3" style="letter-spacing: 1px;">Settings
        </div>
        <ul class="nav flex-column mb-4">
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'category.php' ? 'active' : '' ?>"
                    href="category.php">
                    <i class="fas fa-layer-group"></i>
                    <span>Job Categories</span>
                </a>
            </li>
        </ul>


    </div>
</div>

<div class="main-content">