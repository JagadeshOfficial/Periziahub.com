<?php
session_start();
include('../config/db.php');

// Check if the user is logged in as admin
if (!isset($_SESSION['admin_loggedin'])) {
    header('Location: admin_login.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // First, get student email to handle related data if necessary 
    // (though usually we just delete the student)
    $check = mysqli_query($conn, "SELECT email FROM jobseeker WHERE id = '$id'");

    if (mysqli_num_rows($check) > 0) {
        $student = mysqli_fetch_assoc($check);
        $email = $student['email'];

        // Performance purge: Delete from jobseeker table
        $delete_query = mysqli_query($conn, "DELETE FROM jobseeker WHERE id = '$id'");

        if ($delete_query) {
            // Success redirect with toast-ready parameter
            header("Location: students.php?purge=success");
        } else {
            // Error redirect
            header("Location: students.php?purge=error");
        }
    } else {
        header("Location: students.php?purge=notfound");
    }
} else {
    header("Location: students.php");
}
exit();
?>