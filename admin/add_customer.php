<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');

?>

<!-- Shrunken Breadcrumbs -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 10px;">
        <li class="breadcrumb-item"><a href="admin_dashboard.php"
                class="text-primary-soft text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="customers.php" class="text-primary-soft text-decoration-none">Admin Hub</a>
        </li>
        <li class="breadcrumb-item active text-white-50" aria-current="page">Onboard Guardian</li>
    </ol>
</nav>

<!-- Sophisticated Header -->
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Onboard <span
                class="text-primary-gradient">Guardian</span></h4>
        <p class="text-white-50 extra-small fw-light mb-0">Expanding the administrative oversight matrix</p>
    </div>
</div>
<div class="row justify-content-center pb-5">
    <div class="col-lg-6">
        <div class="bg-glass-2 p-4 rounded-3 border border-white-5 shadow-lg animate__animated animate__fadeInUp">
            <div id="msg"></div>
            <form action="" method="post" name="customer_form" id="customer_form">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Access Node (Email)</label>
                        <input type="email" name="email" id="email"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Enter guardian email" required>
                    </div>
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">System Username</label>
                        <input type="text" name="Username" id="Username"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Enter system handle" required>
                    </div>
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Authorization Code</label>
                        <input type="password" name="Password" id="Password"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Set secure password" required>
                    </div>
                    <div class="col-md-6">
                        <label class="text-white-50 extra-small mb-1">First Designation</label>
                        <input type="text" name="first_name" id="first_name"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="First name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="text-white-50 extra-small mb-1">Last Designation</label>
                        <input type="text" name="last_name" id="last_name"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Last name" required>
                    </div>
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Authorization Tier</label>
                        <select name="admin_type"
                            class="form-select bg-dark border-secondary text-white small py-2 px-3" id="admin_type">
                            <option value="1">ROOT OPERATOR (Super Admin)</option>
                            <option value="2">ADMINISTRATOR (Standard Admin)</option>
                        </select>
                    </div>
                    <div class="col-12 mt-4 text-center">
                        <button type="button" name="submit" id="submit"
                            class="btn btn-blur-indigo px-5 py-2 rounded-3 small fw-bold" style="color: #818cf8;">
                            <i class="fas fa-plus-circle me-1"></i> Deploy Guardian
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
        $('#example').DataTable();
    });
</script>
<script>
    $(document).ready(function () {
        $("#submit").click(function () {
            var data = $("#customer_form").serialize();

            $.ajax({
                type: "POST",
                url: "Customer_add.php",
                data: data,
                success: function (data) {
                    if (data.trim() == "Success") {
                        Swal.fire({
                            title: 'GUARDIAN DEPLOYED',
                            text: 'Administrative oversight expanded successfully.',
                            icon: 'success',
                            customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                        }).then(() => {
                            window.location.href = 'Customers.php';
                        });
                    } else {
                        Swal.fire({
                            title: 'DEPLOYMENT ERROR',
                            text: data,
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

    .form-select {
        background-color: transparent !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 0.75rem center !important;
        background-size: 16px 12px !important;
        color: white !important;
    }

    .form-select option {
        background-color: #151e30 !important;
        color: white !important;
    }
</style>

</body>

</html>