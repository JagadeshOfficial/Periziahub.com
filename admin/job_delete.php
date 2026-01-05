<?php
include('../config/db.php');
$del = $_GET['del'];



$query = mysqli_query($conn, "delete from all_jobs where job_id ='$del'");

if ($query) {
    echo "<script>alert('Record had been successfully Deleted!!')</script>";
    header('location:job_create.php');
} else {
    echo "<script>alert('Some error please try again')</script>";
}
