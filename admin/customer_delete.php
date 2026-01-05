<?php
include('../config/db.php');
$del=$_GET['del'];



$query=mysqli_query($conn, "delete from admin_login where id ='$del'");

if($query){
    echo "<script>alert('Record had been successfully Deleted!!')</script>";
    header('location:Customers.php');
}else{
    echo "<script>alert('Some error please try again')</script>";

}

?>
