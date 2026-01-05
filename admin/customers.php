<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
?>

<div class="container-fluid pf-4 px-lg-5">
    <!-- Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Admin <span
                    class="text-primary-gradient">Management</span></h4>
            <p class="text-white-50 extra-small fw-light mb-0">Manage system administrators and permissions</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex gap-2">
                <a href="add_customer.php"
                    class="btn btn-blur-indigo py-2 px-3 rounded-3 shadow-lg text-decoration-none small">
                    <i class="fas fa-plus-circle me-1"></i> Add New Admin
                </a>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-2 mb-4">
        <?php
        $total_admins = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM admin_login"))['c'];
        $super_admins = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM admin_login WHERE admin_type = '1'"))['c'];
        $customer_admins = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM admin_login WHERE admin_type = '2'"))['c'];
        ?>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Total Admins</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary"><?php echo $total_admins; ?></h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-blue shadow-blue">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Super Admins</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary"><?php echo $super_admins; ?></h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-emerald shadow-emerald">
                        <i class="fas fa-crown"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="premium-stat-card bg-glass-1 p-4 shadow-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Standard Admins</span>
                        <h2 class="text-white fw-bold mb-0 display-6 font-primary"><?php echo $customer_admins; ?></h2>
                    </div>
                    <div class="stat-icon-wrapper bg-soft-purple shadow-purple">
                        <i class="fas fa-users-cog"></i>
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
                    <input type="text" id="adminSearch"
                        class="form-control bg-transparent border-0 text-white py-2 ps-2 small"
                        placeholder="Search admins...">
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
        <div class="col-lg-3">Admin Details</div>
        <div class="col-lg-2">Role</div>
        <div class="col-lg-3">Email</div>
        <div class="col-lg-3 text-md-end pe-4">Actions</div>
    </div>

    <div id="adminStream" class="pb-5">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM admin_login ORDER BY id DESC");
        while ($row = mysqli_fetch_array($query)) {
            $initial = strtoupper(substr($row['first_name'], 0, 1));
            $is_super = ($row['admin_type'] == '1');
            ?>
            <div class="admin-card shadow-hover mb-3 p-4 animate__animated animate__fadeInUp">
                <div class="row align-items-center">
                    <!-- ID -->
                    <div class="col-lg-1 d-none d-lg-block text-center text-white-50 fw-bold">
                        #<?php echo str_pad($row['id'], 2, '0', STR_PAD_LEFT); ?>
                    </div>

                    <!-- Identity -->
                    <div class="col-lg-4 col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="profile-orb-wrapper me-2">
                                <div class="profile-orb <?php echo $is_super ? 'border-emerald' : 'shadow-blue'; ?>">
                                    <span
                                        class="initials <?php echo $is_super ? 'text-emerald' : ''; ?>"><?php echo $initial; ?></span>
                                </div>
                            </div>
                            <div>
                                <p class="text-white fw-bold mb-0" style="font-size: 13px;">
                                    <?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?>
                                </p>
                                <span class="text-white-50 extra-small"
                                    style="font-size: 9px;">@<?php echo htmlspecialchars($row['admin_username']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Type -->
                    <div class="col-lg-3 col-md-3">
                        <?php if ($is_super): ?>
                            <div class="pro-tag expert shadow-emerald-light">
                                <i class="fas fa-shield-alt me-2" style="font-size: 10px;"></i> Super Admin
                            </div>
                        <?php else: ?>
                            <div class="pro-tag shadow-blue-light"
                                style="background: rgba(99, 102, 241, 0.1); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.2);">
                                <i class="fas fa-user-shield me-2" style="font-size: 10px;"></i> Standard
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Email -->
                    <div class="col-lg-2 d-none d-lg-block">
                        <span class="text-white-50 extra-small fw-500"
                            style="font-size: 10px;"><?php echo htmlspecialchars($row['admin_email']); ?></span>
                    </div>

                    <!-- Actions -->
                    <div class="col-lg-2 col-md-3 text-md-end">
                        <div class="d-flex gap-2 justify-content-md-end justify-content-start mt-3 mt-md-0">
                            <a href="customer_edit.php?edit=<?php echo $row['id']; ?>"
                                class="action-btn-p btn-edit shadow-sm" title="Modify Access">
                                <i class="far fa-edit"></i>
                            </a>
                            <a href="javascript:void(0);" class="action-btn-p btn-purge shadow-sm"
                                title="Revoke Permissions"
                                onclick="confirmRevocation(event, 'customer_delete.php?del=<?php echo $row['id']; ?>', 'REVOCATION ALERT: Are you sure you want to permanently strip admin permissions from this user?');">
                                <i class="fas fa-user-minus"></i>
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

    .text-white-50 {
        color: rgba(255, 255, 255, 0.5) !important;
    }

    .text-emerald {
        color: #34d399;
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

    .search-input-group input::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    /* Admin Cards */
    .admin-card {
        background: #151e30 !important;
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        transition: 0.4s;
        padding: 12px 20px !important;
    }

    .admin-card:hover {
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

    .border-emerald {
        border-color: rgba(16, 185, 129, 0.3);
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.1);
    }

    .profile-orb .initials {
        font-weight: 800;
        font-size: 0.95rem;
        color: #6366f1;
    }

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
        background: rgba(16, 185, 129, 0.1);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.2);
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

<script>
    $(document).ready(function () {
        $('#adminSearch').on('keyup', function () {
            var value = $(this).val().toLowerCase();
            $("#adminStream .admin-card").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>

</body>

</html>