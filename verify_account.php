<?php
session_start();
include("config/db.php");
include("includes/header.php");

$message = "";
$status = "";

if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);

    // Check if token exists
    $query = "SELECT * FROM jobseeker WHERE token='$token' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($row['is_verified'] == 1) {
            $status = "info";
            $message = "Your account is already verified. You can log in now.";
        } else {
            $update_query = "UPDATE jobseeker SET is_verified='1' WHERE token='$token'";
            if (mysqli_query($conn, $update_query)) {
                $status = "success";
                $message = "Your email has been successfully verified! You can now access your dashboard.";
            } else {
                $status = "error";
                $message = "Verification failed due to a system error. Please try again later.";
            }
        }
    } else {
        $status = "error";
        $message = "Invalid or expired verification link.";
    }
} else {
    $status = "error";
    $message = "No verification token provided.";
}
?>

<section class="auth-section d-flex align-items-center justify-content-center"
    style="min-height: 80vh; background: #0b0f19;">
    <div class="auth-card-premium text-center p-5 animate__animated animate__fadeInUp"
        style="max-width: 500px; width: 100%; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.03);">
        <div class="mb-4">
            <?php if ($status == 'success'): ?>
                <div class="icon-circle bg-success bg-opacity-10 text-success mx-auto d-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px; border-radius: 50%; font-size: 2rem;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="text-white fw-bold mb-2">Verified!</h2>
            <?php elseif ($status == 'info'): ?>
                <div class="icon-circle bg-info bg-opacity-10 text-info mx-auto d-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px; border-radius: 50%; font-size: 2rem;">
                    <i class="fas fa-info-circle"></i>
                </div>
                <h2 class="text-white fw-bold mb-2">Notice</h2>
            <?php else: ?>
                <div class="icon-circle bg-danger bg-opacity-10 text-danger mx-auto d-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px; border-radius: 50%; font-size: 2rem;">
                    <i class="fas fa-times-circle"></i>
                </div>
                <h2 class="text-white fw-bold mb-2">Verification Failed</h2>
            <?php endif; ?>
        </div>

        <p class="text-white-50 mb-4 action-message"><?php echo $message; ?></p>

        <a href="job-post.php" class="btn btn-primary w-100 py-3 rounded-pill fw-bold fs-6 shadow-lg hover-scale">
            Proceed to Login <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
</section>

<?php if ($status == 'success' || $status == 'info'): ?>
    <script>
        setTimeout(function () {
            window.location.href = 'job-post.php';
        }, 3000);
    </script>
<?php endif; ?>

<style>
    .hover-scale {
        transition: transform 0.2s;
    }

    .hover-scale:hover {
        transform: scale(1.02);
    }
</style>

<?php include("includes/footer.php"); ?>