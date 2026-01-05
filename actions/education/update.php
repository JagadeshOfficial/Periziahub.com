<?php
include('../../config/db.php');


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $education_level = $_POST['education_level'];
    $institution = $_POST['institution'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $grade = $_POST['grade'];
    $specialization = $_POST['specialization'];

    $query = "UPDATE jobseeker_education SET education_level=?, institution=?, start_date=?, end_date=?, grade=?, specialization=? WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssssi", $education_level, $institution, $start_date, $end_date, $grade, $specialization, $id);

    if ($stmt->execute()) {
        header("Location: my_profile.php");
    }
}
