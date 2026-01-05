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
        <img src="https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg?auto=compress&cs=tinysrgb&w=1260"
            class="auth-image" alt="Team Career Development">
        <div class="position-absolute bottom-0 start-0 p-5 z-index-2 w-100">
            <h2 class="display-5 fw-bold text-white mb-3">Your future, <span
                    class="text-primary italic">engineered.</span></h2>
            <p class="text-white opacity-75 lead">Join 2 million+ professionals who have already unlocked their
                potential with Periziahub.</p>
        </div>
    </div>

    <!-- Right Side: Interaction Form -->
    <div class="auth-form-side">
        <div class="auth-card-premium" style="max-width: 700px; margin: 0 auto;">
            <div class="text-center mb-5">
                <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2 mb-3">CHOOSE YOUR
                    PATH</span>
                <h1 class="display-6 fw-bold text-white">Create <span class="text-primary">Account.</span></h1>
                <p class="text-secondary small">Begin your ascent to professional excellence</p>
            </div>

            <form id="signupForm">
                <div class="form-grid-auth">
                    <div class="mb-3">
                        <label class="text-secondary small fw-bold mb-2">FIRST NAME</label>
                        <input type="text" name="first_name" class="form-control contact-input" placeholder="e.g. Sara"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="text-secondary small fw-bold mb-2">LAST NAME</label>
                        <input type="text" name="last_name" class="form-control contact-input"
                            placeholder="e.g. Jenkins" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-secondary small fw-bold mb-2">EMAIL ADDRESS</label>
                    <input type="email" name="email" class="form-control contact-input" placeholder="name@career.com"
                        required>
                </div>

                <div class="form-grid-auth">
                    <div class="mb-3">
                        <label class="text-secondary small fw-bold mb-2">MOBILE NUMBER</label>
                        <input type="tel" name="mobile_number" class="form-control contact-input"
                            placeholder="+1 (000) 000-0000" required>
                    </div>
                    <div class="mb-3">
                        <label class="text-secondary small fw-bold mb-2">DATE OF BIRTH</label>
                        <input type="date" name="dob" class="form-control contact-input" required>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="text-secondary small fw-bold mb-2">SET PASSWORD</label>
                    <input type="password" name="password" class="form-control contact-input" placeholder="••••••••"
                        required>
                </div>

                <div class="mb-4">
                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold fs-5 shadow-lg">
                        Initialize Account <i class="fas fa-rocket ms-2 mt-1"></i>
                    </button>
                </div>
            </form>

            <div class="text-center mt-4">
                <p class="text-secondary small mb-0">Already a member? <a href="job-post.php"
                        class="auth-nav-link ms-1">Sign In Instead</a></p>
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
        $('#signupForm').on('submit', function (e) {
            e.preventDefault();
            const btn = $(this).find('button');
            const originalContent = btn.html();
            btn.prop('disabled', true).html('<i class="fas fa-circle-notch fa-spin"></i> Initializing...');

            $.ajax({
                url: 'actions/auth/signup.php',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'success') {
                        const toast = $('#toast');
                        toast.css('background', '#10b981').text(response.message).fadeIn();
                        // Optional: Clear form
                        $('#signupForm')[0].reset();
                        btn.prop('disabled', false).html(originalContent);
                        // setTimeout(() => window.location.href = 'job-post.php', 3000); 
                    } else {
                        showToast(response.message);
                        btn.prop('disabled', false).html(originalContent);
                    }
                },
                error: function () {
                    showToast('Registration failed. Please try again.');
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