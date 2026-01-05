<?php
session_start();
include('config/db.php');

// Set the number of jobs per page
$jobs_per_page = 10;

// Check if 'page' is set in the URL, if not, default to page 1
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Calculate the offset for the SQL query
$offset = ($page - 1) * $jobs_per_page;

// Handle search functionality
$keyword = isset($_POST['key']) ? $_POST['key'] : (isset($_GET['key']) ? $_GET['key'] : '');  // Default to empty string if not set
$category = isset($_POST['category']) ? $_POST['category'] : (isset($_GET['category']) ? $_GET['category'] : '');  // Default to empty string if not set

// SQL query with search filter (if any search is applied)
$sql_condition = "WHERE 1"; // Default condition (if no search is applied)
if ($keyword) {
    $sql_condition .= " AND (keyword LIKE '%$keyword%')";
}
if ($category) {
    $sql_condition .= " AND category = '$category'";
}

// SQL query to fetch the jobs
$sql = mysqli_query($conn, "SELECT * FROM all_jobs LEFT JOIN company ON all_jobs.customer_email = company.admin $sql_condition LIMIT $offset, $jobs_per_page");

// Count total results for pagination based on search
$sql_count = mysqli_query($conn, "SELECT COUNT(*) as total_jobs FROM all_jobs LEFT JOIN company ON all_jobs.customer_email = company.admin $sql_condition");
$row_count = mysqli_fetch_assoc($sql_count);
$count = $row_count['total_jobs'];  // Total number of jobs found
$total_pages = ceil($count / $jobs_per_page);  // Total pages for pagination

?>
<?php

include("config/db.php");

