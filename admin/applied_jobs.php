<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
?>

<div class="container-fluid pf-4 px-lg-5">
    <!-- Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Job <span
                    class="text-primary-gradient">Applications</span></h4>
            <p class="text-white-50 extra-small fw-light mb-0">View and manage candidate applications
            </p>
        </div>
        <div class="col-md-5 text-md-end">
            <button class="btn btn-blur-indigo py-2 px-3 rounded-3 shadow-lg small">
                <i class="fas fa-file-export me-1"></i> Generate Report
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-2 mb-4">
        <?php
        $total_apps = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM job_apply"))['c'];
        // Note: For real apps, you'd check status if you had a status column. For now let's show total and maybe unique jobs.
        $unique_jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT id_job) as c FROM job_apply"))['c'];
        ?>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Total Applications</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary"><?php echo $total_apps; ?></h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-blue shadow-blue">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Jobs Applied For</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary"><?php echo $unique_jobs; ?></h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-emerald shadow-emerald">
                        <i class="fas fa-briefcase"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Completion Rate</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary">94%</h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-purple shadow-purple">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search -->
    <div class="search-hub bg-glass-2 p-3 mb-3 rounded-3 shadow-sm border border-white-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="input-group search-input-group shadow-inset">
                    <span class="input-group-text bg-transparent border-0 text-white-50 ps-3"><i
                            class="fas fa-search fs-6"></i></span>
                    <input type="text" id="appSearch"
                        class="form-control bg-transparent border-0 text-white py-2 ps-2 small"
                        placeholder="Search applications...">
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <button class="btn btn-outline-white-10 rounded-pill px-3 py-1 small"
                    onclick="window.location.reload()"><i class="fas fa-sync-alt me-1"></i>Refresh</button>
            </div>
        </div>
    </div>

    <!-- Headers -->
    <div class="row px-4 mb-3 d-none d-md-flex small fw-bold text-uppercase"
        style="letter-spacing: 2.5px; color: #818cf8;">
        <div class="col-lg-1 d-none d-lg-block text-center">#SL</div>
        <div class="col-lg-3">Candidate</div>
        <div class="col-lg-3">Job Applied For</div>
        <div class="col-lg-3">Resume</div>
        <div class="col-lg-2 text-md-end pe-4">Action</div>
    </div>

    <div id="applicationStream" class="pb-5">
        <?php
        $sql = mysqli_query($conn, "
            SELECT 
                job_apply.*, 
                all_jobs.job_title, 
                jobseeker.first_name, 
                jobseeker.last_name, 
                jobseeker.mobile_number,
                jobseeker.img
            FROM 
                job_apply 
            LEFT JOIN 
                all_jobs ON job_apply.id_job = all_jobs.job_id 
            LEFT JOIN 
                jobseeker ON job_apply.job_seeker = jobseeker.email
            ORDER BY job_apply.id DESC
        ");

        $count = 1;
        while ($row = mysqli_fetch_array($sql)) {
            $initial = strtoupper(substr($row['first_name'], 0, 1));
            ?>
            <div class="app-card shadow-hover mb-3 p-4 animate__animated animate__fadeInUp">
                <div class="row align-items-center">
                    <!-- Count -->
                    <div class="col-lg-1 d-none d-lg-block text-center text-white-50 fw-bold">
                        <?php echo str_pad($count++, 2, '0', STR_PAD_LEFT); ?>
                    </div>

                    <!-- Candidate -->
                    <div class="col-lg-3 col-md-5">
                        <div class="d-flex align-items-center">
                            <div class="profile-orb-wrapper me-2">
                                <div class="profile-orb shadow-blue">
                                    <?php if ($row['img']): ?>
                                        <img src="../uploads/<?php echo $row['img']; ?>" class="img-fluid" alt="">
                                    <?php else: ?>
                                        <span class="initials"><?php echo $initial; ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div>
                                <p class="text-white fw-bold mb-0" style="font-size: 13px;">
                                    <?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?>
                                </p>
                                <span class="text-white-50 extra-small"
                                    style="font-size: 9px;"><?php echo htmlspecialchars($row['job_seeker']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Job Title -->
                    <div class="col-lg-3 col-md-4">
                        <div class="opportunity-badge px-2 py-1">
                            <i class="fas fa-briefcase text-primary me-2" style="font-size: 10px;"></i>
                            <span class="text-white fw-500 extra-small"
                                style="font-size: 11px;"><?php echo htmlspecialchars($row['job_title']); ?></span>
                        </div>
                    </div>

                    <!-- File -->
                    <div class="col-lg-3 d-none d-lg-block">
                        <a href="../<?php echo htmlspecialchars($row['file']); ?>" class="doc-link" target="_blank">
                            <div class="d-flex align-items-center">
                                <div class="doc-icon me-2" style="width: 24px; height: 24px;">
                                    <i class="fas fa-file-pdf" style="font-size: 10px;"></i>
                                </div>
                                <span class="text-white-50 extra-small">Resume Intel</span>
                            </div>
                        </a>
                    </div>

                    <!-- Actions -->
                    <div class="col-lg-2 col-md-3 text-md-end">
                        <div class="d-flex gap-2 justify-content-md-end justify-content-start mt-3 mt-md-0">
                            <a href="view_applied_jobs.php?id=<?php echo $row['id']; ?>"
                                class="action-btn-p btn-view shadow-sm" title="Detailed Analysis">
                                <i class="far fa-eye"></i>
                            </a>

                            <button class="action-btn-p btn-delete shadow-sm border-0" title="Delete Application"
                                onclick="confirmDelete(<?php echo $row['id']; ?>)">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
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

    .text-white-50 {
        color: rgba(255, 255, 255, 0.5) !important;
    }

    .extra-small {
        font-size: 10px;
    }

    .fs-18 {
        font-size: 1rem;
    }

    .fw-extrabold {
        font-weight: 800;
    }

    .fw-500 {
        font-weight: 500;
    }

    /* Buttons */
    .btn-blur-indigo {
        background: rgba(99, 102, 241, 0.2);
        color: white;
        border: 1px solid rgba(99, 102, 241, 0.3);
        backdrop-filter: blur(8px);
        transition: 0.3s;
    }

    .btn-blur-indigo:hover {
        background: #6366f1;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.4);
    }

    .btn-outline-white-10 {
        border: 1px solid var(--glass-border);
        color: rgba(255, 255, 255, 0.5);
    }

    .btn-outline-white-10:hover {
        background: var(--glass-surface);
        color: white;
    }

    /* Metric Cards */
    .premium-stat-card {
        border-radius: 12px;
        border: 1px solid var(--glass-border);
        transition: 0.3s;
        background: rgba(255, 255, 255, 0.02);
    }

    .premium-stat-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.05);
    }

    .stat-icon-wrapper {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .bg-soft-blue {
        background: rgba(99, 102, 241, 0.1);
        color: #818cf8;
    }

    .bg-soft-emerald {
        background: rgba(16, 185, 129, 0.1);
        color: #34d399;
    }

    .bg-soft-purple {
        background: rgba(168, 85, 247, 0.1);
        color: #c084fc;
    }

    .shadow-blue {
        box-shadow: 0 0 20px rgba(99, 102, 241, 0.2);
    }

    /* Search Hub */
    .search-input-group {
        background: #111827;
        border-radius: 100px;
        border: 1px solid var(--glass-border);
    }

    .search-input-group input::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    /* App Cards */
    .app-card {
        background: #151e30 !important;
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        transition: 0.4s;
        padding: 12px 20px !important;
    }

    .app-card:hover {
        background: #1c273d !important;
        transform: scale(1.01);
        border-color: rgba(255, 255, 255, 0.15);
    }

    .profile-orb {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        overflow: hidden;
        background: #1f2937;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--glass-border);
    }

    .profile-orb .initials {
        font-weight: 800;
        font-size: 0.95rem;
        color: #6366f1;
    }

    .profile-orb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .opportunity-badge {
        background: rgba(99, 102, 241, 0.1);
        padding: 4px 10px;
        border-radius: 8px;
        border: 1px solid rgba(99, 102, 241, 0.2);
        display: inline-flex;
        align-items: center;
    }

    .doc-link {
        text-decoration: none;
        transition: 0.3s;
    }

    .doc-link:hover .text-white-50 {
        color: white !important;
    }

    .doc-icon {
        width: 32px;
        height: 32px;
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .action-btn-p {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--glass-border);
        transition: 0.3s;
        background: rgba(255, 255, 255, 0.02);
        text-decoration: none;
        font-size: 13px;
    }

    .btn-view {
        color: #818cf8;
    }

    .btn-view:hover {
        background: var(--primary-indigo);
        color: white;
    }

    .btn-share {
        color: #34d399;
    }

    .btn-share:hover {
        background: #10b981;
        color: white;
    }

    .btn-delete {
        color: #ef4444;
    }

    .btn-delete:hover {
        background: #ef4444;
        color: white;
    }

    .premium-stat-card h2 {
        font-size: 1.25rem !important;
    }

    .premium-stat-card .small {
        font-size: 10px !important;
    }
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        $('#appSearch').on('keyup', function () {
            var value = $(this).val().toLowerCase();
            $("#applicationStream .app-card").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Delete Application?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#334155',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            background: '#1e293b',
            color: '#fff',
            customClass: {
                popup: 'border border-secondary'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'delete_application.php?id=' + id;
            }
        });
    }
</script>

</body>

</html>