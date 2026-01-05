<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
?>

<div class="container-fluid px-lg-5">
    <!-- Normal Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Student <span
                    class="text-primary-gradient">Management</span></h4>
            <p class="text-white-50 extra-small fw-light mb-0">Manage all registered students and their profiles</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex gap-2">
                <a href="add_student.php"
                    class="btn btn-blur-indigo py-2 px-3 rounded-3 shadow-lg text-decoration-none small">
                    <i class="fas fa-plus-circle me-1"></i> Add New Student
                </a>
            </div>
        </div>
    </div>

    <!-- Student Stats -->
    <div class="row g-2 mb-4">
        <?php
        $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM jobseeker"))['c'];
        $fresher = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM jobseeker WHERE inter_grade='fresher'"))['c'];
        $exp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM jobseeker WHERE inter_grade='experience'"))['c'];
        ?>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Total Students</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary"><?php echo $total; ?></h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-blue shadow-blue">
                        <i class="fas fa-id-card-alt"></i>
                    </div>
                </div>
                <div class="mt-3 small text-success-light fw-500">
                    <i class="fas fa-check-circle me-2"></i> Real-time Data
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Freshers</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary"><?php echo $fresher; ?></h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-emerald shadow-emerald">
                        <i class="fas fa-leaf"></i>
                    </div>
                </div>
                <div class="mt-3 small text-white-50">
                    Students with no experience
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Experienced</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary"><?php echo $exp; ?></h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-purple shadow-purple">
                        <i class="fas fa-award"></i>
                    </div>
                </div>
                <div class="mt-3 small text-white-50">
                    Students with work experience
                </div>
            </div>
        </div>
    </div>

    <!-- Search Hub -->
    <div class="search-hub bg-glass-2 p-3 mb-3 rounded-3 shadow-sm border border-white-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="input-group search-input-group shadow-inset">
                    <span class="input-group-text bg-transparent border-0 text-muted ps-3"><i
                            class="fas fa-search fs-6"></i></span>
                    <input type="text" id="globalSearch"
                        class="form-control bg-transparent border-0 text-white py-2 ps-2"
                        placeholder="Search students...">
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <div class="d-flex gap-2 justify-content-md-end">
                    <button class="btn btn-outline-white-10 rounded-pill px-3 py-1 small"
                        title="Advanced Search Options"><i class="fas fa-sliders-h me-1"></i>Filters</button>
                    <button class="btn btn-outline-white-10 rounded-pill px-3 py-1 small"
                        onclick="window.location.reload()"><i class="fas fa-sync-alt"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Header -->
    <div class="row px-4 mb-3 d-none d-md-flex small fw-bold text-uppercase"
        style="letter-spacing: 2.5px; color: #818cf8;">
        <div class="col-lg-3 col-md-4 ps-5">Student Details</div>
        <div class="col-lg-2 col-md-3">Experience</div>
        <div class="col-lg-3 col-md-5">Contact Info</div>
        <div class="col-lg-2 d-none d-lg-block text-center">Registration</div>
        <div class="col-lg-2 text-md-end pe-4">Actions</div>
    </div>

    <!-- Profile Management Stream -->
    <div id="talentStream" class="pb-5">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM jobseeker ORDER BY id DESC");
        while ($row = mysqli_fetch_array($query)) {
            $initial = strtoupper(substr($row['first_name'], 0, 1));
            ?>
            <div class="talent-card shadow-hover mb-3 p-4 animate__animated animate__fadeInUp">
                <div class="row align-items-center text-center text-md-start">
                    <!-- Identity -->
                    <div class="col-lg-3 col-md-4 mb-3 mb-md-0 text-start">
                        <div class="d-flex align-items-center">
                            <div class="profile-orb-wrapper me-2">
                                <div class="profile-orb shadow-blue">
                                    <?php if ($row['img']): ?>
                                        <img src="../uploads/<?php echo $row['img']; ?>" class="img-fluid" alt="">
                                    <?php else: ?>
                                        <span class="initials"><?php echo $initial; ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="status-indicator"></div>
                            </div>
                            <div>
                                <p class="text-white fw-bold mb-0" style="font-size: 13px;">
                                    <?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?>
                                </p>
                                <span class="badge bg-white-5 text-indigo-light extra-small border border-white-10 mt-0"
                                    style="font-size: 8px;">#ID_<?php echo str_pad($row['id'], 3, '0', STR_PAD_LEFT); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Professional Status -->
                    <div class="col-lg-2 col-md-3 mb-3 mb-md-0 text-start">
                        <div class="status-box">
                            <?php if ($row['inter_grade'] == 'experience'): ?>
                                <div class="pro-tag expert shadow-purple-light">
                                    <i class="fas fa-bolt me-1"></i> Professional
                                </div>
                            <?php else: ?>
                                <div class="pro-tag fresher shadow-emerald-light">
                                    <i class="fas fa-leaf me-1); "></i> Fresher
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Communication -->
                    <div class="col-lg-3 col-md-5 mb-3 mb-md-0 d-none d-md-block text-start">
                        <div class="info-cluster gap-1 d-flex flex-column">
                            <div class="info-stack">
                                <i class="far fa-envelope-open text-primary me-2" style="font-size: 10px;"></i>
                                <span class="text-white extra-small"
                                    style="font-size: 10px;"><?php echo htmlspecialchars($row['email']); ?></span>
                            </div>
                            <div class="info-stack">
                                <i class="fas fa-mobile-alt text-emerald me-2" style="font-size: 10px;"></i>
                                <span class="text-white extra-small"
                                    style="font-size: 10px;"><?php echo htmlspecialchars($row['mobile_number']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="col-lg-2 d-none d-lg-block text-center ps-4">
                        <div class="text-white fw-600 fs-14"><?php echo date('M d, Y', strtotime($row['dob'])); ?></div>
                    </div>

                    <!-- Actions -->
                    <div class="col-lg-2 col-md-12 text-md-end">
                        <div class="d-flex gap-2 justify-content-md-end justify-content-start mt-3 mt-md-0">
                            <a href="student_view.php?id=<?php echo $row['id']; ?>" class="action-btn-p btn-view shadow-sm"
                                title="Profile Intel">
                                <i class="far fa-eye"></i>
                            </a>
                            <a href="student_edit.php?id=<?php echo $row['id']; ?>" class="action-btn-p btn-edit shadow-sm"
                                title="Modify Access">
                                <i class="far fa-edit"></i>
                            </a>
                            <button onclick="confirmDelete(<?php echo $row['id']; ?>)"
                                class="action-btn-p btn-purge shadow-sm" title="Purge Record">
                                <i class="far fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<style>
    /* Premium Theme Architecture */
    :root {
        --primary-indigo: #6366f1;
        --soft-emerald: #10b981;
        --soft-amber: #f59e0b;
        --blood-crimson: #ef4444;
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

    .text-indigo-light {
        color: #818cf8;
    }

    .text-emerald {
        color: #34d399;
    }

    .text-success-light {
        color: #34d399;
    }

    .fw-500 {
        font-weight: 500;
    }

    ::placeholder {
        color: rgba(255, 255, 255, 0.4) !important;
    }

    .input-group-text i {
        color: rgba(255, 255, 255, 0.5) !important;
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

    .bg-white-5 {
        background: rgba(255, 255, 255, 0.05);
    }

    .extra-small {
        font-size: 11px;
    }

    .fs-18 {
        font-size: 1rem;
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
        color: #94a3b8;
    }

    .btn-outline-white-10:hover {
        background: var(--glass-surface);
        color: white;
        border-color: rgba(255, 255, 255, 0.2);
    }

    /* Metric Cards */
    .premium-stat-card {
        border-radius: 12px;
        border: 1px solid var(--glass-border);
        transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .premium-stat-card:hover {
        transform: scale(1.01);
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.1);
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
    .bg-glass-2 {
        background: rgba(255, 255, 255, 0.02);
    }

    .search-input-group {
        background: #111827;
        border-radius: 100px;
        border: 1px solid var(--glass-border);
        transition: 0.3s;
    }

    .search-input-group:focus-within {
        border-color: var(--primary-indigo);
        box-shadow: 0 0 15px rgba(99, 102, 241, 0.15);
    }

    .search-input-group input {
        box-shadow: none !important;
    }

    /* Talent Stream - The core redesign */
    .talent-card {
        background: #151e30 !important;
        /* Forces solid dark ground */
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        transition: 0.4s;
        position: relative;
        overflow: hidden;
        padding: 12px 20px !important;
    }

    .talent-card:hover {
        background: #1c273d !important;
        border-color: rgba(255, 255, 255, 0.15);
        transform: translateX(10px);
    }

    /* Profile Orb */
    .profile-orb-wrapper {
        position: relative;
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

    .profile-orb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-orb .initials {
        font-weight: 800;
        font-size: 1rem;
        color: #6366f1;
    }

    .status-indicator {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 10px;
        height: 10px;
        background: #10b981;
        border: 2px solid #151e30;
        border-radius: 50%;
    }

    /* Status Tags */
    .pro-tag {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 100px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .pro-tag.expert {
        background: rgba(168, 85, 247, 0.15);
        color: #c084fc;
        border: 1px solid rgba(168, 85, 247, 0.2);
    }

    .pro-tag.fresher {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    /* Action Buttons Terminal */
    .action-btn-p {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border: 1px solid var(--glass-border);
        transition: 0.3s;
        font-size: 13px;
        background: rgba(255, 255, 255, 0.02);
    }

    .action-btn-p:hover {
        transform: scale(1.1) rotate(5deg);
        border-color: rgba(255, 255, 255, 0.3);
        color: white;
    }

    .btn-view {
        color: #94a3b8;
    }

    .btn-view:hover {
        background: rgba(99, 102, 241, 0.2);
        color: #818cf8;
    }

    .btn-edit {
        color: #10b981;
    }

    .btn-edit:hover {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
    }

    .btn-purge {
        color: #ef4444;
    }

    .btn-purge:hover {
        background: rgba(239, 68, 68, 0.2);
        color: #ff6b6b;
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .premium-stat-card h2 {
        font-size: 1.25rem !important;
    }

    .premium-stat-card .small {
        font-size: 10px !important;
    }

    .stat-icon-wrapper i {
        font-size: 14px;
    }

    .talent-card {
        animation: fadeInUp 0.5s ease-out forwards;
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        // Advanced Custom Search Logic
        $('#globalSearch').on('keyup', function () {
            var value = $(this).val().toLowerCase();
            $("#talentStream .talent-card").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Hover Effect Dynamic Shadow
        $('.talent-card').hover(
            function () { $(this).css('box-shadow', '0 15px 35px rgba(0,0,0,0.4)'); },
            function () { $(this).css('box-shadow', 'none'); }
        );
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'PURGE AUTHORIZATION',
            text: 'Are you sure you want to PERMANENTLY delete this talent profile from the core database?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'AUTHORIZE PURGE',
            cancelButtonText: 'ABORT',
            customClass: {
                popup: 'premium-swal',
                confirmButton: 'premium-confirm btn-danger px-4 py-2 small fw-bold mt-2',
                cancelButton: 'btn btn-outline-light extra-small ms-2 mt-2 px-3'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'student_delete.php?id=' + id;
            }
        });
    }

    // Handle Purge Results
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('purge')) {
        const result = urlParams.get('purge');
        if (result === 'success') {
            Swal.fire({
                title: 'PURGE COMPLETE',
                text: 'The talent identity has been successfully erased from the registry.',
                icon: 'success',
                customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
            });
        } else if (result === 'error') {
            Swal.fire({
                title: 'SYSTEM ERROR',
                text: 'Failed to synchronize deletion with the database cluster.',
                icon: 'error',
                customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
            });
        }
        // Clean URL after showing alert
        window.history.replaceState({}, document.title, window.location.pathname);
    }
</script>

</body>

</html>