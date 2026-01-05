<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['jobseeker_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access.']);
    exit();
}

$jobseeker_id = $_SESSION['jobseeker_id'];
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'fetch_profile':
        $query = mysqli_query($conn, "SELECT * FROM jobseeker WHERE id='$jobseeker_id'");
        $user = mysqli_fetch_assoc($query);
        echo json_encode(['status' => 'success', 'data' => $user]);
        break;

    case 'update_personal':
        $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
        $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
        $dob = mysqli_real_escape_string($conn, $_POST['dob']);
        $mobile = mysqli_real_escape_string($conn, $_POST['mobile_number']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        $inter_grade = mysqli_real_escape_string($conn, $_POST['inter_grade']);

        $img_update_sql = "";

        // Handle Profile Image Upload
        if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['profile_img']['name'];
            $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (in_array($file_ext, $allowed)) {
                $new_name = "profile_" . $jobseeker_id . "_" . time() . "." . $file_ext;
                // Folder path from this script's location (actions/profile/handler.php)
                // ../../uploads/profile_images/
                $upload_dir = "../../uploads/profile_images/";
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                if (move_uploaded_file($_FILES['profile_img']['tmp_name'], $upload_dir . $new_name)) {
                    // Store relative path from uploads folder, to match header logic: uploads/THIS_VALUE
                    // img column value: profile_images/filename.jpg
                    $db_path = "profile_images/" . $new_name;
                    $img_update_sql = ", img='$db_path'";
                }
            }
        }

        $sql = "UPDATE jobseeker SET first_name='$first_name', last_name='$last_name', dob='$dob', mobile_number='$mobile', address='$address', inter_grade='$inter_grade' $img_update_sql WHERE id='$jobseeker_id'";
        if (mysqli_query($conn, $sql)) {
            echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Update failed: ' . mysqli_error($conn)]);
        }
        break;

    case 'fetch_education':
        $query = mysqli_query($conn, "SELECT * FROM jobseeker_education WHERE jobseeker_id='$jobseeker_id'");
        $data = mysqli_fetch_all($query, MYSQLI_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $data]);
        break;

    case 'add_education':
        $inst = mysqli_real_escape_string($conn, $_POST['institution']);
        $level = mysqli_real_escape_string($conn, $_POST['education_level']);
        $spec = mysqli_real_escape_string($conn, $_POST['specialization']);
        $start = mysqli_real_escape_string($conn, $_POST['start_date']);
        $end = mysqli_real_escape_string($conn, $_POST['end_date']);
        $grade = mysqli_real_escape_string($conn, $_POST['grade']);

        $sql = "INSERT INTO jobseeker_education (jobseeker_id, education_level, institution, specialization, start_date, end_date, grade) VALUES ('$jobseeker_id', '$level', '$inst', '$spec', '$start', '$end', '$grade')";
        if (mysqli_query($conn, $sql))
            echo json_encode(['status' => 'success', 'message' => 'Education added successfully.']);
        else
            echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
        break;

    case 'delete_education':
        $id = $_POST['id'];
        mysqli_query($conn, "DELETE FROM jobseeker_education WHERE id='$id' AND jobseeker_id='$jobseeker_id'");
        echo json_encode(['status' => 'success', 'message' => 'Deleted successfully.']);
        break;

    // --- EXPERIENCE ---
    case 'fetch_experience':
        $query = mysqli_query($conn, "SELECT * FROM jobseeker_experience WHERE jobseeker_id='$jobseeker_id' ORDER BY end_date DESC");
        $data = mysqli_fetch_all($query, MYSQLI_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $data]);
        break;

    case 'add_experience':
        $company = mysqli_real_escape_string($conn, $_POST['company_name']);
        $title = mysqli_real_escape_string($conn, $_POST['job_title']);
        $start = mysqli_real_escape_string($conn, $_POST['start_date']);
        $end = mysqli_real_escape_string($conn, $_POST['end_date']);
        $desc = mysqli_real_escape_string($conn, $_POST['job_description']);

        $sql = "INSERT INTO jobseeker_experience (jobseeker_id, company_name, job_title, start_date, end_date, job_description) VALUES ('$jobseeker_id', '$company', '$title', '$start', '$end', '$desc')";
        if (mysqli_query($conn, $sql))
            echo json_encode(['status' => 'success', 'message' => 'Experience added.']);
        else
            echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
        break;

    case 'delete_experience':
        $id = $_POST['id'];
        mysqli_query($conn, "DELETE FROM jobseeker_experience WHERE id='$id' AND jobseeker_id='$jobseeker_id'");
        echo json_encode(['status' => 'success', 'message' => 'Deleted successfully.']);
        break;

    // --- PROJECTS ---
    case 'fetch_projects':
        $query = mysqli_query($conn, "SELECT * FROM jobseeker_projects WHERE jobseeker_id='$jobseeker_id'");
        $data = mysqli_fetch_all($query, MYSQLI_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $data]);
        break;

    case 'add_project':
        $name = mysqli_real_escape_string($conn, $_POST['project_name']);
        $desc = mysqli_real_escape_string($conn, $_POST['project_description']);
        $start = mysqli_real_escape_string($conn, $_POST['start_date']);
        $end = mysqli_real_escape_string($conn, $_POST['end_date']);

        $sql = "INSERT INTO jobseeker_projects (jobseeker_id, project_name, project_description, start_date, end_date) VALUES ('$jobseeker_id', '$name', '$desc', '$start', '$end')";
        if (mysqli_query($conn, $sql))
            echo json_encode(['status' => 'success', 'message' => 'Project added.']);
        else
            echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
        break;

    case 'delete_project':
        $id = $_POST['id'];
        mysqli_query($conn, "DELETE FROM jobseeker_projects WHERE id='$id' AND jobseeker_id='$jobseeker_id'");
        echo json_encode(['status' => 'success', 'message' => 'Deleted successfully.']);
        break;

    // --- SKILLS & SOCIAL ---
    case 'fetch_meta':
        $query = mysqli_query($conn, "SELECT skills, linkedin, github, portfolio, resume FROM jobseeker WHERE id='$jobseeker_id'");
        $data = mysqli_fetch_assoc($query);
        echo json_encode(['status' => 'success', 'data' => $data]);
        break;

    case 'update_meta':
        $skills = mysqli_real_escape_string($conn, $_POST['skills']);
        $linkedin = mysqli_real_escape_string($conn, $_POST['linkedin']);
        $github = mysqli_real_escape_string($conn, $_POST['github']);
        $portfolio = mysqli_real_escape_string($conn, $_POST['portfolio']);

        $sql = "UPDATE jobseeker SET skills='$skills', linkedin='$linkedin', github='$github', portfolio='$portfolio' WHERE id='$jobseeker_id'";
        if (mysqli_query($conn, $sql))
            echo json_encode(['status' => 'success', 'message' => 'Details updated.']);
        else
            echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
        break;

    case 'update_education':
        $id = $_POST['id'];
        $inst = mysqli_real_escape_string($conn, $_POST['institution']);
        $level = mysqli_real_escape_string($conn, $_POST['education_level']);
        $spec = mysqli_real_escape_string($conn, $_POST['specialization']);
        $start = mysqli_real_escape_string($conn, $_POST['start_date']);
        $end = mysqli_real_escape_string($conn, $_POST['end_date']);
        $grade = mysqli_real_escape_string($conn, $_POST['grade']);

        $sql = "UPDATE jobseeker_education SET education_level='$level', institution='$inst', specialization='$spec', start_date='$start', end_date='$end', grade='$grade' WHERE id='$id' AND jobseeker_id='$jobseeker_id'";
        if (mysqli_query($conn, $sql))
            echo json_encode(['status' => 'success', 'message' => 'Education updated.']);
        else
            echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
        break;

    // ...

    case 'update_experience':
        $id = $_POST['id'];
        $company = mysqli_real_escape_string($conn, $_POST['company_name']);
        $title = mysqli_real_escape_string($conn, $_POST['job_title']);
        $start = mysqli_real_escape_string($conn, $_POST['start_date']);
        $end = mysqli_real_escape_string($conn, $_POST['end_date']);
        $desc = mysqli_real_escape_string($conn, $_POST['job_description']);

        $sql = "UPDATE jobseeker_experience SET company_name='$company', job_title='$title', start_date='$start', end_date='$end', job_description='$desc' WHERE id='$id' AND jobseeker_id='$jobseeker_id'";
        if (mysqli_query($conn, $sql))
            echo json_encode(['status' => 'success', 'message' => 'Experience updated.']);
        else
            echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
        break;

    // ...

    case 'update_project':
        $id = $_POST['id'];
        $name = mysqli_real_escape_string($conn, $_POST['project_name']);
        $desc = mysqli_real_escape_string($conn, $_POST['project_description']);
        $start = mysqli_real_escape_string($conn, $_POST['start_date']);
        $end = mysqli_real_escape_string($conn, $_POST['end_date']);

        $sql = "UPDATE jobseeker_projects SET project_name='$name', project_description='$desc', start_date='$start', end_date='$end' WHERE id='$id' AND jobseeker_id='$jobseeker_id'";
        if (mysqli_query($conn, $sql))
            echo json_encode(['status' => 'success', 'message' => 'Project updated.']);
        else
            echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
        break;
    case 'upload_resume':
        if (isset($_FILES['resume_file']) && $_FILES['resume_file']['error'] == 0) {
            $target_dir = "../../uploads/resumes/";
            if (!file_exists($target_dir))
                mkdir($target_dir, 0777, true);

            $file_ext = pathinfo($_FILES["resume_file"]["name"], PATHINFO_EXTENSION);
            $new_name = "resume_" . $jobseeker_id . "_" . time() . "." . $file_ext;
            $target_file = $target_dir . $new_name;

            if (move_uploaded_file($_FILES["resume_file"]["tmp_name"], $target_file)) {
                $resume_path = "uploads/resumes/" . $new_name;
                mysqli_query($conn, "UPDATE jobseeker SET resume='$resume_path' WHERE id='$jobseeker_id'");
                echo json_encode(['status' => 'success', 'message' => 'Resume uploaded successfully.', 'path' => $resume_path]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to upload file.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No file selected.']);
        }
        break;
}
?>