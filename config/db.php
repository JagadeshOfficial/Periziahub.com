<?php
// Smart Database Connection
$host = "localhost";

// Detect Environment
// If we are on Localhost (127.0.0.1 or ::1)
if ($_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['HTTP_HOST'] == '127.0.0.1') {
    $user = "root";
    $password = "Sivani@123";
    $database = "periziahub";
} else {
    // WebSpaceKit Server Credentials
    $user = "judicial_wp23";
    $password = "Myblog@258";
    $database = "judicial_periziahub";
}

// Enable error reporting to catch connection failures as Exceptions
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($host, $user, $password, $database);
} catch (mysqli_sql_exception $e) {
    // If it crashes, show a helpful message instead of a generic 500 error
    die("<h2>Database Connection Failed</h2>
         <p><strong>Error:</strong> " . $e->getMessage() . "</p>
         <p><strong>Checking:</strong> $user @ $host -> Database: $database</p>
         <p>Please verifying your Username and Password are correct in CPanel.</p>");
}
?>