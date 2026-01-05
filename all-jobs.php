<?php
include("includes/header.php");
?>

<!-- Minimal Hero for All Jobs -->
<section class="hero-canvas" style="padding: 100px 0 60px;">
    <div class="blob" style="top: -100px; left: 100px; background: var(--secondary);"></div>
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-white mb-3">Explore All <span class="text-primary">Opportunities</span></h1>
        <p class="text-secondary opacity-75 mx-auto" style="max-width: 600px;">
            Dive into our complete database of global career paths. Filter, search, and find your next big move.
        </p>
    </div>
</section>

<!-- Advanced Search & Filter Section -->
<section class="py-5" style="background: rgba(255,255,255,0.02)">
    <div class="container">
        <!-- Search Bar Unified -->
        <div class="advanced-search-container mb-5">
            <form id="searchForm" class="row g-0">
                <div class="col-md-5">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-search ms-3 opacity-50"></i>
                        <input type="text" id="key" class="search-input-group"
                            placeholder="Keywords, title, or company">
                    </div>
                </div>
                <div class="col-md-4 border-start border-white border-opacity-10">
                    <div class="d-flex align-items-center h-100">
                        <i class="fas fa-layer-group ms-3 opacity-50"></i>
                        <select id="category" class="search-input-group bg-transparent border-0 text-white w-100">
                            <option value="" class="bg-dark">All Categories</option>
                            <?php
                            $cats = mysqli_query($conn, "SELECT * FROM job_category");
                            while ($c = mysqli_fetch_assoc($cats))
                                echo "<option value='" . $c['id'] . "' class='bg-dark'>" . $c['category'] . "</option>";
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 p-1">
                    <button type="submit" class="btn btn-primary w-100 h-100 rounded-pill fw-bold fs-5 shadow">
                        Update Results
                    </button>
                </div>
            </form>
        </div>

        <div class="row g-5">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-white">Advanced Filters</h5>
                        <button class="btn btn-link btn-sm text-primary p-0 text-decoration-none"
                            onclick="resetFilters()">Reset</button>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Employment Type</label>
                        <label class="custom-checkbox"><input type="checkbox" name="type" value="Full Time"> Full
                            Time</label>
                        <label class="custom-checkbox"><input type="checkbox" name="type" value="Part Time"> Part
                            Time</label>
                        <label class="custom-checkbox"><input type="checkbox" name="type" value="Contract">
                            Contract</label>
                        <label class="custom-checkbox"><input type="checkbox" name="type" value="Remote"> Remote
                            Only</label>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Experience Level</label>
                        <label class="custom-checkbox"><input type="checkbox" name="exp" value="entry"> Entry
                            Level</label>
                        <label class="custom-checkbox"><input type="checkbox" name="exp" value="mid"> Midweight</label>
                        <label class="custom-checkbox"><input type="checkbox" name="exp" value="senior">
                            Senior/Lead</label>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Salary Expectation</label>
                        <select id="salary_filter"
                            class="form-select bg-dark border-secondary border-opacity-25 text-white rounded-3">
                            <option value="">Any Salary</option>
                            <option value="0-50k">$0 - $50k</option>
                            <option value="50k-100k">$50k - $100k</option>
                            <option value="100k+">$100k+</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Main Job List -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <p id="jobCount" class="text-secondary mb-0">Discovering opportunities...</p>
                    <select class="btn btn-dark btn-sm rounded-pill px-3 border-secondary border-opacity-25">
                        <option>Most Recent</option>
                        <option>High Salary</option>
                    </select>
                </div>

                <div id="jobList">
                    <!-- Loaded via AJAX -->
                </div>

                <div id="pagination" class="d-flex justify-content-center mt-5"></div>
            </div>
        </div>
    </div>
</section>

