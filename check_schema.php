<?php
include("config/db.php");

function show_cols($conn, $table)
{
    echo "TABLE: $table\n";
    $q = mysqli_query($conn, "SHOW COLUMNS FROM $table");
    if (!$q) {
        echo "Table $table not found.\n";
        return;
    }
    while ($c = mysqli_fetch_assoc($q)) {
        echo "  " . $c['Field'] . " (" . $c['Type'] . ")\n";
    }
    echo "\n";
}

show_cols($conn, 'jobseeker');
show_cols($conn, 'jobseeker_education');
show_cols($conn, 'jobseeker_experience');
show_cols($conn, 'jobseeker_projects');
echo "DONE";
?>