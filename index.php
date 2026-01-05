<?php
session_start();
if (isset($_SESSION['email'])) {
  header("Location: student_dashboard.php");
  exit();
}
include("includes/header.php");
?>

<!-- Advanced Hero Section -->
<section class="hero-canvas">
  <div class="blob" style="top: -100px; left: -100px;"></div>
  <div class="blob" style="bottom: -100px; right: -100px; background: var(--secondary);"></div>

  <div class="container py-lg-5">
    <div class="row align-items-center">
      <div class="col-lg-7 text-center text-lg-start">
        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-4 py-2 mb-4 fs-6">
          ✨ Over 850,000+ new opportunities live
        </span>
        <h1 class="display-3 fw-bold mb-4 text-white">
          Discover your <span class="text-primary italic">dream</span> career path today.
        </h1>
        <p class="lead mb-5 text-secondary opacity-75 pe-lg-5">
          The ultimate bridge between ambition and excellence. We connect top-tier talent with world-leading visionary
          companies.
        </p>

        <!-- Advanced Search -->
        <div class="advanced-search-container">
          <form id="searchForm" class="row g-0">
            <div class="col-md-5">
              <div class="d-flex align-items-center">
                <i class="fas fa-search ms-3 opacity-50"></i>
                <input type="text" id="key" class="search-input-group" placeholder="Job title, keywords, or company">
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
                Search
              </button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-5 d-none d-lg-block position-relative">
        <div class="floating-img position-relative text-center">
          <div class="stat-card p-3 position-absolute shadow-lg reveal"
            style="top: 10%; right: -30px; z-index: 2; width: 220px; background: rgba(15, 23, 42, 0.95); border: 1px solid var(--primary);">
            <div class="d-flex align-items-center gap-2">
              <div class="bg-success rounded-circle" style="width:12px; height:12px; box-shadow: 0 0 10px #22c55e;">
              </div>
              <small class="text-white fw-bold">Live Recruitment</small>
            </div>
            <p class="text-secondary small mb-0 mt-2 text-start">Top companies are looking for talent right now!</p>
          </div>
          <!-- Premium Pexels Image -->
          <img
            src="https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=1600&h=900&dpr=1"
            class="img-fluid rounded-4 shadow-2xl" alt="Professional Success Management"
            style="object-fit: cover; height: 400px; width: 100%; border: 1px solid var(--glass-border);">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Trusted Ticker Module -->
<div class="ticker-wrap mt-n5">
  <div class="ticker">
    <div class="ticker-item"><i class="fab fa-google"></i> GOOGLE</div>
    <div class="ticker-item"><i class="fab fa-amazon"></i> AMAZON</div>
    <div class="ticker-item"><i class="fab fa-microsoft"></i> MICROSOFT</div>
    <div class="ticker-item"><i class="fab fa-apple"></i> APPLE</div>
    <div class="ticker-item"><i class="fab fa-spotify"></i> SPOTIFY</div>
    <div class="ticker-item"><i class="fab fa-slack"></i> SLACK</div>
    <div class="ticker-item"><i class="fab fa-stripe"></i> STRIPE</div>
    <div class="ticker-item"><i class="fab fa-airbnb"></i> AIRBNB</div>
    <!-- Duplicate for infinite effect -->
    <div class="ticker-item"><i class="fab fa-google"></i> GOOGLE</div>
    <div class="ticker-item"><i class="fab fa-amazon"></i> AMAZON</div>
    <div class="ticker-item"><i class="fab fa-microsoft"></i> MICROSOFT</div>
    <div class="ticker-item"><i class="fab fa-apple"></i> APPLE</div>
  </div>
</div>

<!-- Stats Section -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-number" data-target="850">0</div>
          <div class="text-secondary fw-bold">Thousand Jobs Live</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-number" data-target="25">0</div>
          <div class="text-secondary fw-bold">Verified Companies</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-number" data-target="120">0</div>
          <div class="text-secondary fw-bold">New Daily Signups</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- How It Works Module -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="text-primary fw-bold text-uppercase small letter-spacing-2">Simple Process</span>
      <h2 class="display-5 fw-bold text-white mt-2">Your Career Roadmap</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-4 reveal">
        <div class="step-card">
          <div class="step-number">01</div>
          <h4 class="text-white fw-bold">Create Profile</h4>
          <p class="text-secondary small">Tell us about your skills, experience, and what makes you unique in the
            world-class market.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="step-card">
          <div class="step-number">02</div>
          <h4 class="text-white fw-bold">Find Opportunity</h4>
          <p class="text-secondary small">Use our advanced AI filters to discover jobs that perfectly match your desired
            career path.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="step-card">
          <div class="step-number">03</div>
          <h4 class="text-white fw-bold">Get Your Dream Job</h4>
          <p class="text-secondary small">Apply directly and connect with visionaries looking for talent just like you.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Admin Gateway Module -->
