<?php
include('../../config/db.php');


$id = $_GET['id'];
$query = "DELETE FROM jobseeker_education WHERE id=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: my_profile.php");
