<nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-premium">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="assets/images/logo-premium.png" alt="Periziahub Logo" style="height: 40px; width: auto;"
                class="me-2">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="fa fa-bars"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <div class="ms-auto d-flex align-items-center">
                <div class="search-box d-none d-md-flex me-4">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search opportunities...">
                </div>

                <div class="dropdown">
                    <a href="#"
                        class="d-flex align-items-center text-decoration-none dropdown-toggle px-3 py-1 bg-glass-1 rounded-pill border border-white-5"
                        id="profileDropdown" data-bs-toggle="dropdown">
                        <div class="avatar me-2"
                            style="width: 28px; height: 28px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                            <?php if (!empty($user['img'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($user['img']); ?>"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <span
                                    style="font-size: 10px;"><?php echo strtoupper(substr($user['first_name'] ?? 'S', 0, 1)); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="d-none d-lg-block text-start me-1">
                            <div class="text-white fw-bold mb-0" style="font-size: 11px; line-height: 1;">
                                <?php echo htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')); ?>
                            </div>
                            <div class="text-white-50 extra-small" style="font-size: 8px; line-height: 1;">
                                STUDENT
                            </div>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary mt-2 shadow"
                        aria-labelledby="profileDropdown">
                        <li><a class="dropdown-item text-white" href="student_dashboard.php?view=profile"><i
                                    class="fas fa-user-gear me-2"></i> My Profile</a></li>
                        <li>
                            <hr class="dropdown-divider bg-secondary">
                        </li>
                        <li><a class="dropdown-item text-danger fw-bold" href="logout.php"><i
                                    class="fas fa-power-off me-2"></i> Sign Out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>