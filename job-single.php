<?php
session_start();
$job_id = $_GET['id'] ?? 0;
include("includes/header.php");
?>

<!-- Hero Section with Glassmorphism -->
<section class="hero-canvas position-relative" style="padding-top: 150px; padding-bottom: 80px;">
    <div class="blob" style="top: -20%; left: -10%; opacity: 0.6;"></div>
    <div class="blob" style="bottom: -20%; right: -10%; background: var(--secondary); opacity: 0.4;"></div>

    <div class="container" id="heroContent">
        <!-- Skeleton Loader for Hero -->
        <div class="d-flex align-items-center animate-pulse">
            <div class="rounded-circle bg-white bg-opacity-10 me-4" style="width: 100px; height: 100px;"></div>
            <div class="w-100">
                <div class="h-25 bg-white bg-opacity-10 rounded w-50 mb-3"></div>
                <div class="h-25 bg-white bg-opacity-10 rounded w-25"></div>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-5" style="background: rgba(15, 23, 42, 0.95);">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column: Description -->
            <div class="col-lg-8">
                <div class="p-5 rounded-4 border border-white border-opacity-10 shadow-lg"
                    style="background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(10px);">

                    <h4 class="text-white fw-bold mb-4 d-flex align-items-center">
                        <i class="fas fa-file-alt text-primary me-3"></i> Job Description
                    </h4>

                    <div id="jobDescription" class="text-secondary opacity-75 lh-lg job-desc-content">
                        <!-- Skeleton for Description -->
                        <div class="vstack gap-3 animate-pulse">
                            <div class="bg-white bg-opacity-10 rounded p-2 w-100"></div>
                            <div class="bg-white bg-opacity-10 rounded p-2 w-100"></div>
                            <div class="bg-white bg-opacity-10 rounded p-2 w-75"></div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top border-white border-opacity-10">
                        <h5 class="text-white fw-bold mb-3">Required Skills</h5>
                        <div id="jobSkills" class="d-flex flex-wrap gap-2"></div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 120px;">
                    <!-- Action Card -->
                    <div class="p-4 rounded-4 border border-white border-opacity-10 shadow-lg mb-4"
                        style="background: rgba(30, 41, 59, 0.6); backdrop-filter: blur(10px);">

                        <h5 class="text-white fw-bold mb-4">Job Summary</h5>
                        <div id="jobSummary" class="vstack gap-3 mb-4">
                            <!-- Content loaded via JS -->
                        </div>

                        <div id="applyBtnArea">
                            <?php if (isset($_SESSION['email'])): ?>
                                <button class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-lg hvr-scale"
                                    id="applyBtn" onclick="applyNow(this)">
                                    Apply Now <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            <?php else: ?>
                                <a href="job-post.php" class="btn btn-outline-light w-100 py-3 rounded-pill fw-bold">
                                    Login to Apply
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Company Card -->
                    <div class="p-4 rounded-4 border border-white border-opacity-10 shadow-lg"
                        style="background: rgba(30, 41, 59, 0.4);">
                        <h6 class="text-white fw-bold mb-3 text-uppercase small ls-1">About Company</h6>
                        <div id="companyInfo" class="text-secondary small opacity-75">
                            Loading company details...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const jobId = <?= $job_id ?>;

    $(document).ready(function () {
        console.log("Starting job fetch for ID:", jobId);
        $.get(`actions/jobs/details.php?id=${jobId}`)
            .done(function (response) {
                console.log("Response received:", response);
                try {
                    const res = typeof response === 'string' ? JSON.parse(response) : response;
                    console.log("Parsed Data:", res);

                    if (res.status === 'success') {
                        const job = res.data;

                        // 1. Render Hero
                        $('#heroContent').html(`
                            <div class="row align-items-center">
                                <div class="col-lg-8">
                                    <div class="d-flex align-items-center mb-4">
                                         <div class="d-flex align-items-center justify-content-center bg-white rounded-3 p-3 shadow-lg me-4" style="width: 80px; height: 80px;">
                                            <i class="fas fa-building fa-2x text-dark"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-primary fw-bold text-uppercase mb-1 tracking-wide">${job.company_name || 'Hiring Company'}</h6>
                                            <h1 class="display-5 fw-bold text-white mb-0">${job.job_title}</h1>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap gap-4 text-white-50">
                                        <span><i class="fas fa-map-marker-alt text-warning me-2"></i>${job.city}, ${job.country}</span>
                                        <span><i class="fas fa-clock text-info me-2"></i>Posted Recently</span>
                                        <span><i class="fas fa-briefcase text-success me-2"></i>Full Time</span>
                                    </div>
                                </div>
                            </div>
                        `);

                        // 2. Render Description (Removed animation class to ensure visibility)
                        console.log("Rendering description:", job.des);
                        $('#jobDescription').html(job.des || '<p class="text-warning">No description available.</p>').removeClass('animate-pulse');

                        // 3. Render Skills
                        if (job.Keyword) {
                            const skills = job.Keyword.split(',');
                            $('#jobSkills').html(skills.map(s =>
                                `<span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill fw-normal">${s.trim()}</span>`
                            ).join(''));
                        }

                        // 4. Render Sidebar Summary
                        $('#jobSummary').html(`
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-dark bg-opacity-50">
                                <span class="text-secondary small"><i class="fas fa-layer-group me-2"></i>Category</span>
                                <span class="text-white fw-bold small text-end">${job.category || 'General'}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-dark bg-opacity-50">
                                <span class="text-secondary small"><i class="fas fa-map me-2"></i>Location</span>
                                <span class="text-white fw-bold small text-end">${job.city}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-dark bg-opacity-50">
                                <span class="text-secondary small"><i class="fas fa-dollar-sign me-2"></i>Salary</span>
                                <span class="text-white fw-bold small text-end">Competitive</span>
                            </div>
                        `);

                        // Handle Applied Status
                        if (job.has_applied) {
                            $('#applyBtnArea').html(`
                                <button class="btn btn-success w-100 py-3 rounded-pill fw-bold shadow-lg" disabled>
                                    <i class="fas fa-check-circle me-2"></i> Applied
                                </button>
                            `);
                        }

                        // 5. Company Info
                        $('#companyInfo').html(job.company_des ? job.company_des.substring(0, 200) + '...' : 'Innovative forward-thinking company looking for top talent.');

                    } else {
                        console.error("API returned error:", res.message);
                        showError(res.message || 'Job details not found.');
                    }
                } catch (e) {
                    console.error("JSON Pars error:", e);
                    showError('Failed to process job data.');
                }
            })
            .fail(function (jqXHR, textStatus, errorThrown) {
                console.error("AJAX Fail:", textStatus, errorThrown, jqXHR.responseText);
                showError('Network error: ' + textStatus + ' - ' + errorThrown);
            });
    });

    function showError(msg) {
        $('#heroContent').html(`<div class="alert alert-danger mb-0 border-0 bg-danger bg-opacity-25 text-white"><i class="fas fa-exclamation-triangle me-2"></i>${msg}</div>`);
        $('#jobDescription').html(`<div class="text-center py-5 text-white-50"><i class="fas fa-ghost fa-2x mb-3"></i><br>${msg}</div>`);
    }

    function applyNow(btn) {
        console.log("Apply Initiated");
        // Confirmation first
        Swal.fire({
            title: 'Apply for this position?',
            text: "Are you ready to submit your application?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#6366f1',
            cancelButtonColor: '#334155',
            confirmButtonText: 'Yes, Apply',
            background: '#1e293b',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                // UI Loading State
                const originalText = $(btn).html();
                $(btn).html('<i class="fas fa-circle-notch fa-spin me-2"></i> Sending...').prop('disabled', true);

                $.ajax({
                    url: 'actions/jobs/apply.php',
                    type: 'POST',
                    data: { job_id: jobId },
                    dataType: 'json',
                    timeout: 20000,
                    success: function (res) {
                        console.log("Server Response:", res);
                        if (res.status === 'success') {
                            // Success Toast
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: res.message,
                                showConfirmButton: false,
                                timer: 2000,
                                background: '#1e293b',
                                color: '#fff'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            // Error Toast
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'warning',
                                title: res.message,
                                showConfirmButton: false,
                                timer: 4000,
                                background: '#1e293b',
                                color: '#fff'
                            });
                            // Reset button
                            $(btn).html(originalText).prop('disabled', false);
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.error("AJAX Error:", textStatus, errorThrown, jqXHR.responseText);
                        let msg = 'Network error. Please try again.';
                        if (textStatus === 'timeout') msg = 'Request timed out.';

                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: msg,
                            showConfirmButton: false,
                            timer: 3000,
                            background: '#1e293b',
                            color: '#fff'
                        });
                        // Reset button
                        $(btn).html(originalText).prop('disabled', false);
                    }
                });
            }
        });
    }
</script>

<style>
    .swal2-container {
        z-index: 99999 !important;
    }

    .job-desc-content p {
        margin-bottom: 1.5rem;
    }

    .job-desc-content ul {
        padding-left: 1.2rem;
        margin-bottom: 1.5rem;
    }

    .job-desc-content li {
        margin-bottom: 0.5rem;
    }

    .animate-pulse {
        animation: pulse-bg 2s infinite;
    }

    @keyframes pulse-bg {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }

        100% {
            opacity: 1;
        }
    }

    .ls-1 {
        letter-spacing: 1px;
    }

    .tracking-wide {
        letter-spacing: 0.05em;
    }
</style>

<?php include("includes/footer.php"); ?>