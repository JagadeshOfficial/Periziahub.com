<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');

// Fetch Current Admin Data
$admin_email = $_SESSION['admin_email'];
$query = mysqli_query($conn, "SELECT * FROM admin_login WHERE admin_email = '$admin_email'");
$admin = mysqli_fetch_assoc($query);

// Handle Profile Update
if (isset($_POST['update_profile'])) {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);

    // Image Handling
    $img_sql = "";
    if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] == 0) {
        $img_name = time() . '_' . $_FILES['profile_img']['name'];
        if (!is_dir("../uploads"))
            mkdir("../uploads", 0777, true);
        if (move_uploaded_file($_FILES['profile_img']['tmp_name'], "../uploads/" . $img_name)) {
            $img_sql = ", img='$img_name'";
        }
    }

    $update = mysqli_query($conn, "UPDATE admin_login SET first_name='$first_name', last_name='$last_name', admin_username='$username' $img_sql WHERE admin_email='$admin_email'");
    if ($update) {
        $_SESSION['admin_username'] = $username;
        echo "<script>
            Swal.fire({
                title: 'IDENTITY SYNCED',
                text: 'Guardian profile synchronization complete.',
                icon: 'success',
                customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
            }).then(() => { window.location.href='admin_profile.php'; });
        </script>";
    }
}

// Handle Security Update
if (isset($_POST['update_security'])) {
    $current_pass = $_POST['current_pass'];
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];

    if ($current_pass == $admin['admin_pass']) {
        if ($new_pass === $confirm_pass) {
            $update = mysqli_query($conn, "UPDATE admin_login SET admin_pass='$new_pass' WHERE admin_email='$admin_email'");
            if ($update) {
                echo "<script>
                    Swal.fire({
                        title: 'SECURITY UPDATED',
                        text: 'Security protocols updated. New access codes active.',
                        icon: 'success',
                        customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                    }).then(() => { window.location.href='admin_profile.php'; });
                </script>";
            }
        } else {
            echo "<script>
                Swal.fire({
                    title: 'SYNC ERROR',
                    text: 'Credential mismatch in new access code fields.',
                    icon: 'error',
                    customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                });
            </script>";
        }
    } else {
        echo "<script>
            Swal.fire({
                title: 'ACCESS DENIED',
                text: 'Current authorization code is invalid.',
                icon: 'error',
                customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
            });
        </script>";
    }
}
?>

