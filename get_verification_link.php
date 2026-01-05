<?php
include('config/db.php');

$query = "SELECT * FROM jobseeker ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
    $token = $row['token'];
    $email = $row['email'];
    if ($token) {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
        $domain = $_SERVER['HTTP_HOST'];
        $link = "$protocol://$domain/verify_account.php?token=$token";

        echo "<h1>Debug Verification Link</h1>";
        echo "<p>Most recent user: <strong>$email</strong></p>";
        echo "<p>Click this link to verify:</p>";
        echo "<a href='$link' style='font-size: 20px; background: #6366f1; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Verify Account Now</a>";
        echo "<p style='margin-top:20px'>Token: $token</p>";
    } else {
        echo "Last user has no token.";
    }
} else {
    echo "No users found.";
}
?>