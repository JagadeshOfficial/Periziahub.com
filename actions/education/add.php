<?php
include('../../config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jobseeker_id = $_POST['jobseeker_id'];
    $education_level = $_POST['education_level'];
    $institution = $_POST['institution'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $grade = $_POST['grade'];
    $specialization = $_POST['specialization'];

    $query = "INSERT INTO jobseeker_education (jobseeker_id, education_level, institution, start_date, end_date, grade, specialization)
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issssss", $jobseeker_id, $education_level, $institution, $start_date, $end_date, $grade, $specialization);

    if ($stmt->execute()) {
        header("Location: my_profile.php");
    } else {
        echo "Error: " . $stmt->error;
    }
}
