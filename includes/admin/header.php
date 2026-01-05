<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header('Location: admin_login.php');
    exit();
}
include('../config/db.php');

// Fetch Current Admin Data for Header
$admin_email_header = $_SESSION['admin_email'];
$admin_query_header = mysqli_query($conn, "SELECT * FROM admin_login WHERE admin_email = '$admin_email_header'");
$admin_data_header = mysqli_fetch_assoc($admin_query_header);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Periziahub | Admin Command Center</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">

    <!-- Core Administrative Intelligence -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    <!-- Custom Premium Styles -->
    <link href="../assets/admin/css/admin_premium.css" rel="stylesheet">

    <!-- Sophisticated Notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .swal2-popup.premium-swal {
            background: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(12px) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 16px !important;
            font-family: 'Outfit', sans-serif !important;
        }

        .swal2-title {
            color: #fff !important;
            font-size: 1.2rem !important;
        }

        .swal2-html-container {
            color: rgba(255, 255, 255, 0.7) !important;
            font-size: 0.9rem !important;
        }

        .swal2-confirm.premium-confirm {
            background: linear-gradient(135deg, #818cf8, #6366f1) !important;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3) !important;
            border-radius: 8px !important;
            font-size: 0.85rem !important;
            padding: 8px 24px !important;
        }

        .swal2-icon.swal2-success {
            border-color: #34d399 !important;
            color: #34d399 !important;
        }

        .swal2-icon.swal2-success [class^=swal2-success-line] {
            background-color: #34d399 !important;
        }

        .swal2-icon.swal2-success .swal2-success-ring {
            border: .25em solid rgba(52, 211, 153, .2) !important;
        }
    </style>
    <script>
        function confirmRevocation(event, url, message = 'Are you sure you want to proceed with this destructive action?') {
            event.preventDefault();
            Swal.fire({
                title: 'SECURITY ALERT',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'AUTHORIZE',
                cancelButtonText: 'ABORT',
                customClass: {
                    popup: 'premium-swal',
                    confirmButton: 'premium-confirm btn-danger',
                    cancelButton: 'btn btn-outline-light extra-small ms-2'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
            return false;
        }
    </script>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-premium">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="admin_dashboard.php">
                <img src="../assets/images/logo-premium.png" alt="Periziahub Logo" style="height: 40px; width: auto;"
                    class="me-2">

            </a>

            <div class="ms-auto d-flex align-items-center">
                <div class="search-box d-none d-md-flex me-4">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search operations...">
                </div>

                <div class="dropdown">
                    <a href="#"
                        class="d-flex align-items-center text-decoration-none dropdown-toggle px-3 py-1 bg-glass-1 rounded-pill border border-white-5"
                        id="profileDropdown" data-bs-toggle="dropdown">
                        <div class="avatar me-2"
                            style="width: 28px; height: 28px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                            <?php if (!empty($admin_data_header['img'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($admin_data_header['img']); ?>"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <span
                                    style="font-size: 10px;"><?php echo strtoupper(substr($admin_data_header['first_name'] ?? 'A', 0, 1)); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="d-none d-lg-block text-start me-1">
                            <div class="text-white fw-bold mb-0" style="font-size: 11px; line-height: 1;">
                                <?php echo htmlspecialchars(($admin_data_header['first_name'] ?? '') . ' ' . ($admin_data_header['last_name'] ?? '')); ?>
                            </div>
                            <div class="text-white-50 extra-small" style="font-size: 8px; line-height: 1;">
                                <?php echo ($admin_data_header['admin_type'] == '1') ? 'ROOT OPERATOR' : 'ADMINISTRATOR'; ?>
                            </div>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary mt-2 shadow"
                        aria-labelledby="profileDropdown">
                        <li><a class="dropdown-item text-white" href="admin_profile.php"><i
                                    class="fas fa-user-gear me-2"></i> Profile
                                Settings</a></li>
                        <li><a class="dropdown-item text-white" href="admin_profile.php#security"><i
                                    class="fas fa-lock me-2"></i> Security</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider bg-secondary">
                        </li>
                        <li><a class="dropdown-item text-danger fw-bold" href="logout.php"><i
                                    class="fas fa-power-off me-2"></i> Sign Out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>