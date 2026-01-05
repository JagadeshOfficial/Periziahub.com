<?php
session_start();
if (isset($_SESSION['email'])) {
  header('Location: index.php');
  exit();
}
include("includes/header.php");
?>

<section class="auth-section">
  <!-- Left Side: Premium Image -->
  <div class="auth-image-side d-none d-lg-block">
    <img src="https://images.pexels.com/photos/3182811/pexels-photo-3182811.jpeg?auto=compress&cs=tinysrgb&w=1260"
      class="auth-image" alt="Collaboration and Career">
    <div class="position-absolute bottom-0 start-0 p-5 z-index-2 w-100">
      <h2 class="display-5 fw-bold text-white mb-3">Join a community of <span
          class="text-primary italic">visionaries.</span></h2>
      <p class="text-white opacity-75 lead">Your professional evolution starts here. Connect with leaders and innovators
        worldwide.</p>
    </div>
  </div>

  <!-- Right Side: Interaction Form -->
  <div class="auth-form-side">
    <div class="auth-card-premium">
      <div class="text-center mb-5">
        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2 mb-3">SECURE ACCESS</span>
        <h1 class="display-6 fw-bold text-white">Welcome <span class="text-primary">Back.</span></h1>
        <p class="text-secondary">Sign in to Periziahub to continue your journey</p>
      </div>

      <form id="loginForm">
        <div class="mb-4">
          <label class="text-secondary small fw-bold mb-2">EMAIL ADDRESS</label>
          <div class="input-group">
            <span class="input-group-text bg-white bg-opacity-5 border-0 text-secondary rounded-start-4"><i
                class="fas fa-envelope"></i></span>
            <input type="email" name="email" class="form-control contact-input rounded-end-4"
              placeholder="name@career.com" required>
          </div>
        </div>
        <div class="mb-5">
          <div class="d-flex justify-content-between">
            <label class="text-secondary small fw-bold mb-2">PASSWORD</label>
            <a href="forgot-password.php" class="small text-primary text-decoration-none fw-bold">Forgot?</a>
          </div>
          <div class="input-group">
            <span class="input-group-text bg-white bg-opacity-5 border-0 text-secondary rounded-start-4"><i
                class="fas fa-lock"></i></span>
            <input type="password" name="Password" class="form-control contact-input rounded-end-4"
              placeholder="••••••••" required>
          </div>
        </div>

        <div class="mb-4">
          <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold fs-5 shadow-lg">
            Sign In Now <i class="fas fa-arrow-right ms-2 mt-1"></i>
          </button>
        </div>
      </form>

      <div class="text-center mt-4">
        <p class="text-secondary small mb-0">Don't have an account? <a href="sign_up.php"
            class="auth-nav-link ms-1">Create Account</a></p>
      </div>
    </div>
  </div>
</section>

<!-- Toast Notification -->
<div id="toast"
  style="display:none; position: fixed; bottom: 2rem; right: 2rem; background: #ef4444; color: white; padding: 1rem 2rem; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.2); z-index: 2100;">
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
  $(document).ready(function () {
    $('#loginForm').on('submit', function (e) {
      e.preventDefault();
      const btn = $(this).find('button');
      const originalContent = btn.html();
      btn.prop('disabled', true).html('<i class="fas fa-circle-notch fa-spin"></i> Processing...');

      $.ajax({
        url: 'actions/auth/login.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (response) {
          if (response.status === 'success') {
            const toast = $('#toast');
            toast.css('background', '#10b981').text('Login Successful! Redirecting...').fadeIn();
            setTimeout(() => window.location.href = 'student_dashboard.php', 1000);
          } else {
            showToast(response.message);
            btn.prop('disabled', false).html(originalContent);
          }
        },
        error: function () {
          showToast('Authentication failed. Please check your credentials.');
          btn.prop('disabled', false).html(originalContent);
        }
      });
    });

    function showToast(msg) {
      const toast = $('#toast');
      toast.css('background', '#ef4444').text(msg).fadeIn();
      setTimeout(() => toast.fadeOut(), 3000);
    }
  });
</script>

<?php include("includes/footer.php"); ?>