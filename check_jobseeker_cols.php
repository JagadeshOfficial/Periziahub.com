<?php
include('config/db.php');
$result = mysqli_query($conn, "SHOW COLUMNS FROM jobseeker");
while ($row = mysqli_fetch_array($result)) {
    echo $row['Field'] . "\n";
}
?>