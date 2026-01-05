<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
?>
<?php
include('../config/db.php');
$query = mysqli_query($conn, "select * from admin_login where admin_type='2'");

?>

<!-- Breadcrumbs -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 10px;">
        <li class="breadcrumb-item"><a href="admin_dashboard.php"
                class="text-primary-soft text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="create_company.php"
                class="text-primary-soft text-decoration-none">Companies</a></li>
        <li class="breadcrumb-item active text-white-50" aria-current="page">Add Company</li>
    </ol>
</nav>

<!-- Header -->
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Add <span
                class="text-primary-gradient">Company</span></h4>
        <p class="text-white-50 extra-small fw-light mb-0">Register a new company partner</p>
    </div>
</div>
<div class="row justify-content-center pb-5">
    <div class="col-lg-6">
        <div class="bg-glass-2 p-4 rounded-3 border border-white-5 shadow-lg animate__animated animate__fadeInUp">
            <div id="msg"></div>
            <form action="" method="post" name="Company_form" id="Company_form">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Company Name</label>
                        <input type="text" name="Company" id="Company"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Enter company name" required>
                    </div>
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Company Description</label>
                        <textarea name="Description" id="Description"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Brief description about the company..." rows="4" required></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Company Admin</label>
                        <div class="custom-select-wrapper">
                            <input type="hidden" name="Admin" id="Admin_Hidden">
                            <div class="custom-select-trigger" id="Admin_Trigger">
                                <span>Select Admin...</span>
                                <div class="arrow"></div>
                            </div>
                            <div class="custom-options" id="Admin_Options">
                                <?php
                                $query = mysqli_query($conn, "select * from admin_login where admin_type='2'");
                                while ($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <div class="custom-option" data-value="<?php echo $row['admin_email']; ?>">
                                        <?php echo $row['admin_email']; ?>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-4 text-center">
                        <button type="button" name="submit" id="submit"
                            class="btn btn-blur-indigo px-5 py-2 rounded-3 small fw-bold" style="color: #818cf8;">
                            <i class="fas fa-plus-circle me-1"></i> Add Company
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
        // Custom Dropdown Logic
        const wrapper = document.querySelector('.custom-select-wrapper');
        const trigger = document.getElementById('Admin_Trigger');
        const optionsContainer = document.getElementById('Admin_Options');
        const hiddenInput = document.getElementById('Admin_Hidden');

        if (trigger && wrapper) {
            trigger.addEventListener('click', function (e) {
                // Toggle open class
                const isOpen = wrapper.classList.contains('open');
                
                // Close all other instances if any (future proofing)
                document.querySelectorAll('.custom-select-wrapper').forEach(el => el.classList.remove('open'));

                if (!isOpen) {
                    wrapper.classList.add('open');
                }
                e.preventDefault(); 
                e.stopPropagation();
            });
        }

        document.querySelectorAll('.custom-option').forEach(option => {
            option.addEventListener('click', function (e) {
                if(trigger && hiddenInput) {
                    trigger.querySelector('span').textContent = this.textContent.trim();
                    hiddenInput.value = this.getAttribute('data-value');
                    wrapper.classList.remove('open');
                    
                    // Visual selection state
                    document.querySelectorAll('.custom-option').forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    e.stopPropagation();
                }
            });
        });

        document.addEventListener('click', function (e) {
            if (wrapper && !wrapper.contains(e.target)) {
                wrapper.classList.remove('open');
            }
        });

        $("#submit").click(function () {
            var Description = $("#Description").val().trim();
            var Company = $("#Company").val().trim();
            var Admin = $("#Admin_Hidden").val(); // Get value from hidden input

            if (Company == '') {
                Swal.fire({ title: 'VALIDATION ERROR', text: 'Company Name is required.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }
            if (Description == '') {
                Swal.fire({ title: 'VALIDATION ERROR', text: 'Company Description is required.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }
            if (Admin == '') { // Validate Admin selection
                Swal.fire({ title: 'VALIDATION ERROR', text: 'Please select a Company Admin.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }

            var data = $("#Company_form").serialize();

            $.ajax({
                type: "POST",
                url: "Company_add.php",
                data: data,
                success: function (data) {
                    if (data.trim() == "Success") {
                        Swal.fire({
                            title: 'COMPANY ADDED',
                            text: 'New company successfully added.',
                            icon: 'success',
                            customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                        }).then(() => {
                            window.location.href = 'create_company.php';
                        });
                    } else {
                        Swal.fire({
                            title: 'ERROR',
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

    /* Custom Select Styles */
    .custom-select-wrapper {
        position: relative;
        user-select: none;
        width: 100%;
    }

    .custom-select-trigger {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        font-weight: 400;
        line-height: 1.5;
        color: #fff;
        background-color: #151e30;
        /* Dark theme bg */
        border: 1px solid #334155;
        border-radius: 0.375rem;
        cursor: pointer;
        transition: border-color 0.2s;
    }

    .custom-select-trigger:hover {
        border-color: #818cf8;
    }

    .custom-options {
        position: absolute;
        display: none;
        top: 100%;
        left: 0;
        right: 0;
        border: 1px solid #334155;
        border-top: 0;
        background: #0f172a;
        /* Darker dropdown bg */
        transition: all 0.2s;
        opacity: 0;
        visibility: hidden;
        z-index: 9999;
        /* Higher z-index to float above everything */
        border-radius: 0 0 0.375rem 0.375rem;
        max-height: 200px;
        overflow-y: auto;
        margin-top: 4px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
    }

    .custom-select-wrapper.open .custom-options {
        opacity: 1;
        visibility: visible;
        display: block;
    }

    .custom-option {
        position: relative;
        display: block;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        color: #e2e8f0;
        cursor: pointer;
        border-bottom: 1px solid #1e293b;
    }

    .custom-option:last-child {
        border-bottom: none;
    }

    .custom-option:hover {
        background-color: #1e293b;
        color: #fff;
        padding-left: 1.25rem;
        /* Slide effect */
        transition: all 0.2s ease;
    }

    .custom-option.selected {
        background-color: #334155;
        color: #fff;
    }

    /* Arrow Icon */
    .arrow {
        width: 0.6em;
        height: 0.6em;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-size: contain;
        transition: transform 0.3s;
    }

    .custom-select-wrapper.open .arrow {
        transform: rotate(180deg);
    }

    /* Scrollbar for options */
    .custom-options::-webkit-scrollbar {
        width: 6px;
    }

    .custom-options::-webkit-scrollbar-track {
        background: #0f172a;
    }

    .custom-options::-webkit-scrollbar-thumb {
        background: #334155;
        border-radius: 3px;
    }

    .custom-options::-webkit-scrollbar-thumb:hover {
        background: #475569;
    }
</style>

</body>

</html>