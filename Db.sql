-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: localhost    Database: periziahub
-- ------------------------------------------------------
-- Server version	8.0.42

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `admin_login`
--

DROP TABLE IF EXISTS `admin_login`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_login` (
  `id` int NOT NULL AUTO_INCREMENT,
  `admin_email` varchar(100) NOT NULL,
  `admin_pass` varchar(100) NOT NULL,
  `admin_username` varchar(100) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `admin_type` int NOT NULL COMMENT '1: Super Admin, 2: Customer/Employer',
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_email` (`admin_email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_login`
--

LOCK TABLES `admin_login` WRITE;
/*!40000 ALTER TABLE `admin_login` DISABLE KEYS */;
INSERT INTO `admin_login` VALUES (7,'jagadeswararaovana@gmail.com','Sivani@123','Jagguma123','Jagadeswararao','Vana','1767080879_IntelSkill.jpeg',1);
/*!40000 ALTER TABLE `admin_login` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `all_jobs`
--

DROP TABLE IF EXISTS `all_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `all_jobs` (
  `job_id` int NOT NULL AUTO_INCREMENT,
  `customer_email` varchar(100) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `des` text,
  `country` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `Keyword` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `job_type` varchar(50) DEFAULT 'Full Time',
  `salary_min` varchar(50) DEFAULT NULL,
  `salary_max` varchar(50) DEFAULT NULL,
  `experience` varchar(50) DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  PRIMARY KEY (`job_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `all_jobs`
--

LOCK TABLES `all_jobs` WRITE;
/*!40000 ALTER TABLE `all_jobs` DISABLE KEYS */;
INSERT INTO `all_jobs` VALUES (1,'employer@test.com','Full Stack Developer','Looking for an experienced developer proficient in PHP and JavaScript.','USA','California','San Francisco','Web Development','PHP, JS, SQL','2025-12-30 05:43:37','Full Time',NULL,NULL,NULL,NULL),(2,'employer@test.com','UI/UX Designer','Passion for creating beautiful and intuitive user interfaces.','USA','NY','New York','Graphic Design','Figma, Adobe XD','2025-12-30 05:43:37','Full Time',NULL,NULL,NULL,NULL),(3,'employer@test.com','Full Stack Developer','Looking for an experienced developer proficient in PHP and JavaScript.','USA','California','San Francisco','Web Development','PHP, JS, SQL','2025-12-30 05:43:37','Full Time',NULL,NULL,NULL,NULL),(4,'employer@test.com','UI/UX Designer','Passion for creating beautiful and intuitive user interfaces.','USA','NY','New York','Graphic Design','Figma, Adobe XD','2025-12-30 05:43:37','Full Time',NULL,NULL,NULL,NULL),(5,'employer@test.com','Full Stack Developer','Looking for an experienced developer proficient in PHP and JavaScript.','USA','California','San Francisco','Web Development','PHP, JS, SQL','2025-12-30 05:43:37','Full Time',NULL,NULL,NULL,NULL),(6,'employer@test.com','UI/UX Designer','Passion for creating beautiful and intuitive user interfaces.','USA','NY','New York','Graphic Design','Figma, Adobe XD','2025-12-30 05:43:37','Full Time',NULL,NULL,NULL,NULL),(9,'jagadeswararaovana@gmail.com','Junior Web Developer','We are looking for a passionate Junior Web Developer (Fresher) to join our development team.\r\n\r\nResponsibilities include developing responsive web pages, fixing bugs, collaborating with designers, and learning new technologies.\r\n\r\nFresh graduates or candidates with basic project experience are encouraged to apply. Training and mentorship will be provided.','India','Tamil Nadu','Coimbatore','1','HTML, CSS, JavaScript, React, Git, Bootstrap, REST API, Basic Java, Problem Solving','2025-12-30 08:53:28','Part Time','₹2,00,000','₹3,00,000 per annum','Fresher','2026-03-31');
/*!40000 ALTER TABLE `all_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company`
--

DROP TABLE IF EXISTS `company`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company` (
  `company_id` int NOT NULL AUTO_INCREMENT,
  `company` varchar(100) NOT NULL,
  `des` text,
  `admin` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`company_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company`
--

LOCK TABLES `company` WRITE;
/*!40000 ALTER TABLE `company` DISABLE KEYS */;
INSERT INTO `company` VALUES (1,'TechCorp','Leading technology solutions provider','employer@test.com'),(2,'DesignPros','Innovative design agency','employer@test.com'),(3,'TechCorp','Leading technology solutions provider','employer@test.com'),(4,'DesignPros','Innovative design agency','employer@test.com'),(5,'TechCorp','Leading technology solutions provider','employer@test.com'),(6,'DesignPros','Innovative design agency','employer@test.com');
/*!40000 ALTER TABLE `company` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_apply`
--

DROP TABLE IF EXISTS `job_apply`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_apply` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `dob` varchar(20) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `id_job` int NOT NULL,
  `job_seeker` varchar(100) NOT NULL,
  `mobile_number` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_apply`
--

LOCK TABLES `job_apply` WRITE;
/*!40000 ALTER TABLE `job_apply` DISABLE KEYS */;
INSERT INTO `job_apply` VALUES (2,'Jagadeswararao','Vana','2002-07-18','uploads/resumes/resume_11_1767102170.pdf',9,'jagadeswararaovana@gmail.com','08790055638','2025-12-31 04:17:25');
/*!40000 ALTER TABLE `job_apply` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_category`
--

DROP TABLE IF EXISTS `job_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category` varchar(100) NOT NULL,
  `des` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_category`
--

LOCK TABLES `job_category` WRITE;
/*!40000 ALTER TABLE `job_category` DISABLE KEYS */;
INSERT INTO `job_category` VALUES (1,'Web Development','Building dynamic websites and apps'),(2,'Graphic Design','Visual identity and digital designs'),(3,'Marketing','Digital and traditional marketing strategies'),(4,'Data Science','Analysis and visualization of complex data'),(5,'Web Development','Building dynamic websites and apps'),(6,'Graphic Design','Visual identity and digital designs');
/*!40000 ALTER TABLE `job_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobseeker`
--

DROP TABLE IF EXISTS `jobseeker`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobseeker` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `dob` varchar(20) DEFAULT NULL,
  `mobile_number` varchar(20) DEFAULT NULL,
  `address` text,
  `img` varchar(255) DEFAULT NULL,
  `inter_grade` varchar(50) DEFAULT 'fresher',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `token` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT '0',
  `skills` text,
  `resume` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `github` varchar(255) DEFAULT NULL,
  `portfolio` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobseeker`
--

LOCK TABLES `jobseeker` WRITE;
/*!40000 ALTER TABLE `jobseeker` DISABLE KEYS */;
INSERT INTO `jobseeker` VALUES (11,'jagadeswararaovana@gmail.com','Sivani@123','Jagadeswararao','Vana','2002-07-18','08790055638','1-58, YELAMANCHILI VILLAGE AND POST JALUMURU MANDAL SRIKAKULAM DISTRICT','profile_images/profile_11_1767156282.jpg','fresher','2025-12-30 10:31:41','65c7b284851ab8c25877274fd38fa6f732a742c9cb00ad76102c21bf121ca9e3c77af26c3183c92a18d06388b2e83f28d097',1,'sdfghjk','uploads/resumes/resume_11_1767102170.pdf','https://github.com/koushikkrishna-github/VangroveTech','https://github.com/koushikkrishna-github/VangroveTech','https://github.com/koushikkrishna-github/VangroveTech');
/*!40000 ALTER TABLE `jobseeker` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobseeker_certificates`
--

DROP TABLE IF EXISTS `jobseeker_certificates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobseeker_certificates` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jobseeker_id` int NOT NULL,
  `certificate_name` varchar(255) DEFAULT NULL,
  `issuing_organization` varchar(255) DEFAULT NULL,
  `issue_date` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobseeker_certificates`
--

LOCK TABLES `jobseeker_certificates` WRITE;
/*!40000 ALTER TABLE `jobseeker_certificates` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobseeker_certificates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobseeker_education`
--

DROP TABLE IF EXISTS `jobseeker_education`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobseeker_education` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jobseeker_id` int NOT NULL,
  `education_level` varchar(100) DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `start_date` varchar(20) DEFAULT NULL,
  `end_date` varchar(20) DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobseeker_education`
--

LOCK TABLES `jobseeker_education` WRITE;
/*!40000 ALTER TABLE `jobseeker_education` DISABLE KEYS */;
INSERT INTO `jobseeker_education` VALUES (1,1,'Bachelor','University of Tech','2013-09-01','2017-06-30','A','Computer Science'),(2,1,'Bachelor','University of Tech','2013-09-01','2017-06-30','A','Computer Science'),(3,1,'Bachelor','University of Tech','2013-09-01','2017-06-30','A','Computer Science'),(4,11,'Bachelor\'s Degree','Miracle Educational Society Group of Institutions','2019-08-12','2023-05-28','7.08','Computer Science and Engineering ');
/*!40000 ALTER TABLE `jobseeker_education` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobseeker_experience`
--

DROP TABLE IF EXISTS `jobseeker_experience`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobseeker_experience` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jobseeker_id` int NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `start_date` varchar(20) DEFAULT NULL,
  `end_date` varchar(20) DEFAULT NULL,
  `job_description` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobseeker_experience`
--

LOCK TABLES `jobseeker_experience` WRITE;
/*!40000 ALTER TABLE `jobseeker_experience` DISABLE KEYS */;
INSERT INTO `jobseeker_experience` VALUES (1,1,'Soft Solutions','Junior Developer','2017-07-01','2019-12-31','Developing web modules and fixing bugs.'),(2,1,'Soft Solutions','Junior Developer','2017-07-01','2019-12-31','Developing web modules and fixing bugs.'),(3,1,'Soft Solutions','Junior Developer','2017-07-01','2019-12-31','Developing web modules and fixing bugs.');
/*!40000 ALTER TABLE `jobseeker_experience` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobseeker_projects`
--

DROP TABLE IF EXISTS `jobseeker_projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobseeker_projects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jobseeker_id` int NOT NULL,
  `project_name` varchar(255) DEFAULT NULL,
  `project_description` text,
  `start_date` varchar(20) DEFAULT NULL,
  `end_date` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobseeker_projects`
--

LOCK TABLES `jobseeker_projects` WRITE;
/*!40000 ALTER TABLE `jobseeker_projects` DISABLE KEYS */;
INSERT INTO `jobseeker_projects` VALUES (1,1,'Periziahub Re-structure','Refactored a large PHP project into a clean directory structure.','2023-12-01','2023-12-30'),(2,1,'Periziahub Re-structure','Refactored a large PHP project into a clean directory structure.','2023-12-01','2023-12-30');
/*!40000 ALTER TABLE `jobseeker_projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobseeker_skills`
--

DROP TABLE IF EXISTS `jobseeker_skills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobseeker_skills` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jobseeker_id` int NOT NULL,
  `skill_name` varchar(100) DEFAULT NULL,
  `skill_level` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobseeker_skills`
--

LOCK TABLES `jobseeker_skills` WRITE;
/*!40000 ALTER TABLE `jobseeker_skills` DISABLE KEYS */;
INSERT INTO `jobseeker_skills` VALUES (1,1,'PHP','advanced'),(2,1,'JavaScript','intermediate'),(3,1,'PHP','advanced'),(4,1,'JavaScript','intermediate'),(5,1,'PHP','advanced'),(6,1,'JavaScript','intermediate');
/*!40000 ALTER TABLE `jobseeker_skills` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-05  9:08:47