<section class="py-5" style="background: linear-gradient(to bottom, transparent, rgba(99, 102, 241, 0.05))">
  <div class="container">
    <div class="cta-banner reveal">
      <div class="row align-items-center text-lg-start px-lg-5">
        <div class="col-lg-8">
          <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-1 mb-3 small fw-bold"
            style="letter-spacing: 2px;">SECURE GATEWAY</span>
          <h2 class="display-6 fw-bold text-white mb-3">Administrative Command</h2>
          <p class="text-secondary mb-0 pe-lg-5 opacity-75">Authorize global sectors, manage enterprise partners, and
            oversee the entire recruitment ecosystem with high-fidelity professional tools.</p>
        </div>
        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
          <a href="admin/admin_login.php" class="btn btn-primary px-5 py-3 rounded-pill fw-bold fs-5 shadow-lg">Enter
            Console <i class="fas fa-shield-halved ms-2"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Recent Openings Section -->
<section class="py-5" style="background: rgba(255,255,255,0.01)">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5 reveal">
      <div>
        <h2 class="display-6 fw-bold text-white mb-0">Discover <span class="text-primary italic">Featured</span> Jobs
        </h2>
        <p class="text-secondary mt-1">Curated positions from global technology leaders</p>
      </div>
      <a href="all-jobs.php" class="btn btn-outline-primary px-4 rounded-pill fw-bold">All Openings <i
          class="fas fa-chevron-right ms-2 small"></i></a>
    </div>

    <div id="jobList" class="row g-4 overflow-hidden">
      <!-- Skeletons initially loaded -->
    </div>

    <div class="text-center mt-5 reveal">
      <a href="all-jobs.php" class="btn btn-primary px-5 py-3 rounded-pill fw-bold fs-5 shadow-lg">Explore All
        Databases</a>
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="py-5 bg-dark">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <h2 class="display-5 fw-bold text-white">Candidate <span class="text-primary">Success Stories</span></h2>
    </div>
    <div class="row g-4">
      <div class="col-md-6 reveal">
        <div class="testimonial-card">
          <i class="fas fa-quote-right quote-icon"></i>
          <img src="https://i.pravatar.cc/150?u=1" class="testimonial-avatar" alt="User">
          <p class="text-secondary italic mb-4">"Periziahub completely transformed my job search. Within two weeks, I
            was interviewed by a top-tier design agency that matched my exact vision."</p>
          <h5 class="text-white fw-bold mb-0">Sarah Jenkins</h5>
          <small class="text-primary">UX Designer at Microsoft</small>
        </div>
      </div>
      <div class="col-md-6 reveal">
        <div class="testimonial-card">
          <i class="fas fa-quote-right quote-icon"></i>
          <img src="https://i.pravatar.cc/150?u=2" class="testimonial-avatar" alt="User">
          <p class="text-secondary italic mb-4">"The AI filtering system is revolutionary. I found my current software
            engineering role in days. Best platform I've ever used."</p>
          <h5 class="text-white fw-bold mb-0">Marcus Thorne</h5>
          <small class="text-primary">Full Stack Lead at Spotify</small>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Floating Support FAB -->
<div class="fab-support" onclick="alert('Live Support coming soon!')" title="Get Help">
  <i class="fas fa-headset"></i>
</div>

