<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');

// Fetch Metrics
$total_jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM all_jobs"))['count'];
$total_apps = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM job_apply"))['count'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM jobseeker"))['count'];
$total_companies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM company"))['count'];

// Fetch Recent Activity
$recent_apps = mysqli_query($conn, "
    SELECT job_apply.*, all_jobs.job_title, jobseeker.first_name, jobseeker.last_name 
    FROM job_apply 
    JOIN all_jobs ON job_apply.id_job = all_jobs.job_id 
    JOIN jobseeker ON job_apply.job_seeker = jobseeker.email 
    ORDER BY job_apply.id DESC LIMIT 5
");
?>

<div class="container-fluid">
  <div class="row mb-2">
    <div class="col-12 text-start">
      <h6 class="fw-bold mb-0">Dashboard Overview</h6>
      <p class="text-secondary extra-small mb-0" style="font-size: 9px;">Welcome to your admin control panel.</p>
    </div>
  </div>

  <!-- Stats Grid -->
  <div class="row g-2 mb-3">
    <div class="col-md-3">
      <div class="stats-card">
        <div class="stats-icon icon-blue">
          <i class="fas fa-briefcase"></i>
        </div>
        <div class="stats-number"><?php echo number_format($total_jobs); ?></div>
        <div class="stats-label">Total Jobs</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="stats-icon icon-purple">
          <i class="fas fa-paper-plane"></i>
        </div>
        <div class="stats-number"><?php echo number_format($total_apps); ?></div>
        <div class="stats-label">Total Applications</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="stats-icon icon-green">
          <i class="fas fa-user-graduate"></i>
        </div>
        <div class="stats-number"><?php echo number_format($total_users); ?></div>
        <div class="stats-label">Total Students</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="stats-icon icon-orange">
          <i class="fas fa-building"></i>
        </div>
        <div class="stats-number"><?php echo number_format($total_companies); ?></div>
        <div class="stats-label">Total Companies</div>
      </div>
    </div>
  </div>

  <div class="row g-2">
    <!-- Analytics Chart -->
    <div class="col-lg-8">
      <div class="recent-activity h-100">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <p class="m-0 fw-bold extra-small" style="font-size: 10px;">Applications Analytics</p>
          <div class="badge bg-primary bg-opacity-10 text-primary px-1 py-0"
            style="font-size: 8px; letter-spacing: 0.3px;">LIVE</div>
        </div>
        <canvas id="engagementChart" style="max-height: 200px;"></canvas>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
      <div class="row g-2">
        <div class="col-12">
          <div class="recent-activity">
            <p class="mb-1 fw-bold extra-small" style="font-size: 10px;">Quick Actions</p>
            <div class="row g-2">
              <div class="col-6">
                <a href="add_create_job.php" class="action-btn">
                  <i class="fas fa-plus mb-2 d-block fa-lg text-primary"></i>
                  <span class="small font-weight-bold">POST JOB</span>
                </a>
              </div>
              <div class="col-6">
                <a href="category.php" class="action-btn">
                  <i class="fas fa-folder-plus mb-2 d-block fa-lg text-purple" style="color:#a855f7"></i>
                  <span class="small font-weight-bold">ADD CATEGORY</span>
                </a>
              </div>
              <div class="col-6">
                <a href="customers.php" class="action-btn">
                  <i class="fas fa-user-plus mb-2 d-block fa-lg text-green" style="color:#22c55e"></i>
                  <span class="small font-weight-bold">ADD ADMIN</span>
                </a>
              </div>
              <div class="col-6">
                <a href="applied_jobs.php" class="action-btn">
                  <i class="fas fa-file-export mb-2 d-block fa-lg text-orange" style="color:#f97316"></i>
                  <span class="small font-weight-bold">VIEW REPORTS</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-12">
          <div class="recent-activity">
            <p class="mb-1 fw-bold extra-small" style="font-size: 10px;">Recent Submissions</p>
            <div class="activity-list">
              <?php while ($app = mysqli_fetch_assoc($recent_apps)): ?>
                <div class="activity-item">
                  <div class="activity-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-user"></i>
                  </div>
                  <div>
                    <div class="fw-bold extra-small text-white" style="font-size: 9px; line-height: 1.1;">
                      <?php echo $app['first_name'] . ' ' . $app['last_name']; ?>
                    </div>
                    <div class="text-secondary" style="font-size: 8px;">Applied for <span
                        class="text-primary"><?php echo $app['job_title']; ?></span></div>
                  </div>
                </div>
              <?php endwhile; ?>
            </div>
            <a href="applied_jobs.php" class="btn btn-outline-secondary btn-sm w-100 mt-3 border-0">VIEW ALL
              SUBMISSIONS</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Real Data for Chart Intelligence -->
<?php
$months = [];
$counts = [];
for ($i = 5; $i >= 0; $i--) {
  $month_name = date('M', strtotime("-$i months"));
  $month_num = date('m', strtotime("-$i months"));
  $year_num = date('Y', strtotime("-$i months"));

  $month_query = mysqli_query($conn, "SELECT COUNT(*) as c FROM job_apply WHERE MONTH(created_at) = '$month_num' AND YEAR(created_at) = '$year_num'");
  $month_data = mysqli_fetch_assoc($month_query);

  $months[] = $month_name;
  $counts[] = $month_data['c'];
}
$js_labels = json_encode($months);
$js_data = json_encode($counts);
?>

<script>
  const ctx = document.getElementById('engagementChart').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?php echo $js_labels; ?>,
      datasets: [{
        label: 'System Applications',
        data: <?php echo $js_data; ?>,
        borderColor: '#6366f1',
        backgroundColor: 'rgba(99, 102, 241, 0.1)',
        borderWidth: 3,
        tension: 0.4,
        fill: true,
        pointBackgroundColor: '#6366f1',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 6,
        pointHoverRadius: 8
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: { color: 'rgba(255, 255, 255, 0.05)' },
          ticks: { color: '#94a3b8', font: { size: 11 } }
        },
        x: {
          grid: { display: false },
          ticks: { color: '#94a3b8', font: { size: 11 } }
        }
      }
    }
  });
</script>

</body>

</html>