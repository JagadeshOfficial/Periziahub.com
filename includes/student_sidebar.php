<div class="sidebar">
    <nav class="navbar bg-transparent navbar-dark">

        <div class="d-flex align-items-center ms-4 mb-4">


        </div>
        <div class="navbar-nav w-100">
            <a href="student_dashboard.php"
                class="nav-item nav-link <?php echo (!isset($_GET['view']) || $_GET['view'] == 'dashboard') ? 'active' : ''; ?>"><i
                    class="fa fa-tachometer-alt"></i>Dashboard</a>
            <a href="student_dashboard.php?view=profile"
                class="nav-item nav-link <?php echo (isset($_GET['view']) && $_GET['view'] == 'profile') ? 'active' : ''; ?>"><i
                    class="fa fa-user-edit"></i>My Profile</a>
            <a href="student_dashboard.php?view=applications"
                class="nav-item nav-link <?php echo (isset($_GET['view']) && $_GET['view'] == 'applications') ? 'active' : ''; ?>"><i
                    class="fa fa-briefcase"></i>My Applications</a>
            <a href="student_dashboard.php?view=resume-builder"
                class="nav-item nav-link <?php echo (isset($_GET['view']) && $_GET['view'] == 'resume-builder') ? 'active' : ''; ?>"><i
                    class="fas fa-magic"></i>AI Resume Builder</a>
            <a href="all-jobs.php" class="nav-item nav-link"><i class="fa fa-search"></i>Browse Jobs</a>
            <a href="logout.php" class="nav-item nav-link text-danger"><i class="fa fa-sign-out-alt"></i>Sign Out</a>
        </div>
    </nav>
</div>