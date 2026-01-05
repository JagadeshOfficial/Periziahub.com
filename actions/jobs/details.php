<?php
ob_start(); // Start output buffering
include("../../config/db.php");

header('Content-Type: application/json'); // Ensure correct header

$job_id = (int) ($_GET['id'] ?? 0);
$response = [];

if ($job_id > 0) {
    // Modified query: Removed company.des (unused), added alias for clarity
    $sql = "SELECT all_jobs.*, company.company as company_name 
            FROM all_jobs 
            LEFT JOIN company ON all_jobs.customer_email = company.admin 
            WHERE all_jobs.job_id = $job_id";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        $job = mysqli_fetch_assoc($query);
        if ($job) {
            // Check if user has applied
            $has_applied = false;
            if (session_status() === PHP_SESSION_NONE)
                session_start();

            if (isset($_SESSION['email'])) {
                $email = $_SESSION['email'];
                $check_sql = "SELECT id FROM job_apply WHERE job_seeker = '$email' AND id_job = '$job_id'";
                $check_res = mysqli_query($conn, $check_sql);
                if ($check_res && mysqli_num_rows($check_res) > 0) {
                    $has_applied = true;
                }
            }
            $job['has_applied'] = $has_applied;

            $response = ['status' => 'success', 'data' => $job];
        } else {
            $response = ['status' => 'error', 'message' => 'Job not found in DB for ID: ' . $job_id];
            file_put_contents('debug_log.txt', "Job not found: $job_id\n", FILE_APPEND);
        }
    } else {
        $err = mysqli_error($conn);
        $response = ['status' => 'error', 'message' => 'Database Query Error: ' . $err];
        file_put_contents('debug_log.txt', "Query Error: $err\n", FILE_APPEND);
    }
} else {
    $response = ['status' => 'error', 'message' => 'Invalid Job ID.'];
}

ob_clean(); // Clear any unwanted output (warnings/errors)
echo json_encode($response);
?>