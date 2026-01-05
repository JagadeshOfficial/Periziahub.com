<?php
include('../config/db.php');

$id = $_POST['id'];
$company = $_POST['company'];
$des = $_POST['des'];
$admin = $_POST['admin'];

$query = mysqli_query($conn, "update company set company='$company', des='$des', admin='$admin' where company_id='$id'");

if ($query) {
    echo "Success";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>