<?php
include('../config/db.php');

$id = $_POST['id'];
$category = mysqli_real_escape_string($conn, $_POST['category']);
$des = mysqli_real_escape_string($conn, $_POST['des']);

$query = mysqli_query($conn, "update job_category set category='$category', des='$des' where id='$id'");

if ($query) {
    echo "Success";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>