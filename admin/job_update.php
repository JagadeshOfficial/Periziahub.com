<?php
include('../config/db.php');

$job_id = $_POST['job_id'];
$job_title = $_POST['job_title'];
$des = $_POST['Description'];
$country = $_POST['country'];
$state = $_POST['state'];
$city = $_POST['city'];
$category = $_POST['category'];
$Keyword = $_POST['Keyword'];
$job_type = $_POST['job_type'];
$salary_min = $_POST['salary_min'];
$salary_max = $_POST['salary_max'];
$experience = $_POST['experience'];
$deadline = $_POST['deadline'];

$query = "UPDATE all_jobs SET 
    job_title='$job_title', 
    des='$des', 
    country='$country', 
    state='$state', 
    city='$city', 
    category='$category',
    Keyword='$Keyword',
    job_type='$job_type',
    salary_min='$salary_min',
    salary_max='$salary_max',
    experience='$experience',
    deadline='$deadline'
    WHERE job_id='$job_id'";

$sql = mysqli_query($conn, $query);

if ($sql) {
    echo "Success";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>