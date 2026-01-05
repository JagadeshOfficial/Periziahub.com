<?php
include("config/db.php");

function add_col($conn, $table, $col, $type)
{
    echo "Adding $col to $table... ";
    // MySQL 5.7+ doesn't support IF NOT EXISTS in ALTER TABLE ADD COLUMN directly in one standard command nicely across all versions, 
    // but we can check if it exists first.
    $check = mysqli_query($conn, "SHOW COLUMNS FROM $table LIKE '$col'");
    if (mysqli_num_rows($check) == 0) {
        $q = "ALTER TABLE $table ADD COLUMN $col $type";
        if (mysqli_query($conn, $q))
            echo "OK\n";
        else
            echo "Error: " . mysqli_error($conn) . "\n";
    } else {
        echo "Already exists\n";
    }
}

add_col($conn, 'jobseeker', 'skills', 'TEXT');
add_col($conn, 'jobseeker', 'resume', 'VARCHAR(255)');
add_col($conn, 'jobseeker', 'linkedin', 'VARCHAR(255)');
add_col($conn, 'jobseeker', 'github', 'VARCHAR(255)');
add_col($conn, 'jobseeker', 'portfolio', 'VARCHAR(255)');

echo "Database Update Complete.";
?>