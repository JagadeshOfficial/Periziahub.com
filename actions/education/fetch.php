<?php
session_start();
include('../../config/db.php'); // Ensure this connects to your database

$user_id = $_SESSION['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetchEducation'])) {
    $educationLevel = $_POST['educationLevel'] ?? '';

    $response = [
        'institution' => '',
        'start_date' => '',
        'end_date' => '',
        'grade' => '',
        'specialization' => ''
    ];

    if ($user_id && $educationLevel) {
        $query = "SELECT * FROM jobseeker_education WHERE jobseeker_id = ? AND level = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("is", $user_id, $educationLevel);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $response = $result->fetch_assoc();
        }

        $stmt->close();
    }

    $conn->close();
    echo json_encode($response);
    exit;
}
