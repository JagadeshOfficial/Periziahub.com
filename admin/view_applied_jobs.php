<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
?>

<div class="container-fluid pf-4 px-lg-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Application <span
                    class="text-primary-gradient">Details</span></h4>
            <p class="text-white-50 extra-small fw-light mb-0">Review candidate information</p>
        </div>
        <div class="col-md-5 text-md-end">
            <a href="applied_jobs.php" class="btn btn-outline-white-10 rounded-pill px-4 py-2 small">
                <i class="fas fa-arrow-left me-2"></i> Back to List
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="bg-glass-2 p-5 rounded-4 shadow-lg border border-white-5 relative overflow-hidden">
                <!-- Background Blob -->
                <div class="position-absolute top-0 end-0 bg-primary opacity-10 rounded-circle"
                    style="width:300px; height:300px; filter:blur(80px); transform: translate(30%, -30%);"></div>

                <?php
                include('../config/db.php');
                $id = mysqli_real_escape_string($conn, $_GET['id']);
                $sql = mysqli_query($conn, "
                    SELECT job_apply.*, 
                           all_jobs.job_title, all_jobs.des as job_des,
                           job_apply.mobile_number as applicant_mobile,
                           jobseeker.email as applicant_email
                    FROM job_apply 
                    LEFT JOIN all_jobs ON job_apply.id_job = all_jobs.job_id 
                    LEFT JOIN jobseeker ON job_apply.job_seeker = jobseeker.email 
                    WHERE job_apply.id = '$id'
                ");

                if ($row = mysqli_fetch_array($sql)) {
                    ?>
                    <!-- Header Profile -->
                    <div class="d-flex align-items-center mb-5 border-bottom border-secondary pb-4">
                        <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center shadow-lg me-4"
                            style="width: 80px; height: 80px; font-size: 2rem; color: white; font-weight: bold;">
                            <?php echo strtoupper(substr($row['first_name'], 0, 1)); ?>
                        </div>
                        <div>
                            <h2 class="text-white fw-bold mb-1">
                                <?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></h2>
                            <div class="d-flex gap-3 text-white-50 small">
                                <span><i
                                        class="fas fa-envelope me-2 text-primary"></i><?php echo htmlspecialchars($row['job_seeker']); ?></span>
                                <span><i
                                        class="fas fa-phone me-2 text-success"></i><?php echo htmlspecialchars($row['mobile_number']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Details Grid -->
                    <div class="row g-4 mb-5">
                        <div class="col-md-12">
                            <label class="text-primary small text-uppercase fw-bold mb-2">Applying For</label>
                            <div class="bg-dark bg-opacity-50 p-3 rounded-3 border border-white-10 text-white">
                                <h5 class="mb-1"><?php echo htmlspecialchars($row['job_title']); ?></h5>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="text-white-50 small text-uppercase fw-bold mb-2">Resume / CV</label>
                            <div
                                class="d-flex align-items-center bg-dark bg-opacity-50 p-3 rounded-3 border border-white-10">
                                <div class="bg-danger bg-opacity-10 text-danger p-2 rounded me-3">
                                    <i class="fas fa-file-pdf fa-lg"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="text-white d-block small">Candidate Resume.pdf</span>
                                    <span class="text-white-50 extra-small">Click to view/download</span>
                                </div>
                                <!-- Fixed Link Here: Removed 'files/' prefix -->
                                <a href="../<?php echo trim($row['file']); ?>" target="_blank"
                                    class="btn btn-sm btn-light rounded-pill px-3">
                                    View File
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Job Context -->
                    <div class="mb-5">
                        <label class="text-white-50 small text-uppercase fw-bold mb-2">Job Description Snapshot</label>
                        <div class="text-white-50 small bg-dark bg-opacity-25 p-3 rounded-3 border border-white-5"
                            style="max-height: 150px; overflow-y: auto;">
                            <?php echo strip_tags($row['job_des']); ?>...
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex gap-3 pt-3 border-top border-secondary">
                        <a href="send_mail.php?id=<?php echo $id; ?>"
                            class="btn btn-success flex-grow-1 py-3 rounded-3 shadow-lg fw-bold">
                            <i class="fas fa-check-circle me-2"></i> Accept & Notify
                        </a>
                        <a href="reject_job.php?id=<?php echo $id; ?>"
                            class="btn btn-danger flex-grow-1 py-3 rounded-3 shadow-lg fw-bold">
                            <i class="fas fa-times-circle me-2"></i> Reject Application
                        </a>
                    </div>

                <?php } else { ?>
                    <div class="text-center py-5">
                        <h3 class="text-white">Application not found</h3>
                        <a href="applied_jobs.php" class="btn btn-primary mt-3">Go Back</a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --primary-indigo: #6366f1;
        --bg-midnight: #0b0f19;
        --glass-surface: rgba(255, 255, 255, 0.03);
        --glass-border: rgba(255, 255, 255, 0.06);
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
</style>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 pt-3 px-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="#">Applied Jobs</a></li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
        <h1 class="h2">Applied Jobs</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group mr-2">
            </div>

        </div>
    </div>



    <form action="" style="border: 1px solid gray; width:80%; margin-left:10%; padding:10px">
        <?php
        include('../config/db.php');
        $id = $_GET['id'];
        $sql = mysqli_query($conn, "
    SELECT job_apply.*, 
           all_jobs.*, 
           js1.mobile_number,
           js2.email 
    FROM job_apply 
    LEFT JOIN all_jobs ON job_apply.id_job = all_jobs.job_id 
    LEFT JOIN jobseeker AS js1 ON job_apply.id = js1.id 
    LEFT JOIN jobseeker AS js2 ON js2.email = job_apply.job_seeker 
    WHERE job_apply.id = '$id'
");

        $count = 1;
        while ($row = mysqli_fetch_array($sql)) {
            ?>

            <div class="form-group">
                <label for="" style="color: #000; font-weight: bold;">Job Title:</label>
                <td><?php echo htmlspecialchars($row['job_title'], ENT_QUOTES, 'UTF-8'); ?></td>
            </div>

            <div class="form-group">
                <label for="" style="color: #000; font-weight: bold;">Job Description:</label>
                <td><?php echo htmlspecialchars($row['des'], ENT_QUOTES, 'UTF-8'); ?></td>
            </div>

            <div class="form-group">
                <label for="" style=" color: #000; font-weight: bold;">Job Seeker Name:</label>
                <td><?php echo htmlspecialchars($row['first_name'], ENT_QUOTES, 'UTF-8'); ?>
                    <?php echo htmlspecialchars($row['last_name'], ENT_QUOTES, 'UTF-8'); ?>
                </td>

            </div>

            <div class="form-group">
                <label for="" style=" color: #000; font-weight: bold;">Job Seeker Name:</label>
                <td><?php echo htmlspecialchars($row['job_seeker'], ENT_QUOTES, 'UTF-8'); ?></td>

            </div>

            <div class="form-group">
                <label for="" style=" color: #000; font-weight: bold;">Job Seeker Mobile Number:</label>
                <td><?php echo htmlspecialchars($row['mobile_number'], ENT_QUOTES, 'UTF-8'); ?></td>

            </div>

            <div class="form-group">
                <label for="" style=" color: #000; font-weight: bold;">Job Seeker Name:</label>
                <td><a href="../files/<?php echo trim($row['file']); ?>">Download File</a></td>

            </div>


        <?php } ?>
        <a href="send_mail.php?id=<?php echo $id; ?>" class="btn btn-success">Accept</a>
        <a href="reject_job.php?id=<?php echo $id; ?>" class="btn btn-danger">Reject</a>


    </form>




    <canvas class="my-4" id="myChart" width="900" height="380"></canvas>

    <div class="table-responsive">
    </div>
</main>
</div>
</div>

<!-- Bootstrap core JavaScript -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
    crossorigin="anonymous"></script>
<script>
    window.jQuery || document.write('<script src="../../assets/js/vendor/jquery-slim.min.js"><\/script>')
</script>
<script src="../../assets/js/vendor/popper.min.js"></script>
<script src="../../dist/js/bootstrap.min.js"></script>

<!-- Icons -->
<script src="https://unpkg.com/feather-icons/dist/feather.min.js"></script>
<script>
    feather.replace()
</script>
<!--datatables plugin -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function () {
        $('#example').DataTable({
            responsive: true,
            columnDefs: [{
                orderable: false,
                targets: 3
            } // Disable ordering on Actions column
            ]
        });
    });
</script>

</body>

</html>