<div class="container-fluid px-lg-5">
    <!-- Premium Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Guardian <span
                    class="text-primary-gradient">Intelligence</span></h4>
            <p class="text-white-50 extra-small fw-light mb-0">Personal administrative access and security hub</p>
        </div>
    </div>

    <div class="row g-3">
        <!-- Identity Overview -->
        <div class="col-lg-4">
            <div class="bg-glass-1 p-4 rounded-3 border border-white-5 text-center mb-3">
                <div class="profile-orb-container mx-auto mb-3">
                    <div class="profile-orb shadow-blue"
                        style="width: 90px; height: 90px; font-size: 2.2rem; overflow: hidden; display: flex; align-items: center; justify-content: center; border-radius: 50%; border: 2px solid rgba(255,255,255,0.1); position: relative;">
                        <?php if ($admin['img']): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($admin['img']); ?>"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <?php echo strtoupper(substr($admin['first_name'], 0, 1)); ?>
                        <?php endif; ?>

                        <label for="profile_img_input" class="photo-edit-overlay">
                            <i class="fas fa-camera"></i>
                        </label>
                    </div>
                </div>
                <span
                    class="badge bg-soft-blue text-primary-soft extra-small px-3 py-1 rounded-pill border border-white-5 mb-2">
                    <i class="fas fa-shield-alt me-1"></i>
                    <?php echo ($admin['admin_type'] == '1') ? 'ROOT OPERATOR' : 'ADMINISTRATOR'; ?>
                </span>
                <h6 class="text-white fw-bold mb-0">
                    <?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?>
                </h6>
                <div class="mt-4 pt-4 border-top border-white-5">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50 extra-small">Registry ID</span>
                        <span class="text-white extra-small fw-bold">#CC_0<?php echo $admin['id']; ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-white-50 extra-small">Access Node</span>
                        <span
                            class="text-white extra-small"><?php echo htmlspecialchars($admin['admin_email']); ?></span>
                    </div>
                </div>
            </div>

            <div class="bg-glass-1 p-3 rounded-3 border border-white-5">
                <h6 class="text-white extra-small fw-bold mb-3 text-uppercase" style="letter-spacing: 1px;">System
                    Loadout</h6>
                <?php
                $my_jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM all_jobs WHERE customer_email='$admin_email'"))['c'];
                ?>
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon-wrapper bg-soft-blue me-3">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div>
                        <span class="text-white-50 extra-small d-block">Managed Assets</span>
                        <h6 class="text-white fw-bold mb-0"><?php echo $my_jobs; ?> Jobs</h6>
                    </div>
                </div>
            </div>
        </div>

        <!-- Configuration Terminals -->
        <div class="col-lg-8">
            <!-- Profile Settings -->
            <div class="bg-glass-2 p-4 rounded-3 border border-white-5 mb-4 animate__animated animate__fadeIn">
                <div class="d-flex align-items-center mb-4">
                    <div class="stat-icon-wrapper bg-soft-emerald me-3"
                        style="width: 32px; height: 32px; font-size: 14px;">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <h6 class="text-white fw-bold mb-0">Identity Configuration</h6>
                </div>

                <form method="POST" enctype="multipart/form-data" id="profile_form">
                    <input type="hidden" name="update_profile" value="1">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="text-white-50 extra-small mb-1">System Username</label>
                            <input type="text" name="username"
                                class="form-control bg-dark border-secondary text-white small py-2 px-3"
                                value="<?php echo htmlspecialchars($admin['admin_username']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="text-white-50 extra-small mb-1">First Designation</label>
                            <input type="text" name="first_name"
                                class="form-control bg-dark border-secondary text-white small py-2 px-3"
                                value="<?php echo htmlspecialchars($admin['first_name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="text-white-50 extra-small mb-1">Last Designation</label>
                            <input type="text" name="last_name"
                                class="form-control bg-dark border-secondary text-white small py-2 px-3"
                                value="<?php echo htmlspecialchars($admin['last_name']); ?>" required>
                        </div>
                        <input type="file" name="profile_img" id="profile_img_input" style="display: none;"
                            onchange="document.getElementById('profile_form').submit();">
                        <div class="col-12 mt-4">
                            <button type="submit" name="update_profile"
                                class="btn btn-blur-indigo px-4 py-2 rounded-3 small fw-bold" style="color: #818cf8;">
                                <i class="fas fa-sync me-1"></i> Synchronize Identity
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Security Terminal -->
            <div id="security" class="bg-glass-2 p-4 rounded-3 border border-white-5 animate__animated animate__fadeIn">
                <div class="d-flex align-items-center mb-4">
                    <div class="stat-icon-wrapper bg-soft-purple me-3"
                        style="width: 32px; height: 32px; font-size: 14px;">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h6 class="text-white fw-bold mb-0">Security Protocols</h6>
                </div>

                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="text-white-50 extra-small mb-1">Current Authorization Code</label>
                            <input type="password" name="current_pass"
                                class="form-control bg-dark border-secondary text-white small py-2 px-3"
                                placeholder="Enter current password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="text-white-50 extra-small mb-1">New Access Code</label>
                            <input type="password" name="new_pass"
                                class="form-control bg-dark border-secondary text-white small py-2 px-3"
                                placeholder="Set new password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="text-white-50 extra-small mb-1">Verify Access Code</label>
                            <input type="password" name="confirm_pass"
                                class="form-control bg-dark border-secondary text-white small py-2 px-3"
                                placeholder="Confirm new password" required>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" name="update_security"
                                class="btn btn-outline-danger px-4 py-2 rounded-3 small">
                                <i class="fas fa-key me-1"></i> Re-encrypt Access
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .text-primary-soft {
        color: #818cf8;
    }

    .extra-small {
        font-size: 10px;
    }

    .btn-outline-danger {
        border-color: rgba(239, 68, 68, 0.4);
        color: #ef4444;
    }

    .btn-outline-danger:hover {
        background: #ef4444;
        color: white;
    }

    .profile-orb-container {
        position: relative;
        width: 90px;
    }

    .photo-edit-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        top: 0;
        background: rgba(0, 0, 0, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: 0.3s;
        cursor: pointer;
        color: white;
        font-size: 1.2rem;
    }

    .profile-orb:hover .photo-edit-overlay {
        opacity: 1;
    }
</style>

</body>

</html>