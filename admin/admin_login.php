<?php
session_start();
include('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');
    $response = [];

    if (isset($_POST['email']) && isset($_POST['pass'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $pass = mysqli_real_escape_string($conn, $_POST['pass']);

        $query = mysqli_query($conn, "SELECT * FROM admin_login WHERE admin_email='$email' AND admin_pass='$pass'");

        if ($query && mysqli_num_rows($query) > 0) {
            $user_data = mysqli_fetch_assoc($query);
            $_SESSION['admin_email'] = $email;
            $_SESSION['admin_username'] = $user_data['admin_username'];
            $_SESSION['admin_type'] = $user_data['admin_type'];
            $_SESSION['admin_loggedin'] = true;

            $response['status'] = 'success';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Invalid administrative credentials';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Required fields missing';
    }

    echo json_encode($response);
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Periziahub | Secure Gateway</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --admin-primary: #818cf8;
            --admin-secondary: #6366f1;
            --admin-dark: #0f172a;
            --admin-darker: #020617;
            --glass: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.08);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--admin-darker);
            min-height: 100vh;
            display: flex;
            margin: 0;
            overflow: hidden;
            color: #f8fafc;
        }

        /* Split Screen Layout */
        .login-wrapper {
            display: flex;
            width: 100%;
            height: 100vh;
        }

        /* Left Side: Animated Guardian Visuals */
        .login-visual {
            flex: 1.2;
            background: linear-gradient(135deg, #020617 0%, #0f172a 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .visual-mesh {
            position: absolute;
            width: 150%;
            height: 150%;
            background:
                radial-gradient(circle at 20% 30%, rgba(99, 102, 241, 0.1), transparent),
                radial-gradient(circle at 80% 70%, rgba(129, 140, 248, 0.1), transparent);
            filter: blur(80px);
            animation: meshMove 20s infinite alternate linear;
        }

        @keyframes meshMove {
            from {
                transform: translate(-10%, -10%);
            }

            to {
                transform: translate(10%, 10%);
            }
        }

        .guardian-portrait {
            position: relative;
            z-index: 2;
            text-align: center;
            animation: floating 6s ease-in-out infinite;
        }

        .guardian-icon {
            font-size: 150px;
            background: linear-gradient(135deg, #818cf8, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 30px rgba(99, 102, 241, 0.4));
            margin-bottom: 2rem;
        }

        .visual-overlay-text {
            z-index: 2;
            max-width: 400px;
        }

        @keyframes floating {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* Right Side: Login Terminal */
        .login-terminal {
            flex: 0.8;
            background: #0b0f19;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 4rem 2rem;
            position: relative;
            border-left: 1px solid var(--glass-border);
        }

        .admin-login-card {
            width: 100%;
            max-width: 400px;
        }

        .logo-box img {
            max-width: 180px;
            margin-bottom: 2rem;
            filter: drop-shadow(0 0 10px rgba(99, 102, 241, 0.2));
        }

        .badge-admin {
            background: rgba(99, 102, 241, 0.1);
            color: var(--admin-primary);
            font-size: 0.7rem;
            padding: 0.4rem 1.2rem;
            border-radius: 100px;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 1.5rem;
            letter-spacing: 2px;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .form-label {
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 0.8rem;
            display: block;
        }

        .input-group-premium {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            display: flex;
            align-items: center;
            padding: 0.8rem 1.2rem;
            margin-bottom: 1.8rem;
            transition: all 0.3s ease;
        }

        .input-group-premium:focus-within {
            border-color: var(--admin-primary);
            background: rgba(129, 140, 248, 0.05);
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.1);
        }

        .input-group-premium i {
            color: #475569;
            margin-right: 15px;
            font-size: 1rem;
            transition: 0.3s;
        }

        .input-group-premium:focus-within i {
            color: var(--admin-primary);
        }

        .input-group-premium input {
            background: transparent !important;
            border: none;
            outline: none;
            color: white !important;
            width: 100%;
            font-size: 0.95rem;
        }

        /* Fix Autofill White Background */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #0b0f19 inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        .text-primary-soft {
            color: #818cf8;
            transition: 0.3s;
        }

        .text-primary-soft:hover {
            color: #6366f1;
            opacity: 1 !important;
        }

        .btn-admin {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            border: none;
            border-radius: 12px;
            padding: 1rem;
            color: white;
            font-weight: 700;
            width: 100%;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 1rem;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-admin:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 30px rgba(99, 102, 241, 0.4);
            filter: brightness(1.1);
        }

        .footer-text {
            color: #334155;
            font-size: 0.8rem;
            margin-top: 3rem;
            text-align: center;
            width: 100%;
        }

        .footer-text a {
            color: #475569;
            text-decoration: none;
            margin: 0 10px;
            transition: 0.3s;
        }

        .footer-text a:hover {
            color: var(--admin-primary);
        }

        /* Premium SweetAlert integration */
        .swal2-popup.premium-swal {
            background: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(12px) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 16px !important;
        }

        .swal2-title {
            color: #fff !important;
        }

        .swal2-html-container {
            color: rgba(255, 255, 255, 0.7) !important;
        }

        @media (max-width: 992px) {
            .login-visual {
                display: none;
            }

            .login-terminal {
                flex: 1;
                padding: 2rem;
            }
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <!-- Left Side -->
        <div class="login-visual">
            <div class="visual-mesh"></div>
            <div class="guardian-portrait">
                <div class="guardian-icon animate__animated animate__fadeIn">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <div class="visual-overlay-text">
                    <h1 class="fw-extrabold text-white mb-3 h2" style="letter-spacing: -1px;">Guardian Protocol</h1>
                    <p class="text-white-50 small fw-light">Advanced administrative oversight and ecosystem
                        synchronization terminal.</p>
                </div>
            </div>

            <!-- Animated Particles -->
            <div style="position: absolute; bottom: 0; right: 0; padding: 20px;" class="opacity-25">
                <i class="fas fa-fingerprint fa-4x text-primary animate__animated animate__pulse animate__infinite"></i>
            </div>
        </div>

        <!-- Right Side -->
        <div class="login-terminal">
            <div class="admin-login-card text-center animate__animated animate__fadeInRight">
                <div class="badge-admin">VERIFICATION REQUIRED</div>

                <div class="logo-box">
                    <img src="../assets/images/logo-premium.png" alt="Periziahub">
                </div>

                <h3 class="fw-bold mb-1 text-white">System Access</h3>
                <p class="text-secondary small mb-5">Identify yourself to access the console</p>

                <form id="adminLoginForm">
                    <div class="text-start">
                        <label class="form-label">Access Node (Email)</label>
                        <div class="input-group-premium">
                            <i class="fas fa-at"></i>
                            <input type="email" name="email" placeholder="operator@periziahub.com" required>
                        </div>

                        <label class="form-label">Security Key</label>
                        <div class="input-group-premium mb-2 position-relative">
                            <i class="fas fa-key"></i>
                            <input type="password" name="pass" id="passwordField" placeholder="••••••••" required>
                            <i class="fas fa-eye position-absolute" id="togglePassword"
                                style="right: 1.5rem; cursor: pointer; color: #475569; font-size: 0.9rem;"></i>
                        </div>
                        <div class="text-end mb-4">
                            <a href="#" class="text-primary-soft extra-small text-decoration-none"
                                style="font-size: 10px; opacity: 0.6;">Forgot Access Code?</a>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-admin">
                        Establish Connection <i class="fas fa-wifi"></i>
                    </button>
                </form>

                <div class="footer-text">
                    <span class="text-secondary">&copy; 2025 Periziahub</span>
                    <a href="../index.php">Abort & Exit</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            // Password Visibility Toggle
            $('#togglePassword').on('click', function () {
                const passwordField = $('#passwordField');
                const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
                passwordField.attr('type', type);
                $(this).toggleClass('fa-eye fa-eye-slash');
            });

            $('#adminLoginForm').on('submit', function (e) {
                e.preventDefault();
                const btn = $(this).find('button');
                const originalHtml = btn.html();

                btn.prop('disabled', true).html('<i class="fas fa-circle-notch fa-spin me-2"></i> Syncing...');

                $.ajax({
                    url: 'admin_login.php',
                    method: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function (response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'ACCESS GRANTED',
                                text: 'Identity verified. Redirecting to Command Center...',
                                icon: 'success',
                                showConfirmButton: false,
                                timer: 2000,
                                customClass: { popup: 'premium-swal' }
                            }).then(() => {
                                window.location.href = 'admin_dashboard.php';
                            });
                        } else {
                            Swal.fire({
                                title: 'ACCESS DENIED',
                                text: response.message,
                                icon: 'error',
                                customClass: { popup: 'premium-swal' }
                            });
                            btn.prop('disabled', false).html(originalHtml);
                        }
                    },
                    error: function () {
                        Swal.fire({
                            title: 'PROTOCOL ERROR',
                            text: 'Connection failed. System oversight offline.',
                            icon: 'error',
                            customClass: { popup: 'premium-swal' }
                        });
                        btn.prop('disabled', false).html(originalHtml);
                    }
                });
            });
        });
    </script>
</body>

</html>