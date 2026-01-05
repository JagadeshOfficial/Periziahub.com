<?php
include('../config/db.php');
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
$id = $_GET['edit'];
$query = mysqli_query($conn, "select * from admin_login where id = '$id'");
while ($row = mysqli_fetch_array($query)) {
    $email = $row['admin_email'];
    $first_name = $row['first_name'];
    $last_name = $row['last_name'];
    $admin_pass = $row['admin_pass'];
    $admin_username = $row['admin_username'];
    $admin_type = $row['admin_type'];
}

?>
<!-- Premium Header -->
<div class="container-fluid pf-4 px-lg-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Update <span
                    class="text-primary-gradient">Authority</span></h4>
            <p class="text-white-50 extra-small fw-light mb-0">Modify access permissions and guardian details</p>
        </div>
        <div class="col-md-5 text-md-end">
            <a href="customers.php" class="btn btn-outline-white-10 rounded-pill px-3 py-2 small text-decoration-none">
                <i class="fas fa-arrow-left me-1"></i> Return to Directory
            </a>
        </div>
    </div>

    <!-- Edit Form Container -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="premium-card p-5 animate__animated animate__fadeInUp">
                <form action="" method="post" name="customer_form" id="customer_form">
                    <div class="row g-4">
                        <!-- Personal Info Section -->
                        <div class="col-12">
                            <h6 class="text-white-50 extra-small fw-bold text-uppercase mb-3"
                                style="letter-spacing: 1px; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 10px;">
                                <i class="far fa-id-card me-2"></i>Identity Information
                            </h6>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-premium">First Name</label>
                            <div class="input-group-premium">
                                <span class="input-group-text"><i class="far fa-user"></i></span>
                                <input type="text" name="first_name" value="<?php echo $first_name; ?>"
                                    class="form-control" placeholder="Enter First Name">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-premium">Last Name</label>
                            <div class="input-group-premium">
                                <span class="input-group-text"><i class="far fa-user"></i></span>
                                <input type="text" name="last_name" value="<?php echo $last_name; ?>"
                                    class="form-control" placeholder="Enter Last Name">
                            </div>
                        </div>

                        <!-- Account Info Section -->
                        <div class="col-12 mt-4">
                            <h6 class="text-white-50 extra-small fw-bold text-uppercase mb-3"
                                style="letter-spacing: 1px; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 10px;">
                                <i class="fas fa-user-shield me-2"></i>Access Credentials
                            </h6>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-premium">Access Email</label>
                            <div class="input-group-premium">
                                <span class="input-group-text"><i class="far fa-envelope"></i></span>
                                <input type="email" name="email" value="<?php echo $email; ?>" class="form-control"
                                    placeholder="email@periziahub.com">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-premium">System Username</label>
                            <div class="input-group-premium">
                                <span class="input-group-text"><i class="fas fa-at"></i></span>
                                <input type="text" name="Username" value="<?php echo $admin_username; ?>"
                                    class="form-control" placeholder="username">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-premium">Secure Password</label>
                            <div class="input-group-premium">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                <input type="text" name="Password" value="<?php echo $admin_pass; ?>"
                                    class="form-control" placeholder="Enter Password">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-premium">Authorization Level</label>
                            <div class="input-group-premium">
                                <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                                <select name="admin_type" class="form-control form-select-premium">
                                    <option value="1" <?php echo ($admin_type == 1) ? 'selected' : ''; ?>>Super Admin
                                    </option>
                                    <option value="2" <?php echo ($admin_type == 2) ? 'selected' : ''; ?>>Customer Admin
                                    </option>
                                </select>
                            </div>
                        </div>

                        <input type="hidden" name="id" value="<?php echo $_GET['edit']; ?>">

                        <div class="col-12 mt-4 text-end">
                            <button type="submit" name="submit"
                                class="btn btn-blur-indigo px-5 py-3 rounded-3 shadow-lg fw-bold">
                                <i class="fas fa-save me-2"></i> Update Guardian Profile
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Premium Theme Architecture - Inline for Specificity */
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
        font-size: 11px;
    }

    .fw-extrabold {
        font-weight: 800;
    }

    /* Card Styling */
    .premium-card {
        background: #151e30;
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    /* Form Inputs */
    .form-label-premium {
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
    }

    .input-group-premium {
        display: flex;
        align-items: center;
        background: rgba(0, 0, 0, 0.2);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        padding: 5px 15px;
        transition: 0.3s;
    }

    .input-group-premium:focus-within {
        border-color: #6366f1;
        box-shadow: 0 0 15px rgba(99, 102, 241, 0.1);
        background: rgba(0, 0, 0, 0.3);
    }

    .input-group-premium .input-group-text {
        background: transparent;
        border: none;
        color: #6366f1;
        padding-right: 15px;
        padding-left: 0;
    }

    .input-group-premium .form-control {
        background: transparent !important;
        border: none;
        color: white !important;
        box-shadow: none !important;
        padding: 10px 0;
        font-size: 14px;
    }

    .input-group-premium .form-control::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }

    /* Setup Dropdown Dark Mode */
    .form-select-premium {
        background-color: transparent !important;
        color: white !important;
        border: none;
        cursor: pointer;
    }

    .form-select-premium option {
        background-color: #151e30;
        color: white;
        padding: 10px;
    }

    /* Buttons */
    .btn-blur-indigo {
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: white;
        border: none;
        transition: 0.3s;
    }

    .btn-blur-indigo:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.4);
    }

    .btn-outline-white-10 {
        border: 1px solid var(--glass-border);
        color: rgba(255, 255, 255, 0.6);
        transition: 0.3s;
    }

    .btn-outline-white-10:hover {
        background: rgba(255, 255, 255, 0.05);
        color: white;
        border-color: rgba(255, 255, 255, 0.2);
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>


<?php
include('../config/db.php');

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $email = $_POST['email'];
    $Username = $_POST['Username'];
    $Password = $_POST['Password'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $admin_type = $_POST['admin_type'];

    $query = mysqli_query($conn, "update admin_login set admin_email='$email', admin_username='$Username', admin_pass='$Password', first_name='$first_name',last_name='$last_name',admin_type='$admin_type' where id='$id'");

    if ($query) {
        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'UPDATE SUCCESSFUL',
                    text: 'Guardian profile credentials and access levels have been re-synchronized.',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'premium-swal',
                        confirmButton: 'premium-confirm'
                    }
                }).then(() => {
                    window.location.href = 'customers.php';
                });
            });
        </script>";
    } else {
        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'SYSTEM ERROR',
                    text: 'Database synchronization failed. Please verify input integrity.',
                    icon: 'error',
                    customClass: {
                        popup: 'premium-swal',
                        confirmButton: 'premium-confirm'
                    }
                });
            });
        </script>";
    }
}
?>