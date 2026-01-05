<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');

if (!isset($_GET['id'])) {
    echo "<script>window.location.href='students.php';</script>";
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM jobseeker WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>window.location.href='students.php';</script>";
    exit();
}

$initial = strtoupper(substr($data['first_name'], 0, 1));

// Fetch Latest Resume from Job Applications
$seeker_email = $data['email'];
$resume_query = mysqli_query($conn, "SELECT file FROM job_apply WHERE job_seeker = '$seeker_email' ORDER BY id DESC LIMIT 1");
$resume_data = mysqli_fetch_assoc($resume_query);
$resume_file = $resume_data['file'] ?? null;
?>

<div class="container-fluid pf-4 px-lg-5">
    <!-- Navigation Back -->
    <div class="mb-4">
        <a href="students.php" class="text-decoration-none text-primary-gradient fw-bold">
            <i class="fas fa-arrow-left me-2"></i> Return to Registry
        </a>
    </div>

    <div class="row g-4">
        <!-- Profile Sidebar -->
        <div class="col-lg-4">
            <div class="talent-card p-5 text-center shadow-lg">
                <div class="profile-orb mx-auto mb-4 shadowed-glow"
                    style="width: 150px; height: 150px; border-radius: 40px;">
                    <?php if ($data['img']): ?>
                        <img src="../uploads/<?php echo $data['img']; ?>" class="img-fluid" style="border-radius: 38px;">
                    <?php else: ?>
                        <span class="initials" style="font-size: 4rem;"><?php echo $initial; ?></span>
                    <?php endif; ?>
                </div>

                <h2 class="text-white fw-extrabold mb-1">
                    <?php echo htmlspecialchars($data['first_name'] . ' ' . $data['last_name']); ?>
                </h2>
                <p class="text-primary-soft fw-600">ID: #STU-<?php echo str_pad($data['id'], 3, '0', STR_PAD_LEFT); ?>
                </p>

                <div class="d-flex justify-content-center gap-2 mt-4">
                    <?php if ($data['inter_grade'] == 'experience'): ?>
                        <span class="pro-tag expert px-4 py-2"><i class="fas fa-bolt me-2"></i>Senior Talent</span>
                    <?php else: ?>
                        <span class="pro-tag fresher px-4 py-2"><i class="fas fa-leaf me-2"></i>Emerging Talent</span>
                    <?php endif; ?>
                </div>

                <hr class="border-white-10 my-5">

                <div class="text-start">
                    <div class="mb-4">
                        <label class="text-white-50 small fw-bold text-uppercase mb-2 d-block">Contact
                            Intelligence</label>
                        <div class="d-flex align-items-center text-white mb-2">
                            <i class="far fa-envelope text-primary me-3"></i>
                            <span><?php echo htmlspecialchars($data['email']); ?></span>
                        </div>
                        <div class="d-flex align-items-center text-white">
                            <i class="fas fa-phone-alt text-emerald me-3"></i>
                            <span><?php echo htmlspecialchars($data['mobile_number']); ?></span>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="text-white-50 small fw-bold text-uppercase mb-2 d-block">Temporal Data</label>
                        <div class="d-flex align-items-center text-white">
                            <i class="far fa-calendar-alt text-warning me-3"></i>
                            <span>Born: <?php echo date('F d, Y', strtotime($data['dob'])); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Intelligence Details -->
        <div class="col-lg-8">
            <!-- Career Snapshot -->
            <div class="grid-card p-4 p-md-5 mb-4 border-primary-glow animate__animated animate__fadeInRight">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="text-white fw-bold mb-0" style="font-size: 1rem;">Professional Analysis</h5>
                    <?php if ($resume_file): ?>
                        <a href="../files/<?php echo $resume_file; ?>" target="_blank"
                            class="btn btn-premium-sm rounded-pill px-3 text-decoration-none d-flex align-items-center">
                            <i class="fas fa-file-download me-1"></i> RESUME
                        </a>
                    <?php else: ?>
                        <button onclick="handleNoResume()" class="btn btn-premium-sm rounded-pill px-3">
                            <i class="fas fa-file-circle-exclamation me-1"></i> RESUME
                        </button>
                    <?php endif; ?>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="bg-glass-3 p-3 rounded-4 border border-white-5">
                            <div class="text-white-50 extra-small mb-1 text-uppercase fw-bold"
                                style="letter-spacing: 1px;">Career Stage</div>
                            <div class="text-white fw-bold h6 mb-0 text-capitalize"><?php echo $data['inter_grade']; ?>
                                Level</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-glass-3 p-3 rounded-4 border border-white-5">
                            <div class="text-white-50 extra-small mb-1 text-uppercase fw-bold"
                                style="letter-spacing: 1px;">Account Standing</div>
                            <div class="text-emerald fw-bold h6 mb-0"><i class="fas fa-certificate me-2"></i>Verified
                                Identity</div>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <h6 class="text-white-50 extra-small fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">
                        Internal System Metadata</h6>
                    <div class="metadata-terminal p-3 rounded-4 border border-white-5">
                        <div class="row g-3">
                            <div class="col-sm-4 border-end border-white-5">
                                <span class="text-white-50 extra-small d-block mb-1">System PUID</span>
                                <code
                                    class="text-primary-soft small fw-bold">PH-JOB-<?php echo substr(bin2hex(random_bytes(4)), 0, 8); ?></code>
                            </div>
                            <div class="col-sm-4 border-end border-white-5">
                                <span class="text-white-50 extra-small d-block mb-1">Auth Protocol</span>
                                <span class="text-white extra-small fw-600">Standard Encryption</span>
                            </div>
                            <div class="col-sm-4">
                                <span class="text-white-50 extra-small d-block mb-1">Source Node</span>
                                <span class="text-emerald extra-small fw-600">Organic Enrollment</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Feed -->
            <div class="grid-card p-5">
                <h4 class="text-white fw-bold mb-4">Recent Engagement</h4>
                <?php
                $apps = mysqli_query($conn, "SELECT job_apply.*, all_jobs.job_title FROM job_apply LEFT JOIN all_jobs ON job_apply.id_job = all_jobs.job_id WHERE job_seeker = '{$data['email']}' ORDER BY id DESC LIMIT 5");
                if (mysqli_num_rows($apps) > 0):
                    while ($app = mysqli_fetch_assoc($apps)):
                        ?>
                        <div class="d-flex align-items-center p-3 rounded-4 mb-3 border border-white-5 hover-lift"
                            style="background: rgba(255,255,255,0.01);">
                            <div class="stat-icon-wrapper bg-soft-blue me-4">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="text-white fw-600"><?php echo htmlspecialchars($app['job_title']); ?></div>
                                <div class="text-white-50 small">Applied for opportunity</div>
                            </div>
                            <div class="text-end">
                                <div class="text-primary-soft small fw-bold">Active Submission</div>
                            </div>
                        </div>
                    <?php endwhile; else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-history text-white-50 mb-3" style="font-size: 3rem;"></i>
                        <p class="text-white-50">No recent application activities recorded.</p>
                    </div>
                <?php endif; ?>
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

    .text-primary-soft {
        color: #818cf8;
    }

    .text-emerald {
        color: #34d399;
    }

    .text-white-50 {
        color: rgba(255, 255, 255, 0.5) !important;
    }

    .fw-600 {
        font-weight: 600;
    }

    .fw-extrabold {
        font-weight: 800;
    }

    .border-white-5 {
        border-color: rgba(255, 255, 255, 0.05) !important;
    }

    .border-white-10 {
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    .bg-glass-2 {
        background: rgba(255, 255, 255, 0.02);
    }

    .talent-card {
        background: #151e30;
        border: 1px solid var(--glass-border);
        border-radius: 32px;
    }

    .grid-card {
        background: #151e30;
        border: 1px solid var(--glass-border);
        border-radius: 32px;
    }

    .border-primary-glow {
        border-color: rgba(99, 102, 241, 0.3) !important;
        box-shadow: 0 0 40px rgba(99, 102, 241, 0.05);
    }

    .shadowed-glow {
        box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
    }

    .profile-orb {
        background: #1f2937;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 4px solid var(--glass-border);
    }

    .profile-orb .initials {
        font-weight: 800;
        color: #6366f1;
    }

    .pro-tag {
        display: inline-flex;
        align-items: center;
        border-radius: 100px;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .pro-tag.expert {
        background: rgba(168, 85, 247, 0.2);
        color: #c084fc;
        border: 1px solid rgba(168, 85, 247, 0.3);
    }

    .pro-tag.fresher {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .stat-icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .bg-soft-blue {
        background: rgba(99, 102, 241, 0.1);
        color: #818cf8;
    }

    .hover-lift {
        transition: 0.3s;
        cursor: pointer;
    }

    .hover-lift:hover {
        transform: translateY(-4px);
        background: rgba(255, 255, 255, 0.03) !important;
    }

    .btn-outline-white-10 {
        border: 1px solid var(--glass-border);
        color: rgba(255, 255, 255, 0.5);
    }

    .btn-premium-sm {
        background: rgba(99, 102, 241, 0.1);
        border: 1px solid rgba(99, 102, 241, 0.2);
        color: #818cf8;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 1px;
        backdrop-filter: blur(4px);
        transition: 0.3s;
    }

    .btn-premium-sm:hover {
        background: #6366f1;
        color: white;
    }

    .bg-glass-3 {
        background: rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(8px);
    }

    .metadata-terminal {
        background: rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.03);
    }

    .extra-small {
        font-size: 9px;
    }
</style>

<script>
    function handleNoResume() {
        Swal.fire({
            title: 'DOCUMENTATION MISSING',
            text: 'This talent has not yet uploaded a professional resume to the registry.',
            icon: 'info',
            customClass: {
                popup: 'premium-swal',
                confirmButton: 'premium-confirm'
            },
            buttonsStyling: false
        });
    }
</script>

</body>

</html>