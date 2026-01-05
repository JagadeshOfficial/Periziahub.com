<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
include('../config/db.php');

$id = $_GET['edit'];
$query = mysqli_query($conn, "select * from company where company_id = '$id'");
while ($row = mysqli_fetch_array($query)) {
    $company_name = $row['company'];
    $des = $row['des'];
    $admin = $row['admin'];
}
?>

<!-- Breadcrumbs -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 10px;">
        <li class="breadcrumb-item"><a href="admin_dashboard.php"
                class="text-primary-soft text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="create_company.php"
                class="text-primary-soft text-decoration-none">Companies</a></li>
        <li class="breadcrumb-item active text-white-50" aria-current="page">Update Company</li>
    </ol>
</nav>

<!-- Header -->
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Update <span
                class="text-primary-gradient">Company</span></h4>
        <p class="text-white-50 extra-small fw-light mb-0">Modify company partner details</p>
    </div>
</div>

<div class="row justify-content-center pb-5">
    <div class="col-lg-6">
        <div class="bg-glass-2 p-4 rounded-3 border border-white-5 shadow-lg animate__animated animate__fadeInUp">
            <div id="msg"></div>
            <form action="" method="post" name="customer_form" id="customer_form">
                <input type="hidden" name="id" id="id" value="<?php echo $_GET['edit']; ?>">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Company Name</label>
                        <input type="text" name="company" id="company" value="<?php echo $company_name; ?>"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Enter Company Name" required>
                    </div>
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Description</label>
                        <textarea name="des" id="des"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3" rows="4"
                            required><?php echo $des; ?></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Company Admin</label>
                        <select name="admin" class="form-select bg-dark border-secondary text-white small py-2 px-3"
                            id="admin">
                            <?php
                            $sql = mysqli_query($conn, "select * from admin_login where admin_type='2'");
                            while ($row = mysqli_fetch_array($sql)) {
                                ?>
                                <option value="<?php echo $row['admin_email']; ?>" <?php echo $row['admin_email'] == $admin ? 'selected' : ''; ?>>
                                    <?php echo $row['admin_email']; ?>
                                </option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-12 mt-4 text-center">
                        <button type="button" name="submit" id="submit"
                            class="btn btn-blur-indigo px-5 py-2 rounded-3 small fw-bold" style="color: #818cf8;">
                            <i class="fas fa-save me-1"></i> Update Company
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        $("#submit").click(function () {
            var company = $("#company").val().trim();
            var des = $("#des").val().trim();

            if (company == '') {
                Swal.fire({ title: 'VALIDATION ERROR', text: 'Company Name is required.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }
            if (des == '') {
                Swal.fire({ title: 'VALIDATION ERROR', text: 'Company Description is required.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }

            // Using standard form submission for now as the original code used PHP processing at the bottom of the file.
            // However, to keep it clean and use SweetAlert, we should switch to AJAX or intercept the submit.
            // Let's use AJAX to a new update_company.php file or self-post if we move PHP logic to top/separate file.
            // Since I am replacing the file, I will rewrite the PHP logic in a separate file or handle it here.
            // To be consistent with other pages like job_update.php, let's use AJAX.

            var data = $("#customer_form").serialize();

            $.ajax({
                type: "POST",
                url: "company_update.php", // We will create this
                data: data,
                success: function (response) {
                    if (response.trim() == "Success") {
                        Swal.fire({
                            title: 'COMPANY UPDATED',
                            text: 'Company details updated successfully.',
                            icon: 'success',
                            customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                        }).then(() => {
                            window.location.href = 'create_company.php';
                        });
                    } else {
                        Swal.fire({
                            title: 'UPDATE ERROR',
                            text: response,
                            icon: 'error',
                            customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                        });
                    }
                }
            });
        });
    });
</script>

<style>
    .text-primary-soft {
        color: #818cf8;
    }

    .extra-small {
        font-size: 10px;
    }

    /* Fixed Select Styling */
    .form-select {
        background-color: #0f172a !important;
        /* Dark Slate Blue */
        color: #ffffff !important;
        border: 1px solid #334155 !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 0.75rem center !important;
        background-size: 16px 12px !important;
    }

    /* Fixed Option Styling - Dark Mode */
    .form-select option {
        background-color: #0f172a !important;
        color: #ffffff !important;
    }

    /* Fallback for some browsers */
    option {
        background-color: #0f172a !important;
        color: #ffffff !important;
    }
</style>
</body>

</html>