<!-- Quick View Drawer -->
<div class="drawer-overlay" onclick="closeQuickView()"></div>
<div class="quick-view-drawer" id="quickView">
    <button class="btn btn-link text-white p-0 mb-4 text-decoration-none" onclick="closeQuickView()"><i
            class="fas fa-times me-2"></i> Close Details</button>
    <div id="quickViewContent"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function () {
        fetchJobs();
        $('#searchForm').on('submit', function (e) { e.preventDefault(); fetchJobs(); });
        $('input[type="checkbox"], #salary_filter').on('change', fetchJobs);
    });

    function showSkeletons() {
        let html = '';
        for (let i = 0; i < 6; i++) {
            html += `
            <div class="job-skeleton-card">
                <div class="d-flex align-items-center h-100">
                    <div class="skeleton me-4" style="width: 65px; height: 65px; border-radius: 16px;"></div>
                    <div class="flex-grow-1">
                        <div class="skeleton mb-2" style="width: 40%; height: 20px;"></div>
                        <div class="skeleton" style="width: 60%; height: 15px;"></div>
                    </div>
                    <div class="skeleton" style="width: 120px; height: 40px; border-radius: 20px;"></div>
                </div>
            </div>`;
        }
        $('#jobList').html(html);
    }

    function fetchJobs(page = 1) {
        const key = $('#key').val();
        const category = $('#category').val();
        showSkeletons();

        $.ajax({
            url: 'actions/jobs/fetch.php',
            type: 'GET',
            data: { key, category, page, per_page: 12 },
            success: function (response) {
                const res = JSON.parse(response);
                if (res.status === 'success') {
                    let html = '';
                    res.data.forEach(job => {
                        html += `
                        <div class="premium-job-card reveal active">
                            <div class="d-flex align-items-center">
                                <div class="company-logo-placeholder me-4">${job.company_name ? job.company_name.charAt(0) : 'P'}</div>
                                <div>
                                    <h4 class="mb-1 fw-bold text-white">${job.job_title}</h4>
                                    <div class="text-secondary small">
                                        <span class="me-3"><i class="fas fa-building me-1"></i> ${job.company_name || 'Hiring Company'}</span>
                                        <span class="me-3"><i class="fas fa-map-marker-alt me-1"></i> ${job.city}</span>
                                        <span class="applied-badge"><i class="fas fa-check-circle me-1"></i> Featured</span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button onclick="openQuickView(${job.job_id})" class="btn btn-outline-white border-opacity-25 px-4 rounded-pill fw-bold text-white">Preview</button>
                                <a href="job-single.php?id=${job.job_id}" class="btn btn-primary px-4 rounded-pill fw-bold">View Details</a>
                            </div>
                        </div>`;
                    });
                    $('#jobList').html(html || '<div class="text-center py-5 text-white opacity-50">No jobs found.</div>');
                    $('#jobCount').text(`${res.pagination.total} matching opportunities found`);
                    renderPagination(res.pagination);
                }
            }
        });
    }

    function openQuickView(id) {
        $('.drawer-overlay').fadeIn();
        $('#quickView').addClass('open');
        $('#quickViewContent').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>');
        $.get(`actions/jobs/details.php?id=${id}`)
            .done(function (response) {
                try {
                    // Handle case where response is already an object (jQuery sometimes auto-parses)
                    const res = typeof response === 'string' ? JSON.parse(response) : response;

                    if (res.status === 'success') {
                        const job = res.data;
                        $('#quickViewContent').html(`
                            <div class="mb-4">
                                <div class="company-logo-placeholder mb-3" style="width:80px; height:80px; font-size:2rem;">${job.company_name ? job.company_name.charAt(0) : 'C'}</div>
                                <h2 class="text-white fw-bold mb-1">${job.job_title}</h2>
                                <p class="text-primary fs-5 mb-0">${(job.company_name || 'Hiring Company')}</p>
                                <p class="text-secondary small"><i class="fas fa-map-marker-alt"></i> ${job.city}, ${job.state}</p>
                            </div>
                            <hr class="border-white border-opacity-10 my-4">
                            <h5 class="text-white fw-bold mb-3">About the Role</h5>
                            <div class="text-secondary opacity-75 mb-5 lh-lg">${job.des}</div>
                            <div class="stat-card p-4 mb-5">
                                <h6 class="text-white mb-2">Requirements:</h6>
                                <p class="text-secondary small mb-0">${job.Keyword}</p>
                            </div>
                            <a href="job-single.php?id=${job.job_id}" class="btn btn-primary w-100 py-3 rounded-3 fw-bold fs-5">Proceed to Apply</a>
                        `);
                    } else {
                        $('#quickViewContent').html(`<div class="text-center py-5 text-danger"><i class="fas fa-exclamation-circle fa-2x mb-3"></i><br>${res.message || 'Failed to load details.'}</div>`);
                    }
                } catch (e) {
                    console.error("Parse Error:", e, response);
                    $('#quickViewContent').html(`<div class="text-center py-5 text-warning"><i class="fas fa-exclamation-triangle fa-2x mb-3"></i><br>Error processing data. Check console.</div>`);
                }
            })
            .fail(function () {
                $('#quickViewContent').html(`<div class="text-center py-5 text-danger"><i class="fas fa-wifi fa-2x mb-3"></i><br>Network error. Please try again.</div>`);
            });
    }

    function closeQuickView() { $('.drawer-overlay').fadeOut(); $('#quickView').removeClass('open'); }
    function resetFilters() { $('input[type="checkbox"]').prop('checked', false); $('#salary_filter').val(''); fetchJobs(); }

    function renderPagination(p) {
        let html = '<ul class="pagination pagination-md">';
        for (let i = 1; i <= p.total_pages; i++) {
            html += `<li class="page-item ${i === p.current_page ? 'active' : ''}">
                        <a class="page-link bg-dark border-white border-opacity-10 text-white rounded-3 mx-1" href="javascript:void(0)" onclick="fetchJobs(${i})">${i}</a>
                     </li>`;
        }
        html += '</ul>';
        $('#pagination').html(html);
    }
</script>

<?php include("includes/footer.php"); ?>