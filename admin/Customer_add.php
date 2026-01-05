<?php

include('../config/db.php');

$email = $_POST['email'];
$username = $_POST['Username'];
$Password = $_POST['Password'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$admin_type = $_POST['admin_type'];



$query = mysqli_query($conn, "insert into admin_login(admin_email, admin_pass, admin_username, first_name, last_name, admin_type)values('$email','$username','$Password','$first_name','$last_name','$admin_type')");

if ($query) {
    echo 'Data has been successfully Inserted !';
} else {
    echo 'Some error please try again !';
}
