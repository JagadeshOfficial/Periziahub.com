<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');

if (isset($_POST['submit'])) {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $grade = mysqli_real_escape_string($conn, $_POST['inter_grade']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT email FROM jobseeker WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "CRITICAL ERROR: This identity (Email) is already registered in the core database.";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO jobseeker (first_name, last_name, email, password, mobile_number, dob, inter_grade) VALUES ('$first_name', '$last_name', '$email', '$password', '$mobile', '$dob', '$grade')");
        if ($insert) {
            echo "<script>
                Swal.fire({
                    title: 'ENROLLMENT SUCCESS',
                    text: 'New Talent has been successfully synchronized into the ecosystem.',
                    icon: 'success',
                    customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                }).then(() => { window.location.href='students.php'; });
            </script>";
        } else {
            $error = "SYSTEM ERROR: Failed to commit talent data to the database cluster.";
        }
    }
}
?>

<div class="container-fluid pf-4 px-lg-5">
    <!-- Sophisticated Header -->
    <div class="row align-items-center mb-5">
        <div class="col-md-7">
            <h1 class="fw-extrabold text-white mb-1" style="font-size: 2.8rem; letter-spacing: -2px;">Talent <span
                    class="text-primary-gradient">Enrollment</span></h1>
            <p class="text-white-50 fs-5 fw-light">Initiating new personnel record into the global registry</p>
        </div>
        <div class="col-md-5 text-md-end">
            <a href="students.php" class="btn btn-outline-white-10 py-2 px-4 rounded-pill">
                <i class="fas fa-arrow-left me-2"></i> Return to Registry
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="registration-console p-5 animate__animated animate__fadeInUp">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger bg-danger bg-opacity-10 border-danger text-danger mb-4 rounded-4 p-3">
                        <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="row g-4">
                        <div class="col-md-6 text-start">
                            <label class="form-label text-white-50 small fw-bold text-uppercase">First Name</label>
                            <input type="text" name="first_name" class="form-control premium-input" required
                                placeholder="Enter first name">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label text-white-50 small fw-bold text-uppercase">Last Name</label>
                            <input type="text" name="last_name" class="form-control premium-input" required
                                placeholder="Enter last name">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label text-white-50 small fw-bold text-uppercase">Email Identity</label>
                            <input type="email" name="email" class="form-control premium-input" required
                                placeholder="talent@example.com">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label text-white-50 small fw-bold text-uppercase">Mobile Terminal</label>
                            <input type="text" name="mobile" class="form-control premium-input" required
                                placeholder="+91 XXXX XXX XXX">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label text-white-50 small fw-bold text-uppercase">Access Key
                                (Password)</label>
                            <input type="password" name="password" class="form-control premium-input" required
                                placeholder="••••••••">
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label text-white-50 small fw-bold text-uppercase">Temporal Date
                                (Birth)</label>
                            <input type="date" name="dob" class="form-control premium-input" required>
                        </div>
                        <div class="col-12 text-start">
                            <label class="form-label text-white-50 small fw-bold text-uppercase">Expertise Tier</label>
                            <select name="inter_grade" class="form-control premium-input form-select" required>
                                <option value="fresher">Emerging Talent (Fresher)</option>
                                <option value="experience">Professional Expert (Experience)</option>
                            </select>
                        </div>

                        <div class="col-12 mt-5">
                            <button type="submit" name="submit"
                                class="btn btn-blur-indigo w-100 py-3 rounded-4 fw-bold fs-5">
                                <i class="fas fa-id-card me-2"></i> COMMIT ENROLLMENT
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --primary-indigo: #6366f1;
        --bg-midnight: #0b0f19;
        --glass-surface: rgba(255, 255, 255, 0.03);
        --glass-border: rgba(255, 255, 255, 0.08);
    }

    body {
        background-color: var(--bg-midnight);
        color: #94a3b8;
        font-family: 'Outfit', sans-serif;
    }

    .text-primary-gradient {
        background: linear-gradient(135deg, #818cf8, #6366f1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .text-white-50 {
        color: rgba(255, 255, 255, 0.5) !important;
    }

    .fw-extrabold {
        font-weight: 800;
    }

    .registration-console {
        background: #151e30;
        border: 1px solid var(--glass-border);
        border-radius: 32px;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
    }

    .premium-input {
        background: rgba(255, 255, 255, 0.02) !important;
        border: 1px solid var(--glass-border) !important;
        border-radius: 12px !important;
        color: white !important;
        padding: 12px 20px !important;
        transition: 0.3s;
    }

    .premium-input:focus {
        background: rgba(255, 255, 255, 0.05) !important;
        border-color: var(--primary-indigo) !important;
        box-shadow: 0 0 15px rgba(99, 102, 241, 0.2) !important;
    }

    .premium-input::placeholder {
        color: rgba(255, 255, 255, 0.2);
    }

    .btn-blur-indigo {
        background: rgba(99, 102, 241, 0.2);
        color: white;
        border: 1px solid rgba(99, 102, 241, 0.3);
        backdrop-filter: blur(8px);
        transition: 0.3s;
    }

    .btn-blur-indigo:hover {
        background: #6366f1;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.4);
        color: white;
    }

    .btn-outline-white-10 {
        border: 1px solid var(--glass-border);
        color: rgba(255, 255, 255, 0.5);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-outline-white-10:hover {
        background: var(--glass-surface);
        color: white;
    }

    .form-select {
        background-color: transparent !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='white' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 1rem center !important;
        background-size: 16px 12px !important;
        color: white !important;
    }

    .form-select option {
        background-color: #151e30 !important;
        color: white !important;
    }
</style>

</body>

</html>