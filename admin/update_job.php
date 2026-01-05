<?php
include('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_id = $_POST['job_id'];
    $job_title = $_POST['job_title'];
    $description = $_POST['des'];
    $country = $_POST['country'];
    $state = $_POST['state'];
    $city = $_POST['city'];

    if ($job_id) {
        $query = "UPDATE all_jobs SET 
                  job_title = '$job_title',
                  des = '$description',
                  country = '$country',
                  state = '$state',
                  city = '$city'
                  WHERE job_id = '$job_id'";
        $result = mysqli_query($conn, $query);

        if ($result) {
            echo "Job updated successfully!";
        } else {
            echo "Error updating job: " . mysqli_error($conn);
        }
    } else {
        echo "Invalid Job ID. Update failed.";
    }
}
