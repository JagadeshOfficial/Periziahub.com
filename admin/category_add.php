<?php
include('../config/db.php');

header('Content-Type: application/json'); // Set response type to JSON

$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $Description = mysqli_real_escape_string($conn, $_POST['Description']);

    if (!empty($category) && !empty($Description)) {
        // Check for duplicates
        $check_stmt = $conn->prepare("SELECT id FROM job_category WHERE category = ?");
        $check_stmt->bind_param("s", $category);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $response = ['status' => 'error', 'message' => 'This Job Category already exists!'];
            $check_stmt->close();
        } else {
            $check_stmt->close();
            // Proceed with insertion
            $stmt = $conn->prepare("INSERT INTO job_category (category, des) VALUES (?, ?)");
            $stmt->bind_param("ss", $category, $Description);

            if ($stmt->execute()) {
                $response = ['status' => 'success', 'message' => 'Data has been successfully inserted!'];
            } else {
                error_log($stmt->error); // Log error for debugging
                $response = ['status' => 'error', 'message' => 'Some error occurred. Please try again!'];
            }
            $stmt->close();
        }
    } else {
        $response = ['status' => 'error', 'message' => 'All fields are required!'];
    }
} else {
    $response = ['status' => 'error', 'message' => 'Invalid request method!'];
}

echo json_encode($response);