<!-- Quick View Drawer -->
<div class="drawer-overlay" onclick="closeQuickView()"></div>
<div class="quick-view-drawer" id="quickView">
  <button class="btn btn-link text-white p-0 mb-5 text-decoration-none d-flex align-items-center"
    onclick="closeQuickView()">
    <i class="fas fa-times-circle fs-3 me-2"></i> Close Details
  </button>
  <div id="quickViewContent"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
  $(document).ready(function () {
    fetchRecentJobs();
    animateStats();
    handleReveal();
    $(window).on('scroll', handleReveal);
  });

  function showSkeletons() {
    let html = '';
    for (let i = 0; i < 6; i++) {
      html += `<div class="col-lg-4 col-md-6"><div class="job-skeleton-card h-100"><div class="skeleton mb-4" style="width: 80px; height: 80px; border-radius: 24px;"></div><div class="skeleton mb-3" style="width: 70%; height: 25px;"></div><div class="skeleton mb-3" style="width: 50%; height: 15px;"></div><div class="skeleton mt-auto" style="width: 100%; height: 50px; border-radius: 12px;"></div></div></div>`;
    }
    $('#jobList').html(html);
  }

  function fetchRecentJobs() {
    showSkeletons();
    $.ajax({
      url: 'actions/jobs/fetch.php',
      type: 'GET',
      data: { page: 1, limit: 6 },
      success: function (response) {
        const res = JSON.parse(response);
        if (res.status === 'success') {
          let html = '';
          res.data.slice(0, 6).forEach(job => {
            html += `
                        <div class="col-lg-4 col-md-6">
                            <div class="job-grid-card reveal active">
                                <div>
                                    <div class="company-logo-square">${job.company_name ? job.company_name.charAt(0) : 'P'}</div>
                                    <h4 class="job-card-title">${job.job_title}</h4>
                                    <div class="job-card-meta">
                                        <p class="mb-1 small text-white opacity-75 fw-bold"><i class="fas fa-building me-2 text-primary"></i>${job.company_name}</p>
                                        <p class="mb-0 small"><i class="fas fa-map-marker-alt me-2 text-primary"></i>${job.city}</p>
                                    </div>
                                </div>
                                <div class="job-card-footer border-opacity-10">
                                    <span class="salary-badge">$75k - $120k</span>
                                    <button onclick="openQuickView(${job.job_id})" class="btn btn-link text-primary p-0 text-decoration-none fw-bold small">Preview Role</button>
                                </div>
                                <div class="mt-4">
                                    <a href="job-single.php?id=${job.job_id}" class="btn btn-primary w-100 rounded-pill fw-bold shadow">Apply Fast</a>
                                </div>
                            </div>
                        </div>`;
          });
          $('#jobList').html(html);
        }
      }
    });
  }

  function openQuickView(id) {
    $('.drawer-overlay').fadeIn();
    $('#quickView').addClass('open');
    $('#quickViewContent').html('<div class="text-center py-5 mt-5"><i class="fas fa-circle-notch fa-spin fa-3x text-primary"></i></div>');
    $.get(`actions/jobs/details.php?id=${id}`, function (response) {
      const res = JSON.parse(response);
      if (res.status === 'success') {
        const job = res.data;
        $('#quickViewContent').html(`
                    <div class="mb-5">
                        <div class="company-logo-square mb-4" style="width:100px; height:100px; font-size:2.5rem;">${job.company_name.charAt(0)}</div>
                        <h1 class="text-white fw-bold mb-2">${job.job_title}</h1>
                        <p class="text-primary fs-5 mb-0">${job.company_name}</p>
                        <p class="text-secondary"><i class="fas fa-map-marker-alt"></i> ${job.city}, ${job.state}</p>
                    </div>
                    <div class="d-flex gap-3 mb-5">
                        <div class="stat-card p-3 flex-grow-1 text-start">
                             <small class="text-secondary d-block">ESTIMATED SALARY</small>
                             <span class="text-white fw-bold">$75,000+</span>
                        </div>
                    </div>
                    <h5 class="text-white fw-bold mb-3">Job Summary</h5>
                    <div class="text-secondary opacity-75 mb-5 lh-lg">${job.des}</div>
                    <a href="job-single.php?id=${job.job_id}" class="btn btn-primary w-100 py-4 rounded-pill fw-bold fs-5 shadow">Send Application Now</a>
                `);
      }
    });
  }

  function closeQuickView() { $('.drawer-overlay').fadeOut(); $('#quickView').removeClass('open'); }

  function animateStats() {
    $('.stat-number').each(function () {
      const $this = $(this); const target = +$this.data('target'); let count = 0;
      const timer = setInterval(() => { count += Math.ceil(target / 50); if (count >= target) { $this.text(target + (target > 50 ? 'k+' : '+')); clearInterval(timer); } else { $this.text(count + '+'); } }, 30);
    });
  }

  function handleReveal() {
    var reveals = document.querySelectorAll(".reveal");
    for (var i = 0; i < reveals.length; i++) {
      var windowHeight = window.innerHeight;
      var elementTop = reveals[i].getBoundingClientRect().top;
      if (elementTop < windowHeight - 100) { reveals[i].classList.add("active"); }
    }
  }
</script>

<?php include("includes/footer.php"); ?>