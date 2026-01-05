<?php

include('../config/db.php');

$Company = $_POST['Company'];
$Description = $_POST['Description'];
$Admin = $_POST['Admin'];




$query = mysqli_query($conn, "insert into company(company, des,Admin)values('$Company','$Description','$Admin')");

if ($query) {
    echo 'Data has been successfully Inserted !';
} else {
    echo 'Some error please try again !';
}
