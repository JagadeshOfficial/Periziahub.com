<?php
include('config/db.php');

$queries = [
    "ALTER TABLE all_jobs ADD COLUMN job_type VARCHAR(50) DEFAULT 'Full Time'",
    "ALTER TABLE all_jobs ADD COLUMN salary_min VARCHAR(50) DEFAULT NULL",
    "ALTER TABLE all_jobs ADD COLUMN salary_max VARCHAR(50) DEFAULT NULL",
    "ALTER TABLE all_jobs ADD COLUMN experience VARCHAR(50) DEFAULT NULL",
    "ALTER TABLE all_jobs ADD COLUMN deadline DATE DEFAULT NULL"
];

foreach ($queries as $sql) {
    if (mysqli_query($conn, $sql)) {
        echo "Successfully executed: $sql\n";
    } else {
        echo "Error execution (might be already exists): $sql - " . mysqli_error($conn) . "\n";
    }
}
?>