<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
include('../config/db.php');

// Get the job ID from the URL
$edit = $_GET['edit'];

// Fetch job details from the database
$query = mysqli_query($conn, "SELECT * FROM all_jobs WHERE job_id='$edit'");
while ($row = mysqli_fetch_array($query)) {
    $Title = $row['job_title'];
    $des = $row['des'];
    $country = $row['country'];
    $state = $row['state'];
    $city = $row['city'];
    $category_id = $row['category'];
    $keyword = $row['Keyword'];
    // Fetch new fields if they exist, otherwise default to empty
    $job_type = isset($row['job_type']) ? $row['job_type'] : '';
    $salary_min = isset($row['salary_min']) ? $row['salary_min'] : '';
    $salary_max = isset($row['salary_max']) ? $row['salary_max'] : '';
    $experience = isset($row['experience']) ? $row['experience'] : '';
    $deadline = isset($row['deadline']) ? $row['deadline'] : '';
}
?>

<!-- Breadcrumbs -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 10px;">
        <li class="breadcrumb-item"><a href="admin_dashboard.php"
                class="text-primary-soft text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="Job_create.php" class="text-primary-soft text-decoration-none">Jobs</a>
        </li>
        <li class="breadcrumb-item active text-white-50" aria-current="page">Edit Job</li>
    </ol>
</nav>

<!-- Header -->
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Edit <span
                class="text-primary-gradient">Job</span></h4>
        <p class="text-white-50 extra-small fw-light mb-0">Update job listing details</p>
    </div>
</div>

