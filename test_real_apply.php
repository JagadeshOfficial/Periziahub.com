<?php
// Test script to verify apply.php logic
session_start();
$_SESSION['email'] = 'jagadeswararaovana@gmail.com'; // Valid user
$_POST['job_id'] = 9;

chdir('actions/jobs'); // Move to correct dir so Includes work
ob_start();
include 'apply.php';
$output = ob_get_clean();

echo "Raw Output: " . $output . "\n";
?>