<?php
include('config/db.php');
$result = mysqli_query($conn, "SHOW COLUMNS FROM all_jobs");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . "\n";
    }
} else {
    echo "Error: " . mysqli_error($conn);
}
?>