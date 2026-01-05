<?php
include('../config/db.php');
$del = $_GET['del'];



$query = mysqli_query($conn, "delete from company where company_id ='$del'");

if ($query) {
    echo "alert('Record had been successfully Deleted!!')";
    header('location:create_company.php');
} else {
    echo "alert('Some error please try again')";
}
