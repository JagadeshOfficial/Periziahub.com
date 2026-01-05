<?php
// Database connection
$connection = new mysqli("localhost", "root", "Sivani@123", "periziahub");

// Check database connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Initialize variables for the user's current data
$firstName = $lastName = $dob = $fresher = $mobile = $email = $address = $userImage = '';

// Assume user ID is 1 for this example (Replace with actual user ID)
$userId = 1;

// Fetch current user details from the database
$query = "SELECT * FROM jobseeker WHERE id = ?";
if ($stmt = $connection->prepare($query)) {
    $stmt->bind_param("i", $userId);  // Bind user ID to the prepared statement
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $firstName = $row['first_name'];
        $lastName = $row['last_name'];
        $dob = $row['dob'];
        $fresher = $row['inter_grade'];
        $mobile = $row['mobile_number'];
        $email = $row['email'];
        $address = $row['address'];
        $userImage = $row['img'];
    }
    $stmt->close();
}

// Handle form submission (image and profile data update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize form data
    $firstName = mysqli_real_escape_string($connection, $_POST['firstName']);
    $lastName = mysqli_real_escape_string($connection, $_POST['lastName']);
    $dob = mysqli_real_escape_string($connection, $_POST['dob']);
    $fresher = mysqli_real_escape_string($connection, $_POST['fresher']);
    $mobile = mysqli_real_escape_string($connection, $_POST['mobile']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $address = mysqli_real_escape_string($connection, $_POST['address']);

    // Handle image upload if there's a file
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageName = $_FILES['image']['name'];
        $imageTmpName = $_FILES['image']['tmp_name'];
        $imageExtension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageExtension, $allowedExtensions)) {
            $newImageName = uniqid('', true) . '.' . $imageExtension;
            $uploadDir = 'uploads/';
            $uploadPath = $uploadDir . $newImageName;

            if (move_uploaded_file($imageTmpName, $uploadPath)) {
                // Update the user's profile image in the database
                $updateQuery = "UPDATE jobseeker SET img = ? WHERE id = ?";
                if ($stmt = $connection->prepare($updateQuery)) {
                    $stmt->bind_param("si", $newImageName, $userId);  // Bind image name and user ID
                    $stmt->execute();
                }
            }
        }
    }

    // Update the user's profile information in the database
    $updateQuery = "UPDATE jobseeker SET first_name = ?, last_name = ?, dob = ?, inter_grade = ?, mobile_number = ?, email = ?, address = ? WHERE id = ?";
    if ($stmt = $connection->prepare($updateQuery)) {
        $stmt->bind_param("sssssssi", $firstName, $lastName, $dob, $fresher, $mobile, $email, $address, $userId); // Bind user ID
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            // Success - Profile updated
            echo "<script>alert('Profile updated successfully!'); window.location.href = 'my_profile.php';</script>";
        } else {
            // No changes were made
            echo "<script>alert('No changes were made.'); window.location.href = 'my_profile.php';</script>";
        }

        $stmt->close();
    }

    $connection->close();
}
