<?php
include('config/db.php');

$id = $_GET['id'];
$query = "SELECT * FROM jobseeker_education WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$education = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Education</title>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fc;
            color: #333;
            padding: 20px;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Form Container */
        .form-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Form Fields */
        form label {
            font-size: 14px;
            color: #555;
            margin-bottom: 5px;
            display: block;
        }

        form input,
        form select,
        form button {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        form input:focus,
        form select:focus,
        form button:focus {
            border-color: #3498db;
        }

        form button {
            background-color: #3498db;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background-color: #2980b9;
        }

        /* Responsive Design */
        @media screen and (max-width: 768px) {
            .form-container {
                padding: 20px;
            }

            form input,
            form select,
            form button {
                font-size: 16px;
                padding: 14px;
            }
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header .home-btn,
        .header .logout-btn {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .header .home-btn:hover,
        .header .logout-btn:hover {
            background-color: #2980b9;
        }
    </style>
</head>

<body>

    <!-- Header with Home and Logout buttons -->
    <div class="header">
        <a href="my_profile.php" class="home-btn">Back</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    <div class="form-container">
        <h2>Edit Education</h2>
        <form action="actions/education/update.php" method="POST">
            <input type="hidden" name="id" value="<?= $education['id'] ?>">

            <label>Education Level:</label>
            <select name="education_level">
                <option value="ssc" <?= $education['education_level'] == 'ssc' ? 'selected' : '' ?>>SSC</option>
                <option value="intermediate" <?= $education['education_level'] == 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                <option value="graduation" <?= $education['education_level'] == 'graduation' ? 'selected' : '' ?>>Graduation</option>
                <option value="postGraduation" <?= $education['education_level'] == 'postGraduation' ? 'selected' : '' ?>>Post Graduation</option>
            </select>

            <label>Institution:</label>
            <input type="text" name="institution" value="<?= $education['institution'] ?>" required>

            <label>Start Date:</label>
            <input type="date" name="start_date" value="<?= $education['start_date'] ?>">

            <label>End Date:</label>
            <input type="date" name="end_date" value="<?= $education['end_date'] ?>">

            <label>Grade:</label>
            <input type="text" name="grade" value="<?= $education['grade'] ?>">

            <label>Specialization:</label>
            <input type="text" name="specialization" value="<?= $education['specialization'] ?>">

            <button type="submit">Update</button>
        </form>
    </div>

</body>

</html>
