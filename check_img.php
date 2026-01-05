<?php
include("config/db.php");
$email = 'jagadeswararaovana@gmail.com';
$u = mysqli_query($conn, "SELECT img, first_name FROM jobseeker WHERE email='$email'");
$user = mysqli_fetch_assoc($u);
echo "Image Column: " . $user['img'] . "\n";
?>