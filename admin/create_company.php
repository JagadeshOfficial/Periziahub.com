<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
?>

<div class="container-fluid pf-4 px-lg-5">
    <!-- Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Company <span
                    class="text-primary-gradient">Management</span></h4>
            <p class="text-white-50 extra-small fw-light mb-0">Manage partner companies and employers</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex gap-2">
                <a href="add_company.php"
                    class="btn btn-blur-indigo py-2 px-3 rounded-3 shadow-lg text-decoration-none small">
                    <i class="fas fa-plus-circle me-1"></i> Add New Company
                </a>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-2 mb-4">
        <?php
        $total_companies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM company"))['c'];
        $admins_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT admin) as c FROM company"))['c'];
        ?>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Total Companies</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary"><?php echo $total_companies; ?></h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-blue shadow-blue">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Company Admins</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary"><?php echo $admins_count; ?></h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-emerald shadow-emerald">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Status</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary">Active</h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-purple shadow-purple">
                        <i class="fas fa-check-circle"></i>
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
                    <input type="text" id="companySearch"
                        class="form-control bg-transparent border-0 text-white py-2 ps-2 small"
                        placeholder="Search companies...">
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
        <div class="col-lg-1 d-none d-lg-block text-center">ID</div>
        <div class="col-lg-3">Company Name</div>
        <div class="col-lg-4">Description</div>
        <div class="col-lg-2">Admin</div>
        <div class="col-lg-2 text-md-end pe-4">Actions</div>
    </div>

    <div id="companyStream" class="pb-5">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM company ORDER BY company_id DESC");
        while ($row = mysqli_fetch_array($query)) {
            $initial = strtoupper(substr($row['company'], 0, 1));
            ?>
            <div class="entity-card shadow-hover mb-3 p-4 animate__animated animate__fadeInUp">
                <div class="row align-items-center">
                    <!-- ID -->
                    <div class="col-lg-1 d-none d-lg-block text-center text-white-50 fw-bold">
                        [P-<?php echo str_pad($row['company_id'], 2, '0', STR_PAD_LEFT); ?>]
                    </div>

                    <!-- Identity -->
                    <div class="col-lg-3 col-md-5">
                        <div class="d-flex align-items-center">
                            <div class="company-orb-wrapper me-2">
                                <div class="company-orb shadow-blue">
                                    <span class="initials"><?php echo $initial; ?></span>
                                </div>
                            </div>
                            <div>
                                <p class="text-white fw-bold mb-0" style="font-size: 13px;">
                                    <?php echo htmlspecialchars($row['company']); ?>
                                </p>
                                <span class="text-white-50 extra-small" style="font-size: 9px;">Corporate Partner</span>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="col-lg-4 col-md-4">
                        <p class="text-white-50 extra-small mb-0 text-truncate" style="max-width: 350px; font-size: 10px;">
                            <?php echo htmlspecialchars($row['des']); ?>
                        </p>
                    </div>

                    <!-- Master Admin -->
                    <div class="col-lg-2 d-none d-lg-block text-center">
                        <div class="badge bg-soft-blue text-primary-soft extra-small px-3 py-1 rounded-pill border border-white-5"
                            style="font-size: 9px;">
                            <i class="far fa-user me-1"
                                style="font-size: 9px;"></i><?php echo htmlspecialchars($row['admin']); ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="col-lg-2 col-md-3 text-md-end">
                        <div class="d-flex gap-2 justify-content-md-end justify-content-start mt-3 mt-md-0">
                            <a href="company_edit.php?edit=<?php echo $row['company_id']; ?>"
                                class="action-btn-p btn-edit shadow-sm" title="Modify Entity Specs">
                                <i class="far fa-edit"></i>
                            </a>
                            <a href="javascript:void(0);" class="action-btn-p btn-purge shadow-sm"
                                title="Revoke Partnership"
                                onclick="confirmRevocation(event, 'company_delete.php?del=<?php echo $row['company_id']; ?>', 'REVOCATION ALERT: Are you sure you want to permanently strip partnership status from this entity?');">
                                <i class="far fa-trash-alt"></i>
                            </a>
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

    .text-primary-soft {
        color: #818cf8;
    }

    .text-white-50 {
        color: rgba(255, 255, 255, 0.5) !important;
    }

    .extra-small {
        font-size: 10px;
    }

    .fs-16 {
        font-size: 1rem;
    }

    .fw-extrabold {
        font-weight: 800;
    }

    /* Buttons */
    .btn-blur-indigo {
        background: rgba(99, 102, 241, 0.2);
        color: white;
        border: 1px solid rgba(99, 102, 241, 0.3);
        backdrop-filter: blur(8px);
        transition: 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-blur-indigo:hover {
        background: #6366f1;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.4);
        color: white;
    }

    .btn-outline-white-10 {
        border: 1px solid var(--glass-border);
        color: rgba(255, 255, 255, 0.5);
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

    /* Entity Cards */
    .entity-card {
        background: #151e30 !important;
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        transition: 0.4s;
        padding: 12px 20px !important;
    }

    .entity-card:hover {
        background: #1c273d !important;
        transform: scale(1.01);
        border-color: rgba(255, 255, 255, 0.15);
    }

    .company-orb {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #1f2937;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--glass-border);
    }

    .company-orb .initials {
        font-weight: 800;
        font-size: 0.95rem;
        color: #6366f1;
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

    .premium-stat-card h2 {
        font-size: 1.25rem !important;
    }

    .premium-stat-card .small {
        font-size: 10px !important;
    }
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        $('#companySearch').on('keyup', function () {
            var value = $(this).val().toLowerCase();
            $("#companyStream .entity-card").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>

</body>

</html>