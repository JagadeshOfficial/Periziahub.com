<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
?>

<!-- Shrunken Breadcrumbs -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 10px;">
        <li class="breadcrumb-item"><a href="admin_dashboard.php"
                class="text-primary-soft text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="category.php"
                class="text-primary-soft text-decoration-none">Intelligence</a></li>
        <li class="breadcrumb-item active text-white-50" aria-current="page">Deploy Sector</li>
    </ol>
</nav>

<!-- Sophisticated Header -->
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Deploy <span
                class="text-primary-gradient">Sector</span></h4>
        <p class="text-white-50 extra-small fw-light mb-0">Architecting new categorization matrices</p>
    </div>
</div>
<div class="row justify-content-center pb-5">
    <div class="col-lg-6">
        <div class="bg-glass-2 p-4 rounded-3 border border-white-5 shadow-lg animate__animated animate__fadeInUp">
            <div id="msg"></div>
            <form action="" method="post" name="Company_form" id="Company_form">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Sector Label (Name)</label>
                        <input type="text" name="category" id="category"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Enter sector label" required>
                    </div>
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Operational Brief (Description)</label>
                        <textarea name="Description" id="Description"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Define the sector scope..." rows="6" required></textarea>
                    </div>
                    <div class="col-12 mt-4 text-center">
                        <button type="button" name="submit" id="submit"
                            class="btn btn-blur-indigo px-5 py-2 rounded-3 small fw-bold" style="color: #818cf8;">
                            <i class="fas fa-layer-group me-1"></i> Authorize Sector
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
<script>
    $(document).ready(function () {
        $("#submit").click(function (e) {
            e.preventDefault();

            var category = $("#category").val().trim();
            var Description = $("#Description").val().trim();

            if (category === '') {
                Swal.fire({ title: 'PROTOCOL ERROR', text: 'Sector Label is required.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }

            if (Description === '') {
                Swal.fire({ title: 'PROTOCOL ERROR', text: 'Operational Briefing is required.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }

            var data = $("#Company_form").serialize();

            $.ajax({
                type: "POST",
                url: "category_add.php",
                data: data,
                beforeSend: function () {
                    $("#submit").prop("disabled", true);
                },
                success: function (response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'SECTOR AUTHORIZED',
                            text: 'New classification matrix successfully integrated.',
                            icon: 'success',
                            customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                        }).then(() => {
                            window.location.href = 'category.php';
                        });
                    } else {
                        Swal.fire({
                            title: 'DEPLOYMENT ERROR',
                            text: response.message || response.status,
                            icon: 'error',
                            customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                        });
                    }
                    $("#submit").prop("disabled", false);
                },
                error: function () {
                    Swal.fire({
                        title: 'NETWORK ERROR',
                        text: 'Sector authorization failure. Check system link.',
                        icon: 'error',
                        customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                    });
                    $("#submit").prop("disabled", false);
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
</style>