// Check if the user is logged in
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    // Fetch user details from the database
    $query = mysqli_query($conn, "SELECT * FROM jobseeker WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    // Ensure the user exists in the database
    if (!$user) {
        die("Profile not found."); // Optional: Show an appropriate error message
    }

    // Set the path to the profile image
    $imagePath = 'uploads/' . $user['img'];
} else {
    // If not logged in, set a default public view
    $user = null; // No user data
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Periziahub</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:200,300,400,600,700,800,900" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">

    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">

    <link rel="stylesheet" href="assets/css/aos.css">

    <link rel="stylesheet" href="assets/css/ionicons.min.css">

    <link rel="stylesheet" href="assets/css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="assets/css/jquery.timepicker.css">


    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/icomoon.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/index.css">



</head>

<body>

    <!-- Navbar Section -->
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">Periziahub</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
                aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <!-- Left-aligned nav links -->
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item active"><a href="index.php" class="nav-link">Jobs</a></li>
                    <li class="nav-item"><a href="about.php" class="nav-link">Companies</a></li>
                    <li class="nav-item"><a href="blog.php" class="nav-link">Services</a></li>
                </ul>

                <!-- Right-aligned nav links -->
                <ul class="navbar-nav ml-auto user-nav">
                    <?php if (isset($_SESSION['email']) == true) { ?>
                        <li class="nav-item user-info">
                            <div class="user-dropdown">
                                <!-- Dropdown menu with profile image and email -->
                                <img src="<?php echo $imagePath; ?>"
                                    class="profile-image dropdown-toggle"
                                    type="button"
                                    data-toggle="dropdown"
                                    alt="Profile Picture"
                                    width="50"
                                    height="50">
                                <!-- Display email next to the profile icon -->
                                <span class="user-email ml-2"><?php echo $_SESSION['email']; ?></span>
                                <!-- Dropdown menu items -->
                                <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="my_profile.php" class="nav-link user-link">
                                            <i class="fas fa-user-circle"></i> My Profile
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="logout.php" class="nav-link logout-link">
                                            <i class="fas fa-sign-out-alt"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    <?php } else { ?>
                        <li class="nav-item login-link mr-md-2"><a href="job-post.php" class="nav-link">Login</a></li>
                        <li class="nav-item employee-login-link mr-md-2"><a href="new-post.php" class="nav-link">Employee Login</a></li>
                    <?php } ?>
                </ul>


            </div>
        </div>
        <!-- Resume Builder Button (Initially Hidden) -->
        <div class="resume-builder-container text-center" id="resume-builder-button" style="display: none;">
            <a href="resume-builder.php" class="btn btn-lg btn-outline-light resume-builder-btn">Resume Builder</a>
        </div>
    </nav>

    <div id="id_all_jobs">
        <section class="ftco-section bg-light">
            <div class="container">
                <div class="row justify-content-center mb-5 pb-3">
                    <div class="col-md-7 heading-section text-center ftco-animate">
                        <h2 class="mb-4"><span>Recent</span> Jobs</h2>
                    </div>
                </div>

                <?php
                // Fetch and display job posts based on search and pagination
                if ($count > 0) {
                    while ($row = mysqli_fetch_array($sql)) {
                ?>
                        <div class="col-md-12 ftco-animate">
                            <div class="job-post-item bg-white p-4 d-block d-md-flex align-items-center">
                                <div class="mb-4 mb-md-0 mr-5">
                                    <div class="job-post-item-header d-flex align-items-center">
                                        <h2 class="mr-3 text-black h3"><?php echo $row['job_title']; ?></h2>
                                        <div class="badge-wrap">
                                            <span class="bg-primary text-white badge py-2 px-3"><?php echo $row['city']; ?></span>
                                        </div>
                                    </div>
                                    <div class="job-post-item-body d-block d-md-flex">
                                        <div class="mr-3"><span class="icon-layers"></span> <a href="#"><?php echo $row['company']; ?></a></div>
                                        <div><span class="icon-my_location"></span> <span><?php echo $row['country']; ?>, <?php echo $row['state']; ?>, <?php echo $row['city']; ?></span></div>
                                    </div>
                                </div>
                                <div class="ml-auto d-flex">
                                    <?php if (isset($_SESSION['jobseeker_id']) && !empty($_SESSION['jobseeker_id'])) { ?>
                                        <a href="blog-single.php?id=<?php echo $row['job_id']; ?>" class="btn btn-primary py-2 mr-1">Apply Job</a>
                                    <?php } else { ?>
                                        <a href="#" class="btn btn-primary py-2 mr-1" onclick="loginAlert();">Apply Job</a>
                                    <?php } ?>
                                    <a href="#" class="btn btn-secondary rounded-circle btn-favorite d-flex align-items-center icon">
                                        <span class="icon-heart"></span>
                                    </a>
                                </div>
                            </div>
                        </div><!-- end -->
                         <script>
                            function loginAlert() {
                                alert("You must be logged in to apply for this job!");
                                window.location.href = "job-post.php"; // Redirect to login page
                            }
                        </script>
                <?php
                    }
                } else {
                    echo '<p>No jobs found for your search. Please try again.</p>';
                }
                ?>

                <!-- Pagination Links -->
                <div class="row mt-5">
                    <div class="col text-center">
                        <div class="block-27">
                            <ul>
                                <?php if ($page > 1) { ?>
                                    <li><a href="index.php?page=<?php echo $page - 1; ?>&key=<?php echo urlencode($keyword); ?>&category=<?php echo urlencode($category); ?>">&lt;</a></li>
                                <?php } ?>

                                <?php
                                // Display page numbers
                                for ($b = 1; $b <= $total_pages; $b++) {
                                    // Highlight the current page
                                    $active = ($b == $page) ? 'class="active"' : '';
                                ?>
                                    <li><a href="index.php?page=<?php echo $b; ?>&key=<?php echo urlencode($keyword); ?>&category=<?php echo urlencode($category); ?>" <?php echo $active; ?>><?php echo $b; ?></a></li>
                                <?php } ?>

                                <?php if ($page < $total_pages) { ?>
                                    <li><a href="index.php?page=<?php echo $page + 1; ?>&key=<?php echo urlencode($keyword); ?>&category=<?php echo urlencode($category); ?>">&gt;</a></li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>





    <footer class="ftco-footer ftco-bg-dark ftco-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">About</h2>
                        <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the
                            blind texts.</p>
                        <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-3">
                            <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
                            <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
                            <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Employers</h2>
                        <ul class="list-unstyled">
                            <li><a href="#" class="py-2 d-block">How it works</a></li>
                            <li><a href="#" class="py-2 d-block">Register</a></li>
                            <li><a href="#" class="py-2 d-block">Post a Job</a></li>
                            <li><a href="#" class="py-2 d-block">Advance Skill Search</a></li>
                            <li><a href="#" class="py-2 d-block">Recruiting Service</a></li>
                            <li><a href="#" class="py-2 d-block">Blog</a></li>
                            <li><a href="#" class="py-2 d-block">Faq</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4 ml-md-4">
                        <h2 class="ftco-heading-2">Workers</h2>
                        <ul class="list-unstyled">
                            <li><a href="#" class="py-2 d-block">How it works</a></li>
                            <li><a href="#" class="py-2 d-block">Register</a></li>
                            <li><a href="#" class="py-2 d-block">Post Your Skills</a></li>
                            <li><a href="#" class="py-2 d-block">Job Search</a></li>
                            <li><a href="#" class="py-2 d-block">Emploer Search</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Have a Questions?</h2>
                        <div class="block-23 mb-3">
                            <ul>
                                <li><span class="icon icon-map-marker"></span><span class="text">203 Fake St. Mountain View, San
                                        Francisco, California, USA</span></li>
                                <li><a href="#"><span class="icon icon-phone"></span><span class="text">+2 392 3929 210</span></a></li>
                                <li><a href="#"><span class="icon icon-envelope"></span><span
                                            class="text">info@yourdomain.com</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">

                    <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        Copyright &copy;
                        <script>
                            document.write(new Date().getFullYear());
                        </script> All rights reserved | This template is made with
                        <i class="icon-heart text-danger" aria-hidden="true"></i> by <a href="https://colorlib.com"
                            target="_blank">Colorlib</a>
                        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    </p>
                </div>
            </div>
        </div>
    </footer>



    <!-- loader -->
    <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10"
                stroke="#F96D00" />
        </svg></div>


    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/jquery-migrate-3.0.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.easing.1.3.js"></script>
    <script src="assets/js/jquery.waypoints.min.js"></script>
    <script src="assets/js/jquery.stellar.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/jquery.animateNumber.min.js"></script>
    <script src="assets/js/bootstrap-datepicker.js"></script>
    <script src="assets/js/jquery.timepicker.min.js"></script>
    <script src="assets/js/scrollax.min.js"></script>
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
    <script src="assets/js/google-map.js"></script>
    <script src="assets/js/main.js"></script>
    <!-- Bootstrap JS and Dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/assets/js/bootstrap.min.js"></script>


</body>

</html>

<script>
    // Check if the user is logged in by checking the session
    <?php if (isset($_SESSION['email']) && $_SESSION['email'] != '') { ?>
        document.getElementById('resume-builder-button').style.display = 'block';
    <?php } ?>
</script>