<div class="row justify-content-center pb-5">
    <div class="col-lg-7">
        <div class="bg-glass-2 p-4 rounded-3 border border-white-5 shadow-lg animate__animated animate__fadeInUp">
            <div id="msg"></div>
            <form action="" method="post" name="job_form" id="job_form">
                <input type="hidden" name="job_id" value="<?php echo $edit; ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-white-50 extra-small mb-1">Job Title</label>
                        <input type="text" value="<?php echo $Title; ?>" name="job_title" id="job_title"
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
                                <option value="<?php echo $c_row['id'] ?>" <?php echo $category_id == $c_row['id'] ? 'selected' : ''; ?>><?php echo $c_row['category']; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="text-white-50 extra-small mb-1">Job Type</label>
                        <select name="job_type" class="form-select bg-dark border-secondary text-white small py-2 px-3">
                            <option value="Full Time" <?php echo $job_type == 'Full Time' ? 'selected' : ''; ?>>Full Time
                            </option>
                            <option value="Part Time" <?php echo $job_type == 'Part Time' ? 'selected' : ''; ?>>Part Time
                            </option>
                            <option value="Contract" <?php echo $job_type == 'Contract' ? 'selected' : ''; ?>>Contract
                            </option>
                            <option value="Internship" <?php echo $job_type == 'Internship' ? 'selected' : ''; ?>>
                                Internship
                            </option>
                            <option value="Freelance" <?php echo $job_type == 'Freelance' ? 'selected' : ''; ?>>Freelance
                            </option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="text-white-50 extra-small mb-1">Experience Level</label>
                        <select name="experience"
                            class="form-select bg-dark border-secondary text-white small py-2 px-3">
                            <option value="Fresher" <?php echo $experience == 'Fresher' ? 'selected' : ''; ?>>Fresher (0-1
                                yrs)</option>
                            <option value="Junior" <?php echo $experience == 'Junior' ? 'selected' : ''; ?>>Junior (1-3
                                yrs)
                            </option>
                            <option value="Mid-Level" <?php echo $experience == 'Mid-Level' ? 'selected' : ''; ?>>
                                Mid-Level
                                (3-5 yrs)</option>
                            <option value="Senior" <?php echo $experience == 'Senior' ? 'selected' : ''; ?>>Senior (5+
                                yrs)
                            </option>
                            <option value="Expert" <?php echo $experience == 'Expert' ? 'selected' : ''; ?>>Expert (8+
                                yrs)
                            </option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="text-white-50 extra-small mb-1">Application Deadline</label>
                        <input type="date" name="deadline" value="<?php echo $deadline; ?>"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3">
                    </div>

                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Job Description</label>
                        <textarea name="Description" id="Description"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Detailed responsibilities and requirements..." rows="6"
                            required><?php echo $des; ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="text-white-50 extra-small mb-1">Salary Range (Min - Max)</label>
                        <div class="input-group">
                            <input type="text" name="salary_min" value="<?php echo $salary_min; ?>"
                                class="form-control bg-dark border-secondary text-white small py-2 px-3"
                                placeholder="Min (e.g. 50k)">
                            <span class="input-group-text bg-dark border-secondary text-white-50">-</span>
                            <input type="text" name="salary_max" value="<?php echo $salary_max; ?>"
                                class="form-control bg-dark border-secondary text-white small py-2 px-3"
                                placeholder="Max (e.g. 80k)">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-white-50 extra-small mb-1">Skills / Keywords</label>
                        <input type="text" value="<?php echo $keyword; ?>"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3" name="Keyword"
                            id="Keyword" placeholder="e.g. Java, Spring Boot, AWS" required>
                    </div>

                    <div class="col-md-4">
                        <label class="text-white-50 extra-small mb-1">Country</label>
                        <select name="country" class="form-select bg-dark border-secondary text-white small py-2 px-3"
                            id="country" onchange="populateStates()">
                            <option value="">Select Country</option>
                            <option value="India" <?php echo $country === 'India' ? 'selected' : ''; ?>>India</option>
                            <option value="USA" <?php echo $country === 'USA' ? 'selected' : ''; ?>>USA</option>
                            <option value="UK" <?php echo $country === 'UK' ? 'selected' : ''; ?>>UK</option>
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
                            <i class="fas fa-save me-1"></i> Update Job
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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

        stateSelect.innerHTML = '<option value="">Select State</option>';
        citySelect.innerHTML = '<option value="">Select City</option>';

        if (stateOptions[country]) {
            stateOptions[country].forEach(state => {
                const option = document.createElement("option");
                option.value = state.name;
                option.textContent = state.name;
                if (state.name === "<?php echo $state; ?>") option.selected = true;
                stateSelect.appendChild(option);
            });
            // Pre-select city after populating states if state exists
            const currentState = "<?php echo $state; ?>";
            if (currentState && stateOptions[country].find(s => s.name === currentState)) {
                populateCities();
            }
        }
    }

    function populateCities() {
        const country = document.getElementById("country").value;
        const state = document.getElementById("state").value;
        const citySelect = document.getElementById("city");

        citySelect.innerHTML = '<option value="">Select City</option>';

        if (stateOptions[country]) {
            const selectedState = stateOptions[country].find(s => s.name === state);
            if (selectedState) {
                selectedState.cities.forEach(city => {
                    const option = document.createElement("option");
                    option.value = city;
                    option.textContent = city;
                    if (city === "<?php echo $city; ?>") option.selected = true;
                    citySelect.appendChild(option);
                });
            }
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        populateStates();
    });

    document.getElementById("submit").addEventListener("click", function () {
        const jobTitle = document.getElementById("job_title").value;
        const description = document.getElementById("Description").value;
        const country = document.getElementById("country").value;
        const state = document.getElementById("state").value;
        const city = document.getElementById("city").value;

        if (!jobTitle || !description || !country || !state || !city) {
            Swal.fire({ title: 'VALIDATION ERROR', text: 'Please fill out all required fields!', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
            return;
        }

        const data = $("#job_form").serialize();

        $.ajax({
            type: "POST",
            url: "job_update.php",
            data: data,
            success: function (response) {
                if (response.trim() === "Success") {
                    Swal.fire({
                        title: 'JOB UPDATED',
                        text: 'Job details updated successfully.',
                        icon: 'success',
                        customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                    }).then(() => {
                        window.location.href = 'Job_create.php';
                    });
                } else {
                    Swal.fire({
                        title: 'UPDATE ERROR',
                        text: response,
                        icon: 'error',
                        customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                    });
                }
            },
            error: function (xhr, status, error) {
                Swal.fire({ title: 'SYSTEM ERROR', text: 'An unexpected error occurred.', icon: 'error', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
            }
        });
    });
</script>