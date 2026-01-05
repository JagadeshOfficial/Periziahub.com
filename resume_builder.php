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

    // Store jobseeker_id in the session
    $_SESSION['jobseeker_id'] = $user['id']; // Assuming 'id' is the primary key in the 'jobseeker' table

    // Retrieve jobseeker_id from session
    $jobseeker_id = $_SESSION['jobseeker_id'];

    // Check if the user has a profile image
    $imagePath = isset($user['img']) && !empty($user['img']) ? 'uploads/' . $user['img'] : 'default-image.jpg';
} else {
    // If not logged in, set a default public view
    $user = null; // No user data
    $jobseeker_id = null; // No jobseeker ID
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Templates</title>
    <!-- Customized Bootstrap Stylesheet -->
    <!-- Favicon -->
    <link href="assets/images/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/assets/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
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

    <!-- Template Stylesheet -->
    <link href="assets/css/resume1.css" rel="stylesheet">
    <link href="assets/css/resume2.css" rel="stylesheet">
    <link href="assets/css/resume3.css" rel="stylesheet">
    <link href="assets/css/resume4.css" rel="stylesheet">
    <link href="assets/css/resume5.css" rel="stylesheet">
    <link href="assets/css/resume6.css" rel="stylesheet">
    <link href="assets/css/resume7.css" rel="stylesheet">
    <link href="assets/css/resume8.css" rel="stylesheet">
    <link href="assets/css/resume9.css" rel="stylesheet">
    <link href="assets/css/resume10.css" rel="stylesheet">



    <style>
        .container1 {

            align-items: center;
            padding: 190px;
        }

        .resume-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;

        }

        .resume-list button {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            border: none;
            padding: 12px 18px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;

        }

        .resume-list button:hover {
            background: linear-gradient(45deg, #0056b3, #004494);
            transform: scale(1.05);
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }

        .resume-list button:active {
            transform: scale(0.95);
        }



        .resume-display {
            width: 100%;
            max-width: 1000px;
            border: 1px solid #ccc;
            padding: 0px;
            margin: 75px;
            border-radius: 10px;
            background-color: #f9f9f9;
            display: none;
        }

        h1,
        .h1 {
            font-size: 1.5rem;
        }

        .resume-display {
            display: none;
        }

        /* Initially hide resume */
        .resume-container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
        }

        .left-section,
        .right-section {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }

        .skills .skill-bar span {
            display: block;
            height: 10px;
            background: #007bff;
        }
    </style>
    <style>
        .d-none {
            display: none !important;
        }

        .skills-9 {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .skill-9 {
            width: 100%;
        }

        .skill-9 p {
            margin: 0 0 5px;
            font-weight: bold;
        }

        .bar-9 {
            width: 100%;
            height: 10px;
            background: #e0e0e0;
            border-radius: 5px;
            position: relative;
            overflow: hidden;
        }

        .bar-9 span {
            display: block;
            height: 100%;
            background: #4CAF50;
            /* Green color for progress */
            width: 0;
            /* Default width, will be updated dynamically */
            transition: width 0.5s ease-in-out;
        }

        /* Define skill levels */
        .beginner-9 {
            width: 30%;
        }

        .intermediate-9 {
            width: 60%;
        }

        .advanced-9 {
            width: 90%;
        }
    </style>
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
            <a href="resume_builder.php" class="btn btn-lg btn-outline-light resume-builder-btn">Resume Builder</a>
        </div>
    </nav>



    <div class="container1">
        <div class="resume-list">
            <button onclick="showResume('resume1')">Resume Template 1</button>
            <button onclick="showResume('resume2')">Resume Template 2</button>
            <button onclick="showResume('resume3')">Resume Template 3</button>
            <button onclick="showResume('resume4')">Resume Template 4</button>
            <button onclick="showResume('resume5')">Resume Template 5</button><br>
            <button onclick="showResume('resume6')">Resume Template 6</button>
            <button onclick="showResume('resume7')">Resume Template 7</button>
            <button onclick="showResume('resume8')">Resume Template 8</button>
            <button onclick="showResume('resume9')">Resume Template 9</button>
            <button onclick="showResume('resume10')">Resume Template 10</button>


        </div>
        <?php
        // Database connection
        $host = "localhost";
        $user = "root";
        $password = "Sivani@123";
        $database = "periziahub"; // Change if your database name is different

        $conn = new mysqli($host, $user, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

      // Ensure the user is logged in and jobseeker_id is set
        if (!isset($_SESSION['jobseeker_id'])) {
            die("User not logged in!"); // Redirect to login page if needed
        }

        // Fetch jobseeker_id dynamically from session
        $jobseeker_id = $_SESSION['jobseeker_id'];

        // Fetch jobseeker details
        $sql = "SELECT * FROM jobseeker WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $jobseeker = $result->fetch_assoc();

        if (!$jobseeker) {
            echo "User not found!";
            exit;
        }

        // Fetch education details
        $sql = "SELECT * FROM jobseeker_education WHERE jobseeker_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $education = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Fetch experience details
        $sql = "SELECT * FROM jobseeker_experience WHERE jobseeker_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $experience = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Fetch skills
        $sql = "SELECT * FROM jobseeker_skills WHERE jobseeker_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $skills = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();
        $conn->close();
        ?>


        <div class="resume-display" id="resume1">
            <div class="resume-container">
                <div class="left-section">
                    <h2>About Me</h2>
                    <p><?= htmlspecialchars($jobseeker['address'] ?? 'Not provided'); ?></p>

                    <h2>Contact</h2>
                    <div class="contact">
                        <p>Email: <a href="mailto:<?= htmlspecialchars($jobseeker['email']); ?>"><?= htmlspecialchars($jobseeker['email']); ?></a></p>
                        <p>Phone: <a href="tel:<?= htmlspecialchars($jobseeker['mobile_number']); ?>"><?= htmlspecialchars($jobseeker['mobile_number']); ?></a></p>
                        <p>Location: <?= htmlspecialchars($jobseeker['address'] ?? 'Not provided'); ?></p>
                    </div>

                    <h2>Education</h2>
                    <div class="education">
                        <?php foreach ($education as $edu) : ?>
                            <p><?= htmlspecialchars($edu['institution']); ?></p>
                            <p><?= htmlspecialchars($edu['education_level']); ?> - <?= date('Y', strtotime($edu['end_date'])); ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="right-section">
                    <h1><?= htmlspecialchars($jobseeker['first_name'] . " " . $jobseeker['last_name']); ?></h1>
                    <h3><?= htmlspecialchars($jobseeker['inter_grade'] === 'fresher' ? 'Fresher' : ''); ?></h3>

                    <h2>Experience</h2>
                    <?php foreach ($experience as $exp) : ?>
                        <p><strong><?= htmlspecialchars($exp['job_title']); ?></strong> (<?= date('Y', strtotime($exp['start_date'])); ?> - <?= date('Y', strtotime($exp['end_date'] ?? 'Present')); ?>)</p>
                        <p><?= htmlspecialchars($exp['job_description']); ?></p>
                    <?php endforeach; ?>

                    <h2>Skills</h2>
                    <div class="skills">
                        <?php foreach ($skills as $skill) : ?>
                            <div class="skill">
                                <div class="skill-label"><?= htmlspecialchars($skill['skill_name']); ?></div>
                                <div class="skill-bar"><span style="width: <?= ($skill['skill_level'] === 'beginner' ? '40%' : ($skill['skill_level'] === 'intermediate' ? '70%' : '90%')); ?>;"></span></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function showResume() {
                document.getElementById("resume1").style.display = "block";
            }
        </script>





        <?php
        // Database Connection$host = "localhost";
        // $username = "root";
        //$password = "1234";
        //$database = "periziahub";
        // Database connection
        $host = "localhost";
        $user = "root";
        $password = "Sivani@123";
        $database = "periziahub"; // Change if needed

        $conn = new mysqli($host, $user, $password, $database);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Ensure the user is logged in and jobseeker_id is set
        if (!isset($_SESSION['jobseeker_id'])) {
            die("User not logged in!"); // Redirect to login page if needed
        }

        // Fetch jobseeker_id dynamically from session
        $jobseeker_id = $_SESSION['jobseeker_id'];
        // Fetch Jobseeker Details
        $sql = "SELECT * FROM jobseeker WHERE id = $jobseeker_id";
        $result = $conn->query($sql);
        $jobseeker = $result->fetch_assoc();

        // Fetch Education
        $sql = "SELECT * FROM jobseeker_education WHERE jobseeker_id = $jobseeker_id";
        $education_result = $conn->query($sql);

        // Fetch Work Experience
        $sql = "SELECT * FROM jobseeker_experience WHERE jobseeker_id = $jobseeker_id";
        $work_result = $conn->query($sql);

        // Fetch Skills
        $sql = "SELECT * FROM jobseeker_skills WHERE jobseeker_id = $jobseeker_id";
        $skills_result = $conn->query($sql);

        // Fetch Certifications
        $sql = "SELECT * FROM jobseeker_certificates WHERE jobseeker_id = $jobseeker_id";
        $certifications_result = $conn->query($sql);

        ?>

        <div class="resume-display" id="resume2">
            <div class="resume-2">
                <div class="left-column-2">
                    <div class="profile-picture-2">
                        <img src="<?php echo (!empty($jobseeker['img']) && file_exists('uploads/' . $jobseeker['img'])) ? 'uploads/' . $jobseeker['img'] : 'uploads/default.jpg'; ?>"
                            alt="<?php echo htmlspecialchars($jobseeker['first_name']); ?>">
                    </div>
                    <h1><?php echo $jobseeker['first_name']; ?> <span><?php echo $jobseeker['last_name']; ?></span></h1>
                    <p class="designation-2"><?php echo ucfirst($jobseeker['inter_grade']); ?></p>
                    <div class="contact-2">
                        <h2>Contact</h2>
                        <ul>
                            <li>📞 <?php echo $jobseeker['mobile_number']; ?></li>
                            <li>✉️ <?php echo $jobseeker['email']; ?></li>
                            <li>📍 <?php echo $jobseeker['address']; ?></li>
                        </ul>
                    </div>
                </div>

                <div class="right-column-2">
                    <div class="education-2">
                        <h2>Education</h2>
                        <?php while ($edu = $education_result->fetch_assoc()) { ?>
                            <p><strong><?php echo ucfirst($edu['education_level']); ?> (<?php echo $edu['start_date'] . " - " . ($edu['end_date'] ?: 'Present'); ?>)</strong><br>
                                <?php echo $edu['institution']; ?> - <?php echo $edu['specialization']; ?></p>
                        <?php } ?>
                    </div>

                    <div class="work-experience-2">
                        <h2>Work Experience</h2>
                        <?php while ($work = $work_result->fetch_assoc()) { ?>
                            <p><strong><?php echo $work['job_title']; ?> (<?php echo $work['start_date'] . " - " . ($work['end_date'] ?: 'Present'); ?>)</strong><br>
                                <?php echo $work['company_name']; ?></p>
                            <p><?php echo $work['job_description']; ?></p>
                        <?php } ?>
                    </div>

                    <div class="key-skills-2">
                        <h2>Key Skills</h2>
                        <ul>
                            <?php while ($skill = $skills_result->fetch_assoc()) { ?>
                                <li><?php echo $skill['skill_name']; ?> (<?php echo ucfirst($skill['skill_level']); ?>)</li>
                            <?php } ?>
                        </ul>
                    </div>

                    <div class="certifications-2">
                        <h2>Certifications</h2>
                        <?php while ($cert = $certifications_result->fetch_assoc()) { ?>
                            <p><strong><?php echo $cert['certificate_name']; ?></strong><br>
                                Issued by: <?php echo $cert['issuing_organization']; ?> (<?php echo $cert['issue_date']; ?>)</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <?php $conn->close(); ?>


        <script>
            // Function to toggle visibility of sections
            function toggleSection(id) {
                const section = document.getElementById(id);
                section.classList.toggle('hidden');
            }
        </script>
        <?php
        // Database connection
        $host = "localhost";
        $user = "root";
        $password = "Sivani@123";
        $database = "periziahub"; // Replace with your actual DB name

        // Create connection
        $conn = new mysqli($host, $user, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Ensure the user is logged in and jobseeker_id is set
        if (!isset($_SESSION['jobseeker_id'])) {
            die("User not logged in!"); // Redirect to login page if needed
        }

        // Fetch jobseeker_id dynamically from session
        $jobseeker_id = $_SESSION['jobseeker_id'];
        $jobseeker_query = "SELECT * FROM jobseeker WHERE id = $jobseeker_id";
        $jobseeker_result = $conn->query($jobseeker_query);
        $jobseeker = $jobseeker_result->fetch_assoc();

        // Get experience details
        $experience_query = "SELECT * FROM jobseeker_experience WHERE jobseeker_id = $jobseeker_id";
        $experience_result = $conn->query($experience_query);

        // Get education details
        $education_query = "SELECT * FROM jobseeker_education WHERE jobseeker_id = $jobseeker_id";
        $education_result = $conn->query($education_query);

        // Get skills
        $skills_query = "SELECT * FROM jobseeker_skills WHERE jobseeker_id = $jobseeker_id";
        $skills_result = $conn->query($skills_query);

        ?>

        <div class="resume-display" id="resume3">
            <div class="resume-container">
                <div class="right-section-3">
                    <div class="resume-container-3">
                        <div class="left-section-3">
                            <h1><?= $jobseeker['first_name'] . " " . $jobseeker['last_name']; ?></h1>
                            <h2><?= ucfirst($jobseeker['inter_grade']); ?></h2>

                            <div class="profile-3">
                                <h3>Profile</h3>
                                <p><?= $jobseeker['address'] ?? 'No Address Provided'; ?></p>
                            </div>

                            <div class="contact-3">
                                <h3>Contact</h3>
                                <ul>
                                    <li>📍 <?= $jobseeker['address'] ?? 'N/A'; ?></li>
                                    <li>✉️ <?= $jobseeker['email']; ?></li>
                                    <li>📞 <?= $jobseeker['mobile_number']; ?></li>
                                </ul>
                            </div>
                        </div>

                        <div class="right-section-3">
                            <div class="section experience-3">
                                <h3>Experience</h3>
                                <?php while ($experience = $experience_result->fetch_assoc()) { ?>
                                    <div class="experience-item-3">
                                        <strong><?= $experience['job_title']; ?></strong> - <?= $experience['company_name']; ?> (<?= $experience['start_date']; ?> - <?= $experience['end_date'] ?: 'Present'; ?>)
                                        <p><?= $experience['job_description']; ?></p>
                                    </div>
                                <?php } ?>
                            </div>

                            <div class="section education-3">
                                <h3>Education</h3>
                                <?php while ($education = $education_result->fetch_assoc()) { ?>
                                    <div class="education-item-3">
                                        <strong><?= ucfirst($education['education_level']); ?></strong> - <?= $education['institution']; ?> (<?= $education['start_date']; ?> - <?= $education['end_date'] ?: 'Present'; ?>)
                                    </div>
                                <?php } ?>
                            </div>

                            <div class="section skills-3">
                                <h3>Skills</h3>
                                <?php while ($skill = $skills_result->fetch_assoc()) { ?>
                                    <div class="skills-bar-3">
                                        <div class="label-3"><?= $skill['skill_name']; ?></div>
                                        <div class="bar-3">
                                            <span style="width: <?= ($skill['skill_level'] == 'beginner') ? '40%' : (($skill['skill_level'] == 'intermediate') ? '70%' : '90%'); ?>;"></span>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php $conn->close(); ?>

        <?php
        include('config/db.php'); // Ensure this file contains your database connection

       // Ensure the user is logged in and jobseeker_id is set
        if (!isset($_SESSION['jobseeker_id'])) {
            die("User not logged in!"); // Redirect to login page if needed
        }

        // Fetch jobseeker_id dynamically from session
        $jobseeker_id = $_SESSION['jobseeker_id'];
        // Fetch jobseeker details
        $query = "SELECT * FROM jobseeker WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $jobseeker = $result->fetch_assoc();

        // Fetch education details
        $query = "SELECT * FROM jobseeker_education WHERE jobseeker_id = ? ORDER BY start_date DESC";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $education_result = $stmt->get_result();

        // Fetch experience details
        $query = "SELECT * FROM jobseeker_experience WHERE jobseeker_id = ? ORDER BY start_date DESC";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $experience_result = $stmt->get_result();

        // Fetch skills details
        $query = "SELECT * FROM jobseeker_skills WHERE jobseeker_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $skills_result = $stmt->get_result();

        $stmt->close();
        $conn->close();
        ?>


        <div class="resume-display" id="resume4">
            <div class="resume-container-4">
                <!-- Header Section -->
                <div class="header-4">
                    <img src="<?php echo !empty($jobseeker['img']) ? 'uploads/' . $jobseeker['img'] : 'https://via.placeholder.com/120'; ?>" alt="Profile Picture">

                    <div>
                        <h1><?php echo htmlspecialchars($jobseeker['first_name'] . ' ' . $jobseeker['last_name']); ?></h1>
                        <h2><?php echo htmlspecialchars($jobseeker['inter_grade'] == 'fresher' ? 'Fresher' : 'Experienced Professional'); ?></h2>
                    </div>
                </div>

                <!-- Education Section -->
                <div class="section-4">
                    <h3>Education</h3>
                    <?php while ($edu = $education_result->fetch_assoc()) { ?>
                        <p><strong><?php echo $edu['start_date'] . ' - ' . ($edu['end_date'] ? $edu['end_date'] : 'Present'); ?></strong> - <?php echo htmlspecialchars($edu['institution']); ?></p>
                        <p><?php echo htmlspecialchars($edu['education_level'] . ' in ' . $edu['specialization']); ?></p>
                    <?php } ?>
                </div>

                <!-- Experience Section -->
                <div class="section-4">
                    <h3>Experience</h3>
                    <?php while ($exp = $experience_result->fetch_assoc()) { ?>
                        <p><strong><?php echo $exp['start_date'] . ' - ' . ($exp['end_date'] ? $exp['end_date'] : 'Present'); ?></strong> - <?php echo htmlspecialchars($exp['company_name']); ?></p>
                        <p><?php echo htmlspecialchars($exp['job_title']); ?> - <?php echo htmlspecialchars($exp['job_description']); ?></p>
                    <?php } ?>
                </div>

                <!-- Skills Section -->
                <div class="section-4">
                    <h3>Skills</h3>
                    <div class="skills-4">
                        <?php while ($skill = $skills_result->fetch_assoc()) { ?>
                            <div class="skill-4" style="--skill-level: <?php echo $skill['skill_level'] == 'beginner' ? '40%' : ($skill['skill_level'] == 'intermediate' ? '70%' : '90%'); ?>;">
                                <span><?php echo htmlspecialchars($skill['skill_name']); ?></span>
                                <div class="progress-4">
                                    <div></div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <!-- Contact Section -->
                <div class="section-4">
                    <h3>Contact</h3>
                    <div class="contact-4">
                        <ul>
                            <li>📞 <?php echo htmlspecialchars($jobseeker['mobile_number']); ?></li>
                            <li>✉️ <?php echo htmlspecialchars($jobseeker['email']); ?></li>
                            <li>📍 <?php echo htmlspecialchars($jobseeker['address']); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <?php
        // Database connection
        $host = "localhost";
        $user = "root";
        $password = "Sivani@123";
        $database = "periziahub";

        // Create connection
        $conn = new mysqli($host, $user, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Ensure the user is logged in and jobseeker_id is set
        if (!isset($_SESSION['jobseeker_id'])) {
            die("User not logged in!"); // Redirect to login page if needed
        }

        // Fetch jobseeker_id dynamically from session
        $jobseeker_id = $_SESSION['jobseeker_id'];
        // Fetch jobseeker profile data
        $sql = "SELECT * FROM jobseeker WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $jobseeker = $result->fetch_assoc();

        if (!$jobseeker) {
            die("Jobseeker not found!");
        }

        // Fetch education details
        $sql_edu = "SELECT * FROM jobseeker_education WHERE jobseeker_id = ?";
        $stmt_edu = $conn->prepare($sql_edu);
        $stmt_edu->bind_param("i", $jobseeker_id);
        $stmt_edu->execute();
        $education_result = $stmt_edu->get_result();

        // Fetch experience details
        $sql_exp = "SELECT * FROM jobseeker_experience WHERE jobseeker_id = ?";
        $stmt_exp = $conn->prepare($sql_exp);
        $stmt_exp->bind_param("i", $jobseeker_id);
        $stmt_exp->execute();
        $experience_result = $stmt_exp->get_result();

        // Fetch skills
        $sql_skills = "SELECT * FROM jobseeker_skills WHERE jobseeker_id = ?";
        $stmt_skills = $conn->prepare($sql_skills);
        $stmt_skills->bind_param("i", $jobseeker_id);
        $stmt_skills->execute();
        $skills_result = $stmt_skills->get_result();

        ?>

        <div class="resume-display" id="resume5">
            <div class="resume-5">
                <header class="header-5">
                    <div class="photo-5">
                        <img src="uploads/<?php echo $jobseeker['img'] ? $jobseeker['img'] : 'default.jpg'; ?>" alt="<?php echo $jobseeker['first_name']; ?>">

                    </div>
                    <div class="info-5">
                        <h1><?php echo strtoupper($jobseeker['first_name'] . ' ' . $jobseeker['last_name']); ?></h1>
                        <p><?php echo $jobseeker['inter_grade']; ?></p>
                    </div>
                </header>

                <main>
                    <section class="about-5">
                        <h2>About Me</h2>
                        <p><?php echo $jobseeker['address'] ? $jobseeker['address'] : "No details available."; ?></p>
                    </section>

                    <section class="contact-5">
                        <h2>My Contact</h2>
                        <ul>
                            <li>Email: <a href="mailto:<?php echo $jobseeker['email']; ?>"><?php echo $jobseeker['email']; ?></a></li>
                            <li>Phone: <?php echo $jobseeker['mobile_number']; ?></li>
                            <li>Address: <?php echo $jobseeker['address']; ?></li>
                        </ul>
                    </section>

                    <section class="education-5">
                        <h2>Education Background</h2>
                        <ul>
                            <?php while ($education = $education_result->fetch_assoc()) { ?>
                                <li><strong><?php echo $education['institution']; ?></strong><br>
                                    <?php echo ucfirst($education['education_level']) . " (" . $education['start_date'] . " - " . ($education['end_date'] ? $education['end_date'] : 'Present') . ")"; ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </section>

                    <section class="experience-5">
                        <h2>Professional Experience</h2>
                        <ul>
                            <?php while ($experience = $experience_result->fetch_assoc()) { ?>
                                <li>
                                    <strong><?php echo $experience['company_name']; ?></strong> | <?php echo $experience['job_title']; ?><br>
                                    <?php echo $experience['start_date'] . " – " . ($experience['end_date'] ? $experience['end_date'] : 'Present'); ?><br>
                                    <p><?php echo $experience['job_description']; ?></p>
                                </li>
                            <?php } ?>
                        </ul>
                    </section>

                    <section class="skills-5">
                        <h2>Skills</h2>
                        <ul>
                            <?php while ($skill = $skills_result->fetch_assoc()) { ?>
                                <li><?php echo ucfirst($skill['skill_name']) . " (" . ucfirst($skill['skill_level']) . ")"; ?></li>
                            <?php } ?>
                        </ul>
                    </section>
                </main>
            </div>
        </div>

        <script>
            document.querySelectorAll("h2").forEach((heading) => {
                heading.addEventListener("click", () => {
                    const section = heading.nextElementSibling;
                    if (section.style.display === "none") {
                        section.style.display = "block";
                    } else {
                        section.style.display = "none";
                    }
                });
            });
        </script>

        <?php
        $conn->close();
        ?>



        <?php
        // Database connection
        $host = "localhost";
        $user = "root";
        $password = "Sivani@123";
        $database = "periziahub";

        $conn = new mysqli($host, $user, $password, $database);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

       // Ensure the user is logged in and jobseeker_id is set
        if (!isset($_SESSION['jobseeker_id'])) {
            die("User not logged in!"); // Redirect to login page if needed
        }

        // Fetch jobseeker_id dynamically from session
        $jobseeker_id = $_SESSION['jobseeker_id'];
        
        // Fetch jobseeker details
        $sql = "SELECT * FROM jobseeker WHERE id = $jobseeker_id";
        $result = $conn->query($sql);
        $jobseeker = ($result->num_rows > 0) ? $result->fetch_assoc() : die("No jobseeker data found.");

        // Fetch certificates
        $certificates = [];
        $sql = "SELECT * FROM jobseeker_certificates WHERE jobseeker_id = $jobseeker_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $certificates[] = $row;
        }

        // Fetch education
        $education = [];
        $sql = "SELECT * FROM jobseeker_education WHERE jobseeker_id = $jobseeker_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $education[] = $row;
        }

        // Fetch work experience
        $work_experience = [];
        $sql = "SELECT * FROM jobseeker_experience WHERE jobseeker_id = $jobseeker_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $work_experience[] = $row;
        }

        // Fetch projects
        $projects = [];
        $sql = "SELECT * FROM jobseeker_projects WHERE jobseeker_id = $jobseeker_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $projects[] = $row;
        }

        // Fetch skills
        $skills = [];
        $sql = "SELECT * FROM jobseeker_skills WHERE jobseeker_id = $jobseeker_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $skills[] = $row;
        }

        $conn->close();
        ?>



        <div class="resume-display" id="resume6">
            <div class="resume-container-6">
                <!-- Left Section -->
                <div class="left-section-6">
                    <div class="profile-picture-6">
                        <img src="<?= !empty($jobseeker['img']) ? 'uploads/' . $jobseeker['img'] : 'default-profile.jpg' ?>" alt="Profile Picture">

                    </div>
                    <div class="contact-info-6">
                        <h3>Contact</h3>
                        <p><i class="icon-location-6"></i> <?= $jobseeker['address'] ?: 'Not provided' ?></p>
                        <p><i class="icon-phone-6"></i> <?= $jobseeker['mobile_number'] ?></p>
                        <p><i class="icon-email-6"></i> <?= $jobseeker['email'] ?></p>
                    </div>
                </div>

                <!-- Right Section -->
                <div class="right-section-6">
                    <div class="header-6">
                        <h1><?= $jobseeker['first_name'] . " " . $jobseeker['last_name'] ?></h1>
                        <p><?= ucfirst($jobseeker['inter_grade']) ?> Candidate</p>
                    </div>

                    <div class="work-experience-6">
                        <h3>Work Experience</h3>
                        <div class="timeline-6">
                            <?php foreach ($work_experience as $work) : ?>
                                <div class="timeline-item-6">
                                    <span class="year-6"><?= $work['start_date'] . " - " . ($work['end_date'] ?: "Present") ?></span>
                                    <h4><?= $work['company_name'] ?></h4>
                                    <p><?= $work['job_title'] ?></p>
                                    <p><?= $work['job_description'] ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="education-6">
                        <h3>Education</h3>
                        <div class="timeline-6">
                            <?php foreach ($education as $edu) : ?>
                                <div class="timeline-item-6">
                                    <span class="year-6"><?= $edu['start_date'] . " - " . ($edu['end_date'] ?: "Present") ?></span>
                                    <h4><?= $edu['institution'] ?></h4>
                                    <p><?= ucfirst($edu['education_level']) ?> in <?= $edu['specialization'] ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="skills-6">
                        <h3>Skills & Expertise</h3>
                        <ul>
                            <?php foreach ($skills as $skill) : ?>
                                <li><?= $skill['skill_name'] ?> (<?= ucfirst($skill['skill_level']) ?>)</li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="certifications-6">
                        <h3>Certifications</h3>
                        <ul>
                            <?php foreach ($certificates as $cert) : ?>
                                <li><?= $cert['certificate_name'] ?> - <?= $cert['issuing_organization'] ?> (Issued: <?= $cert['issue_date'] ?>)</li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="projects-6">
                        <h3>Projects</h3>
                        <div class="timeline-6">
                            <?php foreach ($projects as $project) : ?>
                                <div class="timeline-item-6">
                                    <span class="year-6"><?= $project['start_date'] . " - " . ($project['end_date'] ?: "Ongoing") ?></span>
                                    <h4><?= $project['project_name'] ?></h4>
                                    <p><?= $project['project_description'] ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            console.log('Resume Loaded');
        </script>


        <?php
        // Database connection
        $host = "localhost";
        $user = "root";
        $password = "Sivani@123";
        $database = "periziahub"; // Update with your actual database name

        // Create connection
        $conn = new mysqli($host, $user, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Ensure the user is logged in and jobseeker_id is set
        if (!isset($_SESSION['jobseeker_id'])) {
            die("User not logged in!"); // Redirect to login page if needed
        }

        // Fetch jobseeker_id dynamically from session
        $jobseeker_id = $_SESSION['jobseeker_id'];
        
        $sql = "SELECT * FROM jobseeker WHERE id = $jobseeker_id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $jobseeker = $result->fetch_assoc();
        } else {
            die("No jobseeker found.");
        }

        // Fetch education details
        $educationQuery = "SELECT * FROM jobseeker_education WHERE jobseeker_id = $jobseeker_id";
        $educationResult = $conn->query($educationQuery);

        // Fetch work experience
        $workQuery = "SELECT * FROM jobseeker_experience WHERE jobseeker_id = $jobseeker_id";
        $workResult = $conn->query($workQuery);

        // Fetch skills
        $skillsQuery = "SELECT * FROM jobseeker_skills WHERE jobseeker_id = $jobseeker_id";
        $skillsResult = $conn->query($skillsQuery);

        // Fetch languages

        $conn->close();
        ?>

        <div class="resume-display" id="resume7">
            <div class="container-7">
                <div class="header-7">
                    <img src="<?= !empty($jobseeker['img']) ? 'uploads/' . $jobseeker['img'] : 'default-profile.jpg' ?>" alt="Profile Picture">

                    <h1><?= $jobseeker['first_name'] . ' ' . $jobseeker['last_name']; ?></h1>
                    <h2><?= $jobseeker['inter_grade']; ?></h2>
                </div>
                <div class="section-7">
                    <div class="section-title-7">Profile</div>
                    <p>Experienced, resourceful and effective retail manager with proven proficiency in all aspects
                        of boutique
                        management. Cutting-edge merchandiser with expert ability in combining innovative display
                        techniques with
                        visual standards and sales strategies in order to achieve optimal retail success.
                        Top-selling sales
                        associate who regularly exceeds client expectations by building ongoing quality
                        relationships.</p>
                </div>

            </div>
            <div class="content-7">
                <div class="left-7">
                    <div class="section-7">
                        <div class="section-title-7">Education</div>
                        <ul class="list-7">
                            <?php while ($edu = $educationResult->fetch_assoc()): ?>
                                <li><span><?= $edu['institution'] . ' / ' . $edu['start_date']; ?></span><br><?= $edu['education_level']; ?></li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                    <div class="section-7">
                        <div class="section-title-7">Technical Skills</div>
                        <ul class="list-7">
                            <?php while ($skill = $skillsResult->fetch_assoc()): ?>
                                <li><?= $skill['skill_name']; ?></li>
                            <?php endwhile; ?>
                        </ul>
                    </div>

                </div>
                <div class="right-7">
                    <div class="section-7">
                        <div class="section-title-7">Work Experience</div>
                        <ul class="list-7">
                            <?php while ($work = $workResult->fetch_assoc()): ?>
                                <li>
                                    <span><?= $work['job_title']; ?> | <?= $work['company_name']; ?></span><br>
                                    <?= $work['start_date']; ?> - <?= $work['end_date'] ?? 'Present'; ?><br>
                                    <ul>
                                        <li><?= $work['job_description']; ?></li>
                                    </ul>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                </div>

            </div>
            <div class="contact-info-7">
                <span><?= $jobseeker['address']; ?></span>
                <span><?= $jobseeker['mobile_number']; ?></span>
                <span><?= $jobseeker['email']; ?></span>
                <span><a href="#">/<?= $jobseeker['first_name'] . strtolower($jobseeker['last_name']); ?></a></span>
            </div>
            <div class="footer-7">
                &copy; 2024 <?= $jobseeker['first_name'] . ' ' . $jobseeker['last_name']; ?> | Resume Design
            </div>
        </div>


        <?php
        include('config/db.php'); // Database connection

       // Ensure the user is logged in and jobseeker_id is set
        if (!isset($_SESSION['jobseeker_id'])) {
            die("User not logged in!"); // Redirect to login page if needed
        }

        // Fetch jobseeker_id dynamically from session
        $jobseeker_id = $_SESSION['jobseeker_id'];

        // Fetch jobseeker personal details
        $sql = "SELECT * FROM jobseeker WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $jobseeker = $result->fetch_assoc();

        // Fetch education details
        $sql = "SELECT * FROM jobseeker_education WHERE jobseeker_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $education = $stmt->get_result();

        // Fetch experience details
        $sql = "SELECT * FROM jobseeker_experience WHERE jobseeker_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $experience = $stmt->get_result();

        // Fetch skills
        $sql = "SELECT * FROM jobseeker_skills WHERE jobseeker_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $skills = $stmt->get_result();

        ?>

        <div class="resume-display" id="resume8">
            <div class="container-8">
                <div class="header-8">
                    <img src="uploads/<?php echo $jobseeker['img'] ? $jobseeker['img'] : 'default.jpg'; ?>" alt="<?php echo $jobseeker['first_name'] . ' ' . $jobseeker['last_name']; ?>">
                    <div>
                        <h1><?php echo $jobseeker['first_name'] . ' ' . $jobseeker['last_name']; ?></h1>
                        <p><?php echo ($jobseeker['inter_grade'] == 'fresher') ? 'Fresher' : 'Experienced Professional'; ?></p>
                    </div>
                </div>

                <div class="section about-8">
                    <h2>About Me</h2>
                    <p>Experienced, resourceful and effective retail manager with proven proficiency in all aspects
                        of boutique
                        management. Cutting-edge merchandiser with expert ability in combining innovative display
                        techniques with
                        visual standards and sales strategies in order to achieve optimal retail success.
                        Top-selling sales
                        associate who regularly exceeds client expectations by building ongoing quality
                        relationships.</p>
                </div>



                <div class="section experience-8">
                    <h2>Experience</h2>
                    <div class="timeline-8">
                        <?php while ($row = $experience->fetch_assoc()) { ?>
                            <div class="timeline-item-8">
                                <h3><?php echo $row['job_title']; ?> (<?php echo $row['start_date']; ?> - <?php echo $row['end_date'] ?: 'Present'; ?>)</h3>
                                <p><?php echo $row['company_name']; ?></p>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="section education-8">
                    <h2>Education</h2>
                    <div class="timeline-8">
                        <?php while ($row = $education->fetch_assoc()) { ?>
                            <div class="timeline-item-8">
                                <h3><?php echo ucfirst($row['education_level']); ?> (<?php echo $row['start_date']; ?> - <?php echo $row['end_date']; ?>)</h3>
                                <p><?php echo $row['institution']; ?></p>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="section skills-8">
                    <h2>Pro Skills</h2>
                    <?php while ($row = $skills->fetch_assoc()) { ?>
                        <div class="skill-8">
                            <p><?php echo ucfirst($row['skill_name']); ?></p>
                            <div class="progress-8">
                                <div class="progress-bar-8" style="width: <?php echo ($row['skill_level'] == 'beginner' ? '40%' : ($row['skill_level'] == 'intermediate' ? '70%' : '90%')); ?>;"></div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <div class="section contact-8">
                    <h2>Contact Me</h2>
                    <ul>
                        <li><?php echo $jobseeker['address'] ?: 'Not Available'; ?></li>
                        <li><?php echo $jobseeker['mobile_number']; ?></li>
                        <li><?php echo $jobseeker['email']; ?></li>
                    </ul>
                </div>
            </div>
        </div>



        <?php
        // Database connection
        // Database connection
        $host = "localhost";
        $user = "root";
        $password = "Sivani@123";
        $database = "periziahub";

        $conn = new mysqli($host, $user, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Ensure the user is logged in and jobseeker_id is set
        if (!isset($_SESSION['jobseeker_id'])) {
            die("User not logged in!"); // Redirect to login page if needed
        }

        // Fetch jobseeker_id dynamically from session
        $jobseeker_id = $_SESSION['jobseeker_id'];
        $sql = "SELECT * FROM jobseeker WHERE id = $jobseeker_id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $profile = $result->fetch_assoc();
        } else {
            die("No user found");
        }

        // Fetch Work Experience
        $work_experience = [];
        $sql = "SELECT * FROM jobseeker_experience WHERE jobseeker_id = $jobseeker_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $work_experience[] = $row;
        }

        // Fetch Education
        $education = [];
        $sql = "SELECT * FROM jobseeker_education WHERE jobseeker_id = $jobseeker_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $education[] = $row;
        }

        // Fetch Skills
        $skills = [];
        $sql = "SELECT * FROM jobseeker_skills WHERE jobseeker_id = $jobseeker_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $skills[] = $row;
        }

        $conn->close();
        ?>

        <div class="resume-display" id="resume9">
            <div class="container-9">
                <div class="left-section-9">
                    <img src="uploads/<?php echo $jobseeker['img'] ? $jobseeker['img'] : 'default.jpg'; ?>" alt="<?php echo $jobseeker['first_name'] . ' ' . $jobseeker['last_name']; ?>">

                    <h1><?= $profile['first_name'] . ' ' . $profile['last_name']; ?></h1>
                    <h2><?= ucfirst($profile['inter_grade']); ?></h2>
                    <div class="contact-info-9">
                        <p><i class="fas fa-phone-alt"></i> <?= $profile['mobile_number']; ?></p>
                        <p><i class="fas fa-map-marker-alt"></i> <?= $profile['address']; ?></p>
                        <p><i class="fas fa-envelope"></i> <?= $profile['email']; ?></p>
                    </div>
                </div>
                <div class="right-section-9">
                    <div class="section-9">
                        <h3>About Me</h3>
                        <p>I am a passionate <?= ucfirst($profile['inter_grade']); ?> with experience in various fields.</p>
                    </div>
                    <div class="section-9">
                        <h3>Work Experience</h3>
                        <ul>
                            <?php foreach ($work_experience as $work): ?>
                                <li><strong><?= $work['start_date'] . " - " . ($work['end_date'] ?: "Present"); ?>:</strong> <?= $work['job_title']; ?> - <?= $work['company_name']; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="section-9">
                        <h3>Education</h3>
                        <ul>
                            <?php foreach ($education as $edu): ?>
                                <li><strong><?= $edu['start_date'] . " - " . ($edu['end_date'] ?: "Present"); ?>:</strong> <?= ucfirst($edu['education_level']); ?> - <?= $edu['institution']; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="section-9">
                        <h3>Skills</h3>
                        <div class="skills-9">
                            <?php
                            // Define skill level mapping to percentage
                            $skill_levels = [
                                'beginner' => 30,
                                'intermediate' => 60,
                                'advanced' => 90
                            ];

                            foreach ($skills as $skill):
                                $percentage = $skill_levels[$skill['skill_level']] ?? 0; // Default to 0 if no level found
                            ?>
                                <div class="skill-9">
                                    <p><?= $skill['skill_name']; ?> (<?= ucfirst($skill['skill_level']); ?>)</p>
                                    <div class="bar-9">
                                        <span class="<?= strtolower(str_replace(' ', '-', $skill['skill_name'])) . '-9'; ?>" data-level="<?= $percentage; ?>"></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>



                </div>
            </div>
        </div>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                document.querySelectorAll(".bar-9 span").forEach((bar) => {
                    let width = bar.dataset.level; // Get level from dataset
                    bar.style.width = width + "%"; // Apply width dynamically
                });
            });
        </script>


        <?php
        // Database connection
        $host = "localhost";
        $user = "root";
        $password = "Sivani@123";
        $database = "periziahub";

        $conn = new mysqli($host, $user, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Ensure the user is logged in and jobseeker_id is set
        if (!isset($_SESSION['jobseeker_id'])) {
            die("User not logged in!"); // Redirect to login page if needed
        }

        // Fetch jobseeker_id dynamically from session
        $jobseeker_id = $_SESSION['jobseeker_id'];

        // Fetch jobseeker details
        $sql = "SELECT * FROM jobseeker WHERE id = $jobseeker_id";
        $result = $conn->query($sql);
        $jobseeker = $result->fetch_assoc();

        // Fetch education details
        $edu_sql = "SELECT * FROM jobseeker_education WHERE jobseeker_id = $jobseeker_id ORDER BY start_date DESC";
        $edu_result = $conn->query($edu_sql);

        // Fetch experience details
        $exp_sql = "SELECT * FROM jobseeker_experience WHERE jobseeker_id = $jobseeker_id ORDER BY start_date DESC";
        $exp_result = $conn->query($exp_sql);

        // Fetch skills
        $skill_sql = "SELECT * FROM jobseeker_skills WHERE jobseeker_id = $jobseeker_id";
        $skill_result = $conn->query($skill_sql);
        ?>

        <div class="resume-display" id="resume10">
            <div class="resume-container-10">
                <div class="left-panel-10">
                    <div class="profile-image-10">
                        <img src="uploads/<?php echo $jobseeker['img'] ? $jobseeker['img'] : 'default.jpg'; ?>" alt="<?php echo $jobseeker['first_name'] . ' ' . $jobseeker['last_name']; ?>">
                    </div>
                    <h2>ABOUT ME</h2>
                    <p><?php echo $jobseeker['address']; ?></p>

                    <h2>CONTACT</h2>
                    <ul>
                        <li>📍 <?php echo $jobseeker['address']; ?></li>
                        <li>📞 <?php echo $jobseeker['mobile_number']; ?></li>
                        <li>✉️ <?php echo $jobseeker['email']; ?></li>
                    </ul>


                </div>

                <div class="right-panel-10">
                    <h1><?php echo strtoupper($jobseeker['first_name'] . " " . $jobseeker['last_name']); ?></h1>
                    <h3><?php echo ucfirst($jobseeker['inter_grade']); ?></h3>

                    <h2>EDUCATION</h2>
                    <ul>
                        <?php while ($edu = $edu_result->fetch_assoc()) { ?>
                            <li><strong><?php echo $edu['start_date'] . " - " . ($edu['end_date'] ? $edu['end_date'] : "Present"); ?></strong><br>
                                <?php echo $edu['education_level'] . " - " . $edu['institution']; ?>
                            </li>
                        <?php } ?>
                    </ul>

                    <h2>EXPERIENCE</h2>
                    <ul>
                        <?php while ($exp = $exp_result->fetch_assoc()) { ?>
                            <li><strong><?php echo $exp['start_date'] . " - " . ($exp['end_date'] ? $exp['end_date'] : "Present"); ?></strong><br>
                                <?php echo $exp['company_name']; ?>
                            </li>
                        <?php } ?>
                    </ul>

                    <h2>SKILLS</h2>
                    <div class="skills-10">
                        <?php while ($skill = $skill_result->fetch_assoc()) { ?>
                            <div><?php echo $skill['skill_name'] . ": " . str_repeat("●", $skill['skill_level'] == "beginner" ? 2 : ($skill['skill_level'] == "intermediate" ? 4 : 5)); ?></div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const skillItems = document.querySelectorAll(".skills-10 div");
                skillItems.forEach((skill) => {
                    skill.addEventListener("mouseover", () => {
                        skill.style.color = "#256e8a";
                    });
                    skill.addEventListener("mouseout", () => {
                        skill.style.color = "";
                    });
                });

                const aboutMeHeader = document.querySelector(".left-panel-10 h2");
                const aboutMeText = document.querySelector(".left-panel-10 p");

                aboutMeHeader.addEventListener("click", () => {
                    if (aboutMeText.style.display === "none") {
                        aboutMeText.style.display = "block";
                    } else {
                        aboutMeText.style.display = "none";
                    }
                });
            });
        </script>

        <?php $conn->close(); ?>

    </div>





    <script>
        function showResume(resumeId) {
            // Hide all resumes
            const resumes = document.querySelectorAll('.resume-display');
            resumes.forEach(resume => resume.style.display = 'none');

            // Show the selected resume
            const selectedResume = document.getElementById(resumeId);
            if (selectedResume) {
                selectedResume.style.display = 'block';
            }
        }
    </script>
    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/assets/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="assets/js/main.js"></script>
    <script>
        // Check if the user is logged in by checking the session
        <?php if (isset($_SESSION['email']) && $_SESSION['email'] != '') { ?>
            document.getElementById('resume-builder-button').style.display = 'block';
        <?php } ?>
    </script>

    <script>
        // Ensure jQuery is loaded
        $(document).ready(function() {
            // Toggle dropdown on profile image or email click
            $('.user-info').on('click', function(e) {
                var $dropdownMenu = $(this).find('.dropdown-menu');

                // Close other open dropdowns
                $('.dropdown-menu').not($dropdownMenu).removeClass('show');

                // Toggle current dropdown
                $dropdownMenu.toggleClass('show');

                // Prevent the click event from propagating
                e.stopPropagation();
            });

            // Close the dropdown when clicking outside of it
            $(document).on('click', function() {
                $('.dropdown-menu').removeClass('show');
            });
        });
    </script>
</body>

</html>

