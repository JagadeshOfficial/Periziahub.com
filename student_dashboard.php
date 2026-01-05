<?php
session_start();
include("config/db.php");

// Auth Check
if (!isset($_SESSION['email'])) {
    header('Location: job-post.php');
    exit();
}

$email = $_SESSION['email'];
$query = mysqli_query($conn, "SELECT * FROM jobseeker WHERE email='$email'");
$user = mysqli_fetch_assoc($query);

// Determine View
$view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';

// Fetch Dashboard Stats
$stats = [
    'applied' => 0,
    'shortlisted' => 0,
    'views' => 12
];
$app_query = mysqli_query($conn, "SELECT COUNT(*) as c FROM job_apply WHERE job_seeker = '$email'");
$stats['applied'] = mysqli_fetch_assoc($app_query)['c'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Periziahub</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Admin Premium Styles (Reused for Student) -->
    <link href="assets/admin/css/admin_premium.css" rel="stylesheet">
    <!-- Custom Student Overrides -->
    <link href="assets/css/profile_modern.css" rel="stylesheet">

    <style>
        /* Minimal fixes to ensure Admin CSS works */
        body {
            background-color: #0f172a;
            color: #f8fafc;
            font-family: 'Outfit', sans-serif;
        }

        /* Override main-content padding for fixed header layout */
        .main-content {
            padding-top: 100px !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            padding-bottom: 0 !important;
            margin-left: 260px !important;
            /* Match admin sidebar width */
        }

        /* Premium SweetAlert Styles */
        .swal2-popup.premium-swal {
            background: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(12px) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 16px !important;
            font-family: 'Outfit', sans-serif !important;
        }

        .swal2-title {
            color: #fff !important;
            font-size: 1.2rem !important;
        }

        .swal2-html-container {
            color: rgba(255, 255, 255, 0.7) !important;
            font-size: 0.9rem !important;
        }

        .swal2-confirm.premium-confirm {
            background: linear-gradient(135deg, #818cf8, #6366f1) !important;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3) !important;
            border-radius: 8px !important;
            font-size: 0.85rem !important;
            padding: 10px 30px !important;
            color: white !important;
            border: none !important;
        }

        .swal2-icon.swal2-success {
            border-color: #34d399 !important;
            color: #34d399 !important;
        }

        .swal2-icon.swal2-error {
            border-color: #f87171 !important;
            color: #f87171 !important;
        }
    </style>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function showAlert(type, message) {
            Swal.fire({
                icon: type,
                title: type === 'success' ? 'Success!' : 'Error!',
                text: message,
                customClass: {
                    popup: 'premium-swal',
                    confirmButton: 'premium-confirm',
                },
                buttonsStyling: false
            });
        }

        function showConfirm(title, message, callback) {
            Swal.fire({
                title: title,
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                customClass: {
                    popup: 'premium-swal',
                    confirmButton: 'premium-confirm bg-danger border-0 me-2',
                    cancelButton: 'btn btn-outline-light rounded-pill px-4 py-2'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    callback();
                }
            });
        }
    </script>
</head>

<body>
    <div class="container-fluid position-relative p-0">

        <!-- Sidebar -->
        <?php include('includes/student_sidebar.php'); ?>

        <!-- Content Start -->
        <div class="main-content <?php echo $view == 'profile' ? 'bg-dark' : ''; ?>">

            <!-- Navbar -->
            <?php include('includes/student_header.php'); ?>

            <!-- Dashboard View -->
            <?php if ($view == 'dashboard'): ?>
                <div class="container-fluid pt-4 px-4">
                    <div class="row g-4 mb-4">
                        <div class="col-12">
                            <h3 class="fw-bold text-white">Welcome back, <span
                                    class="text-primary"><?php echo $user['first_name']; ?></span>!</h3>
                            <p class="text-secondary">Here's what's happening with your job applications today.</p>
                        </div>
                    </div>

                    <!-- Stats Grid -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-icon icon-blue">
                                    <i class="fas fa-paper-plane"></i>
                                </div>
                                <div class="stats-number"><?php echo number_format($stats['applied']); ?></div>
                                <div class="stats-label">My Applications</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-icon icon-green">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="stats-number">0</div>
                                <div class="stats-label">Shortlisted</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-icon icon-purple">
                                    <i class="fas fa-eye"></i>
                                </div>
                                <div class="stats-number">24</div>
                                <div class="stats-label">Profile Views</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-icon icon-orange">
                                    <i class="fas fa-bookmark"></i>
                                </div>
                                <div class="stats-number">7</div>
                                <div class="stats-label">Saved Jobs</div>
                            </div>
                        </div>
                    </div>

                    <!-- Analytics & Actions Section -->
                    <div class="row g-2">
                        <!-- Analytics Chart -->
                        <div class="col-lg-8">
                            <div class="recent-activity h-100">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <p class="m-0 fw-bold extra-small" style="font-size: 10px;">Activity Analytics</p>
                                    <div class="badge bg-primary bg-opacity-10 text-primary px-1 py-0"
                                        style="font-size: 8px; letter-spacing: 0.3px;">LIVE</div>
                                </div>
                                <canvas id="engagementChart" style="max-height: 200px;"></canvas>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="col-lg-4">
                            <div class="recent-activity h-100">
                                <p class="mb-1 fw-bold extra-small" style="font-size: 10px;">Quick Actions</p>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <a href="all-jobs.php" class="action-btn">
                                            <i class="fas fa-search mb-2 d-block fa-lg text-primary"></i>
                                            <span class="small font-weight-bold">FIND JOBS</span>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="student_dashboard.php?view=profile" class="action-btn">
                                            <i class="fas fa-user-edit mb-2 d-block fa-lg text-purple"
                                                style="color:#a855f7"></i>
                                            <span class="small font-weight-bold">EDIT PROFILE</span>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="student_dashboard.php?view=applications" class="action-btn">
                                            <i class="fas fa-list-alt mb-2 d-block fa-lg text-green"
                                                style="color:#22c55e"></i>
                                            <span class="small font-weight-bold">MY APPS</span>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="logout.php" class="action-btn">
                                            <i class="fas fa-sign-out-alt mb-2 d-block fa-lg text-orange"
                                                style="color:#f97316"></i>
                                            <span class="small font-weight-bold">LOGOUT</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Applications Table -->
                    <div class="container-fluid pt-4 px-0 mt-4">
                        <div class="rounded-card p-4">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h5 class="mb-0 text-white fw-bold">Recent Applications</h5>
                                <a href="student_dashboard.php?view=applications"
                                    class="btn btn-sm btn-primary rounded-pill px-3">Show All</a>
                            </div>
                            <div class="table-responsive">
                                <table
                                    class="table text-start align-middle table-bordered table-hover mb-0 border-white border-opacity-10 text-white">
                                    <thead>
                                        <tr class="text-white bg-dark">
                                            <th scope="col" class="py-3 ps-3 border-0 rounded-start">Date</th>
                                            <th scope="col" class="py-3 border-0">Job Title</th>
                                            <th scope="col" class="py-3 border-0">Company</th>
                                            <th scope="col" class="py-3 border-0">Status</th>
                                            <th scope="col" class="py-3 pe-3 border-0 rounded-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody style="border-top: none;">
                                        <?php
                                        $apps = mysqli_query($conn, "
                                            SELECT job_apply.*, all_jobs.job_title, company.company as company_name 
                                            FROM job_apply 
                                            JOIN all_jobs ON job_apply.id_job = all_jobs.job_id 
                                            LEFT JOIN company ON all_jobs.customer_email = company.admin
                                            WHERE job_apply.job_seeker = '$email' 
                                            ORDER BY job_apply.id DESC LIMIT 5
                                        ");
                                        while ($row = mysqli_fetch_assoc($apps)) {
                                            echo "<tr>
                                                <td class='ps-3 text-white-50 border-bottom border-white border-opacity-10'>" . date('d M Y', strtotime($row['created_at'])) . "</td>
                                                <td class='fw-bold text-white border-bottom border-white border-opacity-10'>" . $row['job_title'] . "</td>
                                                <td class='text-primary border-bottom border-white border-opacity-10'>" . $row['company_name'] . "</td>
                                                <td class='border-bottom border-white border-opacity-10'><span class='badge bg-warning text-dark'>Pending</span></td>
                                                <td class='pe-3 border-bottom border-white border-opacity-10'><a class='btn btn-sm btn-outline-primary rounded-pill' href='job-single.php?id=" . $row['id_job'] . "'>View Details</a></td>
                                            </tr>";
                                        }
                                        if (mysqli_num_rows($apps) == 0) {
                                            echo "<tr><td colspan='5' class='text-center py-4 text-white-50 border-0'>No applications found. <a href='all-jobs.php' class='text-primary'>Start applying!</a></td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile View -->
            <?php elseif ($view == 'profile'): ?>
                <div class="container-fluid pt-4 px-4">
                    <div class="row">
                        <div class="col-12">
                            <div class="rounded-card p-4">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4 class="mb-0 text-white fw-bold">Manage Profile Reference</h4>
                                    <!-- Button Removed -->
                                </div>

                                <!-- Profile Tabs -->
                                <div class="w-100 overflow-auto">
                                    <ul class="nav nav-pills mb-4 gap-2 flex-nowrap" id="pills-tab" role="tablist"
                                        style="min-width: max-content;">
                                        <li class="nav-item">
                                            <button
                                                class="nav-link active rounded-pill border border-white border-opacity-10 px-4"
                                                onclick="loadTab('personal')">Personal Info</button>
                                        </li>
                                        <li class="nav-item">
                                            <button class="nav-link rounded-pill border border-white border-opacity-10 px-4"
                                                onclick="loadTab('education')">Education</button>
                                        </li>
                                        <li class="nav-item">
                                            <button class="nav-link rounded-pill border border-white border-opacity-10 px-4"
                                                onclick="loadTab('experience')">Experience</button>
                                        </li>
                                        <li class="nav-item">
                                            <button class="nav-link rounded-pill border border-white border-opacity-10 px-4"
                                                onclick="loadTab('projects')">Projects</button>
                                        </li>
                                        <li class="nav-item">
                                            <button class="nav-link rounded-pill border border-white border-opacity-10 px-4"
                                                onclick="loadTab('skills')">Skills</button>
                                        </li>
                                        <li class="nav-item">
                                            <button class="nav-link rounded-pill border border-white border-opacity-10 px-4"
                                                onclick="loadTab('social')">Social Links</button>
                                        </li>
                                        <li class="nav-item">
                                            <button class="nav-link rounded-pill border border-white border-opacity-10 px-4"
                                                onclick="loadTab('resume')">Resume/CV</button>
                                        </li>
                                    </ul>
                                </div>

                                <div id="tabContent">
                                    <!-- AJAX Content Loads Here -->
                                    <div class="text-center py-5">
                                        <i class="fas fa-spinner fa-spin fa-3x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Applications View -->
            <?php elseif ($view == 'applications'): ?>
                <div class="container-fluid pt-4 px-4">
                    <div class="p-4 rounded-4"
                        style="background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <h4 class="mb-1 text-white fw-bold" style="letter-spacing: -0.5px;">My Applications</h4>
                                <p class="text-white-50 small mb-0">Track and manage your job application status</p>
                            </div>
                            <a href="all-jobs.php" class="btn btn-primary rounded-pill px-4 shadow-lg"
                                style="background: linear-gradient(135deg, #6366f1, #4f46e5); border:none;">
                                <i class="fas fa-search me-2"></i>Find More Jobs
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table text-start align-middle mb-0 text-white"
                                style="border-collapse: separate; border-spacing: 0;">
                                <thead>
                                    <tr style="background: rgba(255,255,255,0.03);">
                                        <th scope="col"
                                            class="py-3 ps-4 border-0 rounded-start text-uppercase text-white-50"
                                            style="font-size: 0.75rem; letter-spacing: 1px;">Date</th>
                                        <th scope="col" class="py-3 border-0 text-uppercase text-white-50"
                                            style="font-size: 0.75rem; letter-spacing: 1px;">Job Title</th>
                                        <th scope="col" class="py-3 border-0 text-uppercase text-white-50"
                                            style="font-size: 0.75rem; letter-spacing: 1px;">Company</th>
                                        <th scope="col" class="py-3 border-0 text-uppercase text-white-50"
                                            style="font-size: 0.75rem; letter-spacing: 1px;">Status</th>
                                        <th scope="col"
                                            class="py-3 pe-4 border-0 rounded-end text-uppercase text-white-50 text-end"
                                            style="font-size: 0.75rem; letter-spacing: 1px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $apps = mysqli_query($conn, "
                                            SELECT job_apply.*, all_jobs.job_title, company.company as company_name 
                                            FROM job_apply 
                                            JOIN all_jobs ON job_apply.id_job = all_jobs.job_id 
                                            LEFT JOIN company ON all_jobs.customer_email = company.admin
                                            WHERE job_apply.job_seeker = '$email' 
                                            ORDER BY job_apply.id DESC
                                        ");

                                    if (mysqli_num_rows($apps) > 0) {
                                        while ($row = mysqli_fetch_assoc($apps)) {
                                            $compName = !empty($row['company_name']) ? $row['company_name'] : 'Confidential';

                                            // Status Logic
                                            $s = strtolower($row['status']);
                                            $statusBadge = '<span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2 fw-normal">Pending Review</span>';

                                            if (strpos($s, 'selected') !== false || strpos($s, 'approved') !== false)
                                                $statusBadge = '<span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 fw-normal">Selected</span>';
                                            if (strpos($s, 'rejected') !== false)
                                                $statusBadge = '<span class="badge rounded-pill bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2 fw-normal">Rejected</span>';

                                            echo "<tr style='transition: all 0.2s;' class='hover-bg-dark'>
                                                    <td class='py-3 ps-4 text-white-50 border-bottom border-white border-opacity-10'>" . date('M d, Y', strtotime($row['created_at'])) . "</td>
                                                    <td class='py-3 fw-bold text-white border-bottom border-white border-opacity-10'>" . $row['job_title'] . "</td>
                                                    <td class='py-3 text-white-50 border-bottom border-white border-opacity-10'>
                                                        <div class='d-flex align-items-center'>
                                                            <div class='rounded-circle bg-dark border border-secondary d-flex align-items-center justify-content-center me-2 text-white-50' style='width:32px; height:32px;'>
                                                                <i class='fas fa-building fa-xs'></i>
                                                            </div>
                                                            $compName
                                                        </div>
                                                    </td>
                                                    <td class='py-3 border-bottom border-white border-opacity-10'>$statusBadge</td>
                                                    <td class='py-3 pe-4 border-bottom border-white border-opacity-10 text-end'>
                                                        <a class='btn btn-sm btn-outline-light rounded-pill px-3 border-opacity-25' href='job-single.php?id=" . $row['id_job'] . "'>View Details</a>
                                                    </td>
                                                </tr>";
                                        }
                                    } else {
                                        echo "<tr>
                                                <td colspan='5' class='text-center py-5 border-0'>
                                                    <div class='d-flex flex-column align-items-center justify-content-center py-5'>
                                                        <div class='mb-4 p-4 rounded-circle bg-dark bg-opacity-50 border border-white border-opacity-10' style='width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;'>
                                                            <i class='fas fa-clipboard-list fa-3x text-white-50'></i>
                                                        </div>
                                                        <h5 class='text-white fw-bold'>No Applications Yet</h5>
                                                        <p class='text-white-50 mb-4' style='max-width: 300px;'>You haven't applied to any jobs yet. Start exploring opportunities to boost your career!</p>
                                                        <a href='all-jobs.php' class='btn btn-primary rounded-pill px-5 py-2 shadow-lg scale-hover' style='background: linear-gradient(135deg, #6366f1, #4f46e5); border:none;'>
                                                            Browse Opportunities
                                                        </a>
                                                    </div>
                                                </td>
                                              </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php elseif ($view == 'resume-builder'): ?>
                    <?php include 'views/resume_builder.php'; ?>
                <?php endif; ?>

                <!-- Footer -->
                <div class="container-fluid pt-4 px-4 mt-auto">
                    <div class="rounded-card p-4 text-center">
                        <p class="mb-0 text-secondary small">&copy; <?php echo date('Y'); ?> <a href="#"
                                class="text-primary text-decoration-none">PeriziaHub</a>. All Rights Reserved. Designed
                            for
                            Excellence.</p>
                    </div>
                </div>

                <br>
            </div>
            <!-- Content End -->
        </div>

        <!-- JavaScript Libraries -->
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            // Sidebar Toggler
            $('.sidebar-toggler').click(function () {
                $('.sidebar').toggleClass("open");
                $('.main-content').toggleClass("open");
                return false;
            });

            // Profile Tab Logic (Only runs if on profile view)
            <?php if ($view == 'profile'): ?>
                $(document).ready(function () {
                    loadTab('personal');

                    // Handle nav items active state
                    $('.nav-pills .nav-link').click(function () {
                        $('.nav-pills .nav-link').removeClass('active');
                        $(this).addClass('active');
                    });
                });

                function loadTab(tabName) {
                    $('#tabContent').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x text-primary"></i></div>');
                    $.ajax({
                        url: `views/profile/${tabName}.php`,
                        type: 'GET',
                        success: function (html) {
                            $('#tabContent').css('opacity', 0).html(html).animate({ opacity: 1 }, 400);

                            // Re-initialize scripts for new content
                            setTimeout(() => {
                                if (tabName === 'personal' && typeof loadPersonal === 'function') loadPersonal();
                                if (tabName === 'education' && typeof loadEducation === 'function') loadEducation();
                                if (tabName === 'experience' && typeof loadExperience === 'function') loadExperience();
                                if (tabName === 'projects' && typeof loadProjects === 'function') loadProjects();
                                if (tabName === 'skills' && typeof loadSkills === 'function') loadSkills();
                                if (tabName === 'social' && typeof loadSocial === 'function') loadSocial();
                                if (tabName === 'resume' && typeof loadResume === 'function') loadResume();
                            }, 50);
                        },
                        error: function () {
                            $('#tabContent').html('<div class="text-center py-5 text-danger">Failed to load content.</div>');
                        }
                    });
                }
            <?php endif; ?>
        </script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <?php
        if ($view == 'dashboard') {
            // Fetch Last 6 Months Application Data for Student
            $months = [];
            $counts = [];
            for ($i = 5; $i >= 0; $i--) {
                $month_name = date('M', strtotime("-$i months"));
                $month_num = date('m', strtotime("-$i months"));
                $year_num = date('Y', strtotime("-$i months"));

                $month_query = mysqli_query($conn, "SELECT COUNT(*) as c FROM job_apply WHERE job_seeker = '$email' AND MONTH(created_at) = '$month_num' AND YEAR(created_at) = '$year_num'");
                $month_data = mysqli_fetch_assoc($month_query);

                $months[] = $month_name;
                $counts[] = $month_data['c'];
            }
            $js_labels = json_encode($months);
            $js_data = json_encode($counts);
            ?>
            <script>
                const ctx = document.getElementById('engagementChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: <?php echo $js_labels; ?>,
                        datasets: [{
                            label: 'My Applications',
                            data: <?php echo $js_data; ?>,
                            borderColor: '#6366f1',
                            backgroundColor: 'rgba(99, 102, 241, 0.1)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#6366f1',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 6,
                            pointHoverRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(255, 255, 255, 0.05)' },
                                ticks: { color: '#94a3b8', font: { size: 11 }, stepSize: 1 }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#94a3b8', font: { size: 11 } }
                            }
                        }
                    }
                });
            </script>
        <?php } ?>
</body>

</html>