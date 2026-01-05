<?php
include("config/db.php");
$sql = "SELECT * FROM job_apply ORDER BY id DESC LIMIT 5";
$result = mysqli_query($conn, $sql);
echo "Count: " . mysqli_num_rows($result) . "\n";
while ($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
?>