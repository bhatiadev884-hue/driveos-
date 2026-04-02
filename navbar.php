
<div class="navbar-wrapper">
    <nav class="navbar navbar-expand-lg shadow-lg">
        <div class="container-fluid px-2">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>index.php">
                <i class="fas fa-car-side text-accent"></i>
                <span class="mini-glitch">DriveOS</span>
            </a>
            
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto align-items-center gap-1">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>index.php"><i class="fas fa-house me-1 small"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>public/available_cars.php"><i class="fas fa-magnifying-glass me-1 small"></i> Explore Fleet</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    <!-- Theme Toggle -->
                    <button id="theme-toggle" class="btn btn-link nav-link p-2 border-0 shadow-none" onclick="toggleTheme()" title="Toggle Appearance">
                        <i class="fas fa-moon fs-5" id="theme-icon"></i>
                    </button>

                    <?php if(isLoggedIn()): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-light rounded-pill px-4 dropdown-toggle border-0" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-circle-user me-2 text-accent"></i> <?= htmlspecialchars($_SESSION['name'] ?? '') ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-secondary mt-3 rounded-4 p-2 theme-dropdown">
                                <?php if($_SESSION['role'] == 'customer'): ?>
                                    <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>customer/dashboard.php"><i class="fas fa-gauge-high me-2"></i> Dashboard</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item rounded-3 py-2" href="<?= BASE_URL ?>agency/dashboard.php"><i class="fas fa-gauge-high me-2"></i> Dashboard</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider opacity-10"></li>
                                <li><a class="dropdown-item rounded-3 py-2 text-danger" href="<?= BASE_URL ?>auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>auth/login.php" class="nav-link"><i class="fas fa-lock me-1 small"></i> Client Login</a>
                        <a href="<?= BASE_URL ?>auth/register_customer.php" class="nav-link"><i class="fas fa-user-plus me-1 small"></i> Join as Guest</a>
                        <a href="<?= BASE_URL ?>auth/register_agency.php" class="btn btn-outline-warning rounded-pill border-0 px-4">Become a Host</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</div>

