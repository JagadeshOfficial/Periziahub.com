<?php
include("config/db.php");
// Check jobseeker structure
$result = mysqli_query($conn, "DESCRIBE jobseeker");
while ($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
// Check a sample user
$email = 'jagadeswararaovana@gmail.com';
$u = mysqli_query($conn, "SELECT * FROM jobseeker WHERE email='$email'");
$user = mysqli_fetch_assoc($u);
print_r($user);
?>