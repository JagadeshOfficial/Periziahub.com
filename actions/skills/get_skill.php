<?php
include('../../config/db.php');

if (isset($_GET['id'])) {
    $skill_id = $_GET['id'];

    $sql = "SELECT * FROM jobseeker_skills WHERE id = $skill_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo json_encode($result->fetch_assoc());
    } else {
        echo json_encode([]);
    }
}
