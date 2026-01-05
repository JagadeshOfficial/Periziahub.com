<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
?>
<?php
$query = mysqli_query($conn, 'select * from job_category');
?>

<!-- Breadcrumbs -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 10px;">
        <li class="breadcrumb-item"><a href="admin_dashboard.php"
                class="text-primary-soft text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="Job_create.php" class="text-primary-soft text-decoration-none">Jobs</a>
        </li>
        <li class="breadcrumb-item active text-white-50" aria-current="page">Post Job</li>
    </ol>
</nav>

<!-- Header -->
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Post New <span
                class="text-primary-gradient">Job</span></h4>
        <p class="text-white-50 extra-small fw-light mb-0">Create a new job listing</p>
    </div>
</div>
<div class="row justify-content-center pb-5">
    <div class="col-lg-7">
        <div class="bg-glass-2 p-4 rounded-3 border border-white-5 shadow-lg animate__animated animate__fadeInUp">
            <div id="msg"></div>
            <form action="" method="post" name="job_form" id="job_form">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-white-50 extra-small mb-1">Job Title</label>
                        <input type="text" name="job_title" id="job_title"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="e.g. Senior Software Engineer" required>
                    </div>
                    <div class="col-md-6">
                        <label class="text-white-50 extra-small mb-1">Job Category</label>
                        <select name="category" class="form-select bg-dark border-secondary text-white small py-2 px-3"
                            id="category" required>
                            <?php
                            $c_query = mysqli_query($conn, 'select * from job_category');
                            while ($c_row = mysqli_fetch_array($c_query)) {
                                ?>
                                <option value="<?php echo $c_row['id'] ?>"><?php echo $c_row['category']; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="text-white-50 extra-small mb-1">Job Type</label>
                        <select name="job_type" class="form-select bg-dark border-secondary text-white small py-2 px-3">
                            <option value="Full Time">Full Time</option>
                            <option value="Part Time">Part Time</option>
                            <option value="Contract">Contract</option>
                            <option value="Internship">Internship</option>
                            <option value="Freelance">Freelance</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="text-white-50 extra-small mb-1">Experience Level</label>
                        <select name="experience"
                            class="form-select bg-dark border-secondary text-white small py-2 px-3">
                            <option value="Fresher">Fresher (0-1 yrs)</option>
                            <option value="Junior">Junior (1-3 yrs)</option>
                            <option value="Mid-Level">Mid-Level (3-5 yrs)</option>
                            <option value="Senior">Senior (5+ yrs)</option>
                            <option value="Expert">Expert (8+ yrs)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="text-white-50 extra-small mb-1">Application Deadline</label>
                        <input type="date" name="deadline"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3">
                    </div>

                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Job Description</label>
                        <textarea name="Description" id="Description"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Detailed responsibilities and requirements..." rows="6" required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="text-white-50 extra-small mb-1">Salary Range (Min - Max)</label>
                        <div class="input-group">
                            <input type="text" name="salary_min"
                                class="form-control bg-dark border-secondary text-white small py-2 px-3"
                                placeholder="Min (e.g. 50k)">
                            <span class="input-group-text bg-dark border-secondary text-white-50">-</span>
                            <input type="text" name="salary_max"
                                class="form-control bg-dark border-secondary text-white small py-2 px-3"
                                placeholder="Max (e.g. 80k)">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-white-50 extra-small mb-1">Skills / Keywords</label>
                        <input type="text" class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            name="Keyword" id="Keyword" placeholder="e.g. Java, Spring Boot, AWS" required>
                    </div>

                    <div class="col-md-4">
                        <label class="text-white-50 extra-small mb-1">Country</label>
                        <select name="country" class="form-select bg-dark border-secondary text-white small py-2 px-3"
                            id="country" onchange="populateStates()">
                            <option value="">Select Country</option>
                            <option value="India">India</option>
                            <option value="USA">USA</option>
                            <option value="UK">UK</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="text-white-50 extra-small mb-1">State</label>
                        <select name="state" class="form-select bg-dark border-secondary text-white small py-2 px-3"
                            id="state" onchange="populateCities()">
                            <option value="">Select State</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="text-white-50 extra-small mb-1">City</label>
                        <select name="city" class="form-select bg-dark border-secondary text-white small py-2 px-3"
                            id="city">
                            <option value="">Select City</option>
                        </select>
                    </div>

                    <div class="col-12 mt-4 text-center">
                        <button type="button" name="submit" id="submit"
                            class="btn btn-blur-indigo px-5 py-2 rounded-3 small fw-bold" style="color: #818cf8;">
                            <i class="fas fa-paper-plane me-1"></i> Post Job
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- jQuery -->

<!-- Custom Script -->
<script src="../Admin/js/countrystatecity.js"></script>



<script>
    $(document).ready(function () {
        $('#example').DataTable();
    });
</script>
<script>
    $(document).ready(function () {
        $("#submit").click(function () {
            var Description = $("#Description").val().trim();
            var job_title = $("#job_title").val().trim();
            var country = $("#country").val();
            var state = $("#state").val();
            var city = $("#city").val();

            if (job_title == '') {
                Swal.fire({ title: 'VALIDATION ERROR', text: 'Job Title is required.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }
            if (Description == '') {
                Swal.fire({ title: 'VALIDATION ERROR', text: 'Job Description is required.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }
            if (country == '' || state == '' || city == '') {
                Swal.fire({ title: 'VALIDATION ERROR', text: 'Location details (Country, State, City) are missing.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }

            var data = $("#job_form").serialize();

            $.ajax({
                type: "POST",
                url: "add_new_job.php",
                data: data,
                success: function (data) {
                    if (data.trim() == "Data has been successfully Inserted !") {
                        Swal.fire({
                            title: 'JOB POSTED',
                            text: 'New job created successfully.',
                            icon: 'success',
                            customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                        }).then(() => {
                            window.location.href = 'Job_create.php';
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
<script>
    const stateOptions = {
        India: [{
            name: "Maharashtra",
            cities: ["Mumbai", "Pune", "Nagpur"]
        },
        {
            name: "Karnataka",
            cities: ["Bengaluru", "Mysuru", "Mangaluru"]
        },
        {
            name: "Tamil Nadu",
            cities: ["Chennai", "Coimbatore", "Madurai"]
        }
        ],
        USA: [{
            name: "California",
            cities: ["Los Angeles", "San Francisco", "San Diego"]
        },
        {
            name: "Texas",
            cities: ["Houston", "Dallas", "Austin"]
        }
        ],
        UK: [{
            name: "England",
            cities: ["London", "Manchester", "Birmingham"]
        },
        {
            name: "Scotland",
            cities: ["Edinburgh", "Glasgow", "Aberdeen"]
        }
        ]
    };

    function populateStates() {
        const country = document.getElementById("country").value;
        const stateSelect = document.getElementById("state");
        const citySelect = document.getElementById("city");

        // Clear existing options
        stateSelect.innerHTML = '<option value="">Select State</option>';
        citySelect.innerHTML = '<option value="">Select City</option>';

        if (stateOptions[country]) {
            stateOptions[country].forEach(state => {
                const option = document.createElement("option");
                option.value = state.name;
                option.textContent = state.name;
                stateSelect.appendChild(option);
            });
        }
    }

    function populateCities() {
        const country = document.getElementById("country").value;
        const state = document.getElementById("state").value;
        const citySelect = document.getElementById("city");

        // Clear existing options
        citySelect.innerHTML = '<option value="">Select City</option>';

        if (stateOptions[country]) {
            const selectedState = stateOptions[country].find(s => s.name === state);
            if (selectedState) {
                selectedState.cities.forEach(city => {
                    const option = document.createElement("option");
                    option.value = city;
                    option.textContent = city;
                    citySelect.appendChild(option);
                });
            }
        }
    }
</script>

</body>

</html>