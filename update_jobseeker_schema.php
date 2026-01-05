<?php
include('config/db.php');

$sql = "ALTER TABLE jobseeker 
        ADD COLUMN token VARCHAR(255) NULL, 
        ADD COLUMN is_verified TINYINT(1) DEFAULT 0";

if (mysqli_query($conn, $sql)) {
    echo "Columns added successfully";
} else {
    echo "Error adding columns: " . mysqli_error($conn);
}
?>