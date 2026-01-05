<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("config/db.php");

// Fetch common user data if logged in
$user = null;
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    $query = mysqli_query($conn, "SELECT * FROM jobseeker WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);
}
?>
<!-- Premium Header Shared Component -->
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/home_premium.css">

<nav class="navbar navbar-expand-lg navbar-dark glass-nav fixed-top py-3">
    <div class="container border-bottom-0">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <div class="logo-container-premium">
                <img src="assets/images/logo-premium.png" alt="Periziahub Logo" class="main-logo-img">
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a
                        class="nav-link px-3 <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>"
                        href="index.php">Explore Jobs</a></li>
                <li class="nav-item"><a
                        class="nav-link px-3 <?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : '' ?>"
                        href="about.php">How it Works</a></li>
                <li class="nav-item"><a
                        class="nav-link px-3 <?= basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : '' ?>"
                        href="blog.php">Insights</a></li>
                <li class="nav-item"><a
                        class="nav-link px-3 <?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>"
                        href="contact.php">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center">
                <?php if ($user): ?>
                    <div class="dropdown">
                        <button
                            class="btn btn-link text-white text-decoration-none dropdown-toggle d-flex align-items-center gap-2 border-0 bg-transparent"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="rounded-circle border border-2 border-primary d-flex align-items-center justify-content-center overflow-hidden"
                                style="width: 40px; height: 40px; background: #333;">
                                <?php if (!empty($user['img'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($user['img']); ?>" alt="Profile"
                                        style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <span
                                        class="text-white fw-bold"><?php echo strtoupper(substr($user['first_name'] ?? 'U', 0, 1)); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="d-none d-lg-block text-start">
                                <div class="fw-bold small lh-1"><?php echo htmlspecialchars($user['first_name']); ?></div>
                                <small class="text-white-50" style="font-size: 0.7rem;">Student</small>
                            </div>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow-lg border-0 mt-2 p-2"
                            style="background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(10px); min-width: 200px;">
                            <li class="px-3 py-2 border-bottom border-white border-opacity-10 mb-2">
                                <div class="fw-bold text-white">
                                    <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                </div>
                                <div class="text-white-50 small text-truncate">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </div>
                            </li>
                            <li><a class="dropdown-item rounded py-2 mb-1" href="student_dashboard.php"><i
                                        class="fas fa-tachometer-alt me-2 text-primary"></i> Dashboard</a></li>
                            <li><a class="dropdown-item rounded py-2 mb-1" href="student_dashboard.php?view=profile"><i
                                        class="fas fa-user-circle me-2 text-info"></i> My Profile</a></li>
                            <li><a class="dropdown-item rounded py-2 mb-1" href="student_dashboard.php?view=applications"><i
                                        class="fas fa-briefcase me-2 text-warning"></i> My Applications</a></li>
                            <li>
                                <hr class="dropdown-divider border-white border-opacity-10 my-2">
                            </li>
                            <li><a class="dropdown-item rounded py-2 text-danger hover-bg-danger-soft" href="logout.php"><i
                                        class="fas fa-sign-out-alt me-2"></i> Sign Out</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="job-post.php" class="btn btn-outline-light px-4 rounded-pill me-2">Login</a>
                    <a href="sign_up.php" class="btn btn-primary px-4 rounded-pill">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<div style="margin-top: 100px;"></div> <!-- Spacer for fixed nav -->