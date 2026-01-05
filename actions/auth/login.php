<?php
ini_set('display_errors', 0);
header('Content-Type: application/json');
session_start();
include("../../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['Password']);

    $query = mysqli_query($conn, "SELECT * FROM jobseeker WHERE email='$email'");

    if ($query && mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);

        // Security note: In a real app, use password_verify() with hashed passwords.
        if ($pass == $row['password']) {
            if ($row['is_verified'] == 0) {
                echo json_encode(['status' => 'error', 'message' => 'Please verify your email before logging in. Check your inbox (or last_email.html on localhost).']);
            } else {
                $_SESSION['email'] = $email;
                $_SESSION['jobseeker_id'] = $row['id'];
                echo json_encode(['status' => 'success', 'message' => 'Login successful!']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Incorrect password.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Email not found.']);
    }
}
?>