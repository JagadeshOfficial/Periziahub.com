<?php
session_start();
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

    // Check if the user has a profile image
    $imagePath = isset($user['img']) && !empty($user['img']) ? 'uploads/' . $user['img'] : 'default-image.jpg'; // Set default image if 'img' is not available
} else {
    // If not logged in, set a default public view
    $user = null; // No user data
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:200,300,400,600,700,800,900" rel="stylesheet">


    <title>Profile Update</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/assets/css/bootstrap.min.css">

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

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        .card {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
            overflow: hidden;
        }

        .card-body {
            padding: 2rem;
        }

        .rounded-circle {
            width: 150px;
            height: 150px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .rounded-circle:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        }

        .btn-success {
            background: linear-gradient(to right, #00c6ff, #0072ff);
            border: none;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .btn-success:hover {
            background: linear-gradient(to right, #0072ff, #00c6ff);
            transform: translateY(-2px);
        }

        .form-control {
            border: 2px solid #ddd;
            border-radius: 8px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus {
            border-color: #0072ff;
            box-shadow: 0 0 8px rgba(0, 114, 255, 0.2);
        }

        label {
            font-weight: bold;
        }

        form {
            animation: fadeInUp 1.2s;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            /* Ensures the image fills the circle */
            border-radius: 50%;
            /* Makes the image a perfect circle */
        }
    </style>
</head>

<body>

    <!-- Navbar Section -->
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
                    <li class="nav-item "><a href="index.php" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="about.php" class="nav-link">About</a></li>
                    <li class="nav-item"><a href="blog.php" class="nav-link">Blog</a></li>
                    <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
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
                                <span class="user-email nav-bar brand ml-2"><?php echo $_SESSION['email']; ?></span>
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
    <!-- END nav -->

    <div class="hero-wrap js-fullheight" style="background-image: url('assets/images/bg_2.jpg');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" data-scrollax-parent="true">
                <div class="col-md-8 ftco-animate text-center text-md-left mb-5" data-scrollax=" properties: { translateY: '70%' }">
                    <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-3"><a href="index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Profile</span></p>
                    <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">My Profile</h1>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Check if the user is logged in by checking the session
        <?php if (isset($_SESSION['email']) && $_SESSION['email'] != '') { ?>
            document.getElementById('resume-builder-button').style.display = 'block';
        <?php } ?>
    </script>
