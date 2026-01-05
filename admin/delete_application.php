<?php
include('../config/db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM job_apply WHERE id = '$id'"; // Use explicit id column to delete specific application

    if (mysqli_query($conn, $sql)) {
        header('Location: applied_jobs.php');
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header('Location: applied_jobs.php');
}
?>