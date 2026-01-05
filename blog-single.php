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
  <title>JobPortal - Free Bootstrap 4 Template by Colorlib</title>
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

  <?php
  include("config/db.php");
  $id = $_GET['id'];
  $query = mysqli_query($conn, "select * from all_jobs where job_id='$id'");
  while ($row = mysqli_fetch_array($query)) {
    $title = $row["job_title"];
    $des = $row["des"];
    $country = $row["country"];
    $state = $row["state"];
    $city = $row["city"];
    $id_job = $row["job_id"];
  }
  ?>

  <div class="hero-wrap js-fullheight" style="background-image: url('assets/images/bg_2.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
      <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" data-scrollax-parent="true">
        <div class="col-md-8 ftco-animate text-center text-md-left mb-5" data-scrollax=" properties: { translateY: '70%' }">
          <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-3"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-3"><a href="blog.html">Blog <i class="ion-ios-arrow-forward"></i></a></span> <span>Single</span></p>
          <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Blog Single</h1>
        </div>
      </div>
    </div>
  </div>

  <section class="ftco-section ftco-degree-bg">
    <div class="container">
      <div class="row">
        <div class="col-md-8 ftco-animate">
          <h2 class="mb-3">
            <td><?php echo $title; ?></td>
            <h5><?php echo $country; ?>,<?php echo $state; ?>,<?php echo $city; ?></h5>
          </h2>
          <p><?php echo $des; ?></p>
          <form action="actions/jobs/apply_job.php" id="JobPortal" style="border: 1px solid gray" method="post" enctype="multipart/form-data">
            <div style=" padding: 2%">
              <input type="hidden" name="job_seeker" value="<?php echo $_SESSION['email']; ?>" id="job_seeker">
              <input type="hidden" name="id_job" value="<?php echo $id_job; ?>" id="id_job">
              <div class="row">
                <div class="col-sm-6">
                  <label for="first_name">Enter Your First Name</label>
                  <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name..." required>
                </div>
                <div class="col-sm-6">
                  <label for="last_name">Enter Your Last Name</label>
                  <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name..." required>
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-sm-6">
                  <label for="dob">Enter Your Date Of Birth</label>
                  <input type="date" class="form-control" id="dob" name="dob" required>
                </div>
                <div class="col-sm-6">
                  <label for="resume">Choose Resume</label>
                  <input type="file" class="form-control" id="file" name="file" accept=".pdf,.doc,.docx" required>
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-sm-6">
                  <label for="number">Enter Your Contact Number </label>
                  <input type="number" class="form-control" id="number" name="number" required>
                </div>
                <div class="col-sm-6">
                  <label for="">Email</label>
                  <input type="text" class="form-control" value="<?php echo $_SESSION['email']; ?>" disabled>
                </div>
              </div>
              <div class="form-group mt-3">
                <input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">
              </div>
            </div>
          </form>






        </div>
      </div>
  </section> <!-- .section -->







  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
      <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
      <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00" />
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
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="assets/js/google-map.js"></script>
  <script src="assets/js/main.js"></script>
  <script>
    // Check if the user is logged in by checking the session
    <?php if (isset($_SESSION['email']) && $_SESSION['email'] != '') { ?>
      document.getElementById('resume-builder-button').style.display = 'block';
    <?php } ?>
  </script>

</body>

</html>
