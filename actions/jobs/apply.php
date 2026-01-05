<?php
// Actions/jobs/apply.php - Debug Version
ob_start();
session_start();
include("../../config/db.php");
header('Content-Type: application/json');

$logFile = 'apply_trace.txt';
file_put_contents($logFile, "\n--- Req: " . date('Y-m-d H:i:s') . " ---\n", FILE_APPEND);

if (!isset($_SESSION['email'])) {
    ob_clean();
    echo json_encode(['status' => 'error', 'message' => 'You must be logged in.']);
    file_put_contents($logFile, "Error: Not logged in.\n", FILE_APPEND);
    exit;
}

$job_id = isset($_POST['job_id']) ? (int) $_POST['job_id'] : 0;
$job_seeker_email = $_SESSION['email'];

file_put_contents($logFile, "User: $job_seeker_email, Job ID: $job_id\n", FILE_APPEND);

if ($job_id <= 0) {
    ob_clean();
    echo json_encode(['status' => 'error', 'message' => 'Invalid Job ID.']);
    file_put_contents($logFile, "Error: Invalid Job ID.\n", FILE_APPEND);
    exit;
}

// 1. Check Previous
$check = mysqli_query($conn, "SELECT id FROM job_apply WHERE job_seeker = '$job_seeker_email' AND id_job = '$job_id'");
if (mysqli_num_rows($check) > 0) {
    ob_clean();
    echo json_encode(['status' => 'error', 'message' => 'You have already applied.']);
    file_put_contents($logFile, "Error: Already applied.\n", FILE_APPEND);
    exit;
}

// 2. Fetch Details
$user_q = mysqli_query($conn, "SELECT * FROM jobseeker WHERE email = '$job_seeker_email'");
$user = mysqli_fetch_assoc($user_q);
if (!$user) {
    ob_clean();
    echo json_encode(['status' => 'error', 'message' => 'Profile not found.']);
    file_put_contents($logFile, "Error: User profile not found.\n", FILE_APPEND);
    exit;
}

// 3. Insert
$f_name = mysqli_real_escape_string($conn, $user['first_name']);
$l_name = mysqli_real_escape_string($conn, $user['last_name']);
$dob = mysqli_real_escape_string($conn, $user['dob']);
$mobile = mysqli_real_escape_string($conn, $user['mobile_number']);
$resume = mysqli_real_escape_string($conn, $user['resume']);

if (empty($resume)) {
    // Optional: Warning about empty resume
    file_put_contents($logFile, "Warning: Resume column empty.\n", FILE_APPEND);
}

$sql = "INSERT INTO job_apply (first_name, last_name, dob, file, id_job, job_seeker, mobile_number) 
        VALUES ('$f_name', '$l_name', '$dob', '$resume', '$job_id', '$job_seeker_email', '$mobile')";

if (mysqli_query($conn, $sql)) {
    ob_clean();
    echo json_encode(['status' => 'success', 'message' => 'Application submitted successfully!']);
    file_put_contents($logFile, "Success: Application saved.\n", FILE_APPEND);
} else {
    $err = mysqli_error($conn);
    ob_clean();
    echo json_encode(['status' => 'error', 'message' => 'DB Error: ' . $err]);
    file_put_contents($logFile, "Error: SQL Failed - $err\n", FILE_APPEND);
}
exit;
?>