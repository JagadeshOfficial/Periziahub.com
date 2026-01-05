<?php
ini_set('display_errors', 0);
header('Content-Type: application/json');
include("../../config/db.php");
include("../../includes/smtp_mailer.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $mobile_number = mysqli_real_escape_string($conn, $_POST['mobile_number']);

    // Check if email already exists
    $check_email_query = "SELECT * FROM jobseeker WHERE email = '$email'";
    $result = mysqli_query($conn, $check_email_query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if ($row['is_verified'] == 0) {
            echo json_encode(['status' => 'error', 'message' => 'Account exists but is not verified. Please check your email.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Email is already registered.']);
        }
    } else {
        // Generate Token
        $token = bin2hex(random_bytes(50));

        // Insert data with is_verified = 0
        $query = "INSERT INTO jobseeker (email, password, first_name, last_name, dob, mobile_number, token, is_verified) 
                  VALUES ('$email', '$password', '$first_name', '$last_name', '$dob', '$mobile_number', '$token', 0)";

        if (mysqli_query($conn, $query)) {
            // Send Verification Email
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
            $domain = $_SERVER['HTTP_HOST'];
            $verify_link = "$protocol://$domain/verify_account.php?token=$token";

            $to = $email;
            $subject = "Verify Your Periziahub Account";

            // Professional HTML Email Template
            $message = '
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: "Arial", sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
                    .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
                    .header { background-color: #0b0f19; padding: 40px 20px; text-align: center; }
                    .header h1 { color: #ffffff; margin: 0; font-size: 24px; letter-spacing: 1px; }
                    .content { padding: 40px 30px; text-align: center; color: #333333; }
                    .btn { display: inline-block; padding: 15px 30px; background-color: #6366f1; color: #ffffff; text-decoration: none; border-radius: 50px; font-weight: bold; margin-top: 20px; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4); }
                    .footer { background-color: #f9fafb; padding: 20px; text-align: center; font-size: 12px; color: #9ca3af; }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="header">
                        <h1>PERIZIAHUB</h1>
                    </div>
                    <div class="content">
                        <h2>Welcome, ' . $first_name . '!</h2>
                        <p>Thank you for joining Periziahub. To start your professional journey, please verify your email address by clicking the button below.</p>
                        <a href="' . $verify_link . '" class="btn">Verify My Account</a>
                        <p style="margin-top: 30px; font-size: 14px; color: #666;">If the button doesnt work, copy and paste this link into your browser:<br><a href="' . $verify_link . '" style="color: #6366f1;">' . $verify_link . '</a></p>
                    </div>
                    <div class="footer">
                        &copy; ' . date("Y") . ' Periziahub. All rights reserved.
                    </div>
                </div>
            </body>
            </html>
            ';

            // Send via Custom SMTP
            $send_result = send_gmail_smtp($to, $subject, $message);

            if ($send_result === true) {
                echo json_encode(['status' => 'success', 'message' => 'Registration Successful! Please check your email to verify.']);
            } else {
                // Fallback log
                $debug_file = '../../last_email.html';
                file_put_contents($debug_file, $message);
                echo json_encode(['status' => 'success', 'message' => 'Registration Successful! Please check your email to verify your account.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($conn)]);
        }
    }
}
?>