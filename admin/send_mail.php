<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include('../config/db.php');
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
?>

<div class="container-fluid pf-4 px-lg-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Candidate <span
                    class="text-primary-gradient">Communication</span></h4>
            <p class="text-white-50 extra-small fw-light mb-0">Send official correspondence</p>
        </div>
        <div class="col-md-5 text-md-end">
            <a href="applied_jobs.php" class="btn btn-outline-white-10 rounded-pill px-4 py-2 small">
                <i class="fas fa-times me-2"></i> Cancel
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="bg-glass-2 p-5 rounded-4 shadow-lg border border-white-5">

                <?php
                $id = mysqli_real_escape_string($conn, $_GET['id']);
                $sql = "SELECT 
                        job_apply.*, 
                        all_jobs.job_id, 
                        all_jobs.customer_email 
                    FROM job_apply 
                    LEFT JOIN all_jobs ON job_apply.id_job = all_jobs.job_id 
                    WHERE job_apply.id = '$id'";
                $query = mysqli_query($conn, $sql);

                if ($row = mysqli_fetch_array($query)) {
                    ?>

                    <div class="text-center mb-5">
                        <div class="bg-gradient-primary rounded-circle d-inline-flex align-items-center justify-content-center shadow-lg mb-3"
                            style="width: 64px; height: 64px;">
                            <i class="fas fa-paper-plane text-white fs-4"></i>
                        </div>
                        <h3 class="text-white fw-bold">Compose Message</h3>
                        <p class="text-white-50 mb-0">To: <span
                                class="text-white fw-bold"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></span>
                        </p>
                    </div>

                    <form action="phpmailer.php" method="post">
                        <input type="hidden" id="id" name="id" value="<?php echo $id; ?>">

                        <!-- To -->
                        <div class="mb-4">
                            <label class="text-white-50 small text-uppercase fw-bold mb-2">Recipient Email</label>
                            <div class="input-group bg-dark bg-opacity-50 rounded-3 border border-white-10">
                                <span class="input-group-text bg-transparent border-0 text-white-50"><i
                                        class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control bg-transparent border-0 text-white" name="To"
                                    value="<?php echo htmlspecialchars($row['job_seeker']); ?>" readonly
                                    style="background: transparent !important;">
                            </div>
                        </div>

                        <!-- From -->
                        <div class="mb-4">
                            <label class="text-white-50 small text-uppercase fw-bold mb-2">From (Customer Email)</label>
                            <div class="input-group bg-dark bg-opacity-50 rounded-3 border border-white-10">
                                <span class="input-group-text bg-transparent border-0 text-white-50"><i
                                        class="fas fa-at"></i></span>
                                <input type="email" class="form-control bg-transparent border-0 text-white" name="From"
                                    value="<?php echo htmlspecialchars($row['customer_email']); ?>" readonly
                                    style="background: transparent !important;">
                            </div>
                        </div>

                        <!-- Body -->
                        <div class="mb-4">
                            <label class="text-white-50 small text-uppercase fw-bold mb-2">Message Body</label>
                            <textarea name="Body"
                                class="form-control bg-dark bg-opacity-50 border-white-10 text-white rounded-3 p-3" rows="8"
                                required style="resize: none;">Dear <?php echo strtoupper($row['first_name']); ?>         <?php echo strtoupper($row['last_name']); ?>,

        We are pleased to inform you that your profile has been shortlisted for the next round of interviews.

        Best Regards,
        HR Team</textarea>
                        </div>

                        <!-- Submit -->
                        <button type="submit" name="submit"
                            class="btn btn-primary w-100 py-3 rounded-3 fw-bold shadow-lg hover-lift">
                            <i class="fas fa-paper-plane me-2"></i> Send Email
                        </button>
                    </form>

                <?php } else { ?>
                    <div class="text-center py-5">
                        <h4 class="text-white">Record not found</h4>
                        <a href="applied_jobs.php" class="btn btn-outline-light mt-3">Go Back</a>
                    </div>
                <?php } ?>

            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --bg-midnight: #0b0f19;
    }

    body {
        background-color: var(--bg-midnight);
        color: #94a3b8;
        font-family: 'Outfit', sans-serif;
    }

    .text-primary-gradient {
        background: linear-gradient(135deg, #818cf8, #6366f1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .bg-glass-2 {
        background: rgba(30, 41, 59, 0.4);
        backdrop-filter: blur(20px);
    }

    .text-white-50 {
        color: rgba(255, 255, 255, 0.5) !important;
    }

    .border-white-5 {
        border-color: rgba(255, 255, 255, 0.05) !important;
    }

    .border-white-10 {
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
    }

    .btn-outline-white-10 {
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.7);
        transition: 0.3s;
    }

    .btn-outline-white-10:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }

    .form-control:focus {
        background-color: rgba(0, 0, 0, 0.2);
        border-color: #6366f1;
        box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25);
        color: white;
    }

    .hover-lift {
        transition: transform 0.2s;
    }

    .hover-lift:hover {
        transform: translateY(-3px);
    }
</style>