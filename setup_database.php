<?php
include("config/db.php");

// SQL for creating tables
$sql = "
-- --------------------------------------------------------
-- Table structure for table `admin_login`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_login` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_email` varchar(100) NOT NULL,
  `admin_pass` varchar(100) NOT NULL,
  `admin_username` varchar(100) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `admin_type` int(11) NOT NULL COMMENT '1: Super Admin, 2: Customer/Employer',
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_email` (`admin_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `jobseeker`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobseeker` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `dob` varchar(20) DEFAULT NULL,
  `mobile_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `inter_grade` varchar(50) DEFAULT 'fresher',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `job_category`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `job_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(100) NOT NULL,
  `des` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `company`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `company` (
  `company_id` int(11) NOT NULL AUTO_INCREMENT,
  `company` varchar(100) NOT NULL,
  `des` text DEFAULT NULL,
  `admin` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `all_jobs`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `all_jobs` (
  `job_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_email` varchar(100) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `des` text DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `Keyword` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`job_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `job_apply`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `job_apply` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `dob` varchar(20) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `id_job` int(11) NOT NULL,
  `job_seeker` varchar(100) NOT NULL,
  `mobile_number` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `jobseeker_education`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobseeker_education` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `jobseeker_id` int(11) NOT NULL,
  `education_level` varchar(100) DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `start_date` varchar(20) DEFAULT NULL,
  `end_date` varchar(20) DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `jobseeker_experience`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobseeker_experience` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `jobseeker_id` int(11) NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `start_date` varchar(20) DEFAULT NULL,
  `end_date` varchar(20) DEFAULT NULL,
  `job_description` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `jobseeker_skills`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobseeker_skills` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `jobseeker_id` int(11) NOT NULL,
  `skill_name` varchar(100) DEFAULT NULL,
  `skill_level` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `jobseeker_projects`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobseeker_projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `jobseeker_id` int(11) NOT NULL,
  `project_name` varchar(255) DEFAULT NULL,
  `project_description` text DEFAULT NULL,
  `start_date` varchar(20) DEFAULT NULL,
  `end_date` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `jobseeker_certificates`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobseeker_certificates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `jobseeker_id` int(11) NOT NULL,
  `certificate_name` varchar(255) DEFAULT NULL,
  `issuing_organization` varchar(255) DEFAULT NULL,
  `issue_date` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Mock Data
-- --------------------------------------------------------

-- Admin Login
INSERT INTO `admin_login` (`admin_email`, `admin_pass`, `admin_username`, `first_name`, `last_name`, `admin_type`) VALUES
('admin@periziahub.com', 'admin123', 'admin', 'Super', 'Admin', 1),
('employer@test.com', 'employer123', 'employer', 'John', 'Employer', 2)
ON DUPLICATE KEY UPDATE admin_email=admin_email;

-- Job Seeker
INSERT INTO `jobseeker` (`email`, `password`, `first_name`, `last_name`, `dob`, `mobile_number`, `address`, `inter_grade`) VALUES
('user@test.com', 'user123', 'Jane', 'Doe', '1995-05-15', '9876543210', '123 Main St, Tech City', 'experience')
ON DUPLICATE KEY UPDATE email=email;

-- Job Category
INSERT INTO `job_category` (`category`, `des`) VALUES
('Web Development', 'Building dynamic websites and apps'),
('Graphic Design', 'Visual identity and digital designs'),
('Marketing', 'Digital and traditional marketing strategies'),
('Data Science', 'Analysis and visualization of complex data');

-- Company
INSERT INTO `company` (`company`, `des`, `admin`) VALUES
('TechCorp', 'Leading technology solutions provider', 'employer@test.com'),
('DesignPros', 'Innovative design agency', 'employer@test.com');

-- All Jobs
INSERT INTO `all_jobs` (`customer_email`, `job_title`, `des`, `country`, `state`, `city`, `category`, `Keyword`) VALUES
('employer@test.com', 'Full Stack Developer', 'Looking for an experienced developer proficient in PHP and JavaScript.', 'USA', 'California', 'San Francisco', 'Web Development', 'PHP, JS, SQL'),
('employer@test.com', 'UI/UX Designer', 'Passion for creating beautiful and intuitive user interfaces.', 'USA', 'NY', 'New York', 'Graphic Design', 'Figma, Adobe XD');

-- Education
INSERT INTO `jobseeker_education` (`jobseeker_id`, `education_level`, `institution`, `start_date`, `end_date`, `grade`, `specialization`) VALUES
(1, 'Bachelor', 'University of Tech', '2013-09-01', '2017-06-30', 'A', 'Computer Science');

-- Experience
INSERT INTO `jobseeker_experience` (`jobseeker_id`, `company_name`, `job_title`, `start_date`, `end_date`, `job_description`) VALUES
(1, 'Soft Solutions', 'Junior Developer', '2017-07-01', '2019-12-31', 'Developing web modules and fixing bugs.');

-- Skills
INSERT INTO `jobseeker_skills` (`jobseeker_id`, `skill_name`, `skill_level`) VALUES
(1, 'PHP', 'advanced'),
(1, 'JavaScript', 'intermediate');

-- Projects
INSERT INTO `jobseeker_projects` (`jobseeker_id`, `project_name`, `project_description`, `start_date`, `end_date`) VALUES
(1, 'Periziahub Re-structure', 'Refactored a large PHP project into a clean directory structure.', '2023-12-01', '2023-12-30');

";

// Execute multiple queries
if ($conn->multi_query($sql)) {
    echo "<h1>Database Setup Successful!</h1>";
    echo "<p>All tables have been created and mock data has been inserted.</p>";
    echo "<a href='index.php'>Go to Homepage</a>";
} else {
    echo "<h1>Error setting up database:</h1>";
    echo "<p>" . $conn->error . "</p>";
}

$conn->close();
?>