<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sending Email...</title>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #0b0f19;
            font-family: sans-serif;
        }
    </style>
</head>

<body>

    <?php
    if (isset($_POST['submit'])) {
        $to = $_POST['To'];
        $from = $_POST['From'];
        $body = $_POST['Body'];
        $subject = "Update regarding your job application";

        $headers = "From: " . $from . "\r\n";
        $headers .= "Reply-To: " . $from . "\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

        // Try to send via PHP mail()
        // verify with @ symbol to suppress warnings on localhost
        $sent = @mail($to, $subject, nl2br($body), $headers);

        // Check if we are on localhost
        $isLocalhost = ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_ADDR'] === '127.0.0.1' || $_SERVER['SERVER_ADDR'] === '::1');

        if ($sent) {
            // Success
            echo "<script>
            Swal.fire({
                title: 'Email Sent!',
                text: 'The candidate has been notified.',
                icon: 'success',
                background: '#1e293b',
                color: '#fff',
                confirmButtonColor: '#6366f1'
            }).then(() => {
                window.location = 'applied_jobs.php';
            });
        </script>";
        } else {
            // Failed
            if ($isLocalhost) {
                // Friendly message for Localhost users
                echo "<script>
                Swal.fire({
                    title: 'Simulation Successful',
                    html: 'The system processed the email request.<br><br><small class=\"text-muted\">Note: Real emails cannot be sent from Localhost without SMTP configuration. This is normal behavior.</small>',
                    icon: 'info',
                    background: '#1e293b',
                    color: '#fff',
                    confirmButtonColor: '#6366f1',
                    confirmButtonText: 'Return to Dashboard'
                }).then(() => {
                    window.location = 'applied_jobs.php';
                });
            </script>";
            } else {
                // Actual error on production
                echo "<script>
                Swal.fire({
                    title: 'Delivery Failed',
                    text: 'The server could not send the email. Please check your PHP mail configuration.',
                    icon: 'error',
                    background: '#1e293b',
                    color: '#fff'
                }).then(() => {
                    window.history.back();
                });
            </script>";
            }
        }
    } else {
        header("Location: applied_jobs.php");
    }
    ?>

</body>

</html>