<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

// Fetch a few featured cars
$stmt = $pdo->query("SELECT c.*, 
    (SELECT photo_path FROM car_photos cp WHERE cp.car_id = c.id ORDER BY cp.is_primary DESC, cp.id ASC LIMIT 1) as main_photo 
    FROM cars c ORDER BY created_at DESC LIMIT 3");
$featured_cars = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="hero-section position-relative overflow-hidden mb-5">
    <div class="container hero-content text-center py-5">
        <h1 class="display-1 cyber-brand fade-in" data-text="DriveOS">DriveOS</h1>
        <p class="lead mb-5 opacity-75 fs-4 mx-auto" style="max-width: 850px; color: var(--text-main);">Architecting the future of mobility. Access our premium fleet with high-fidelity, on-demand logistics.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap hero-actions">
            <a href="<?= BASE_URL ?>public/available_cars.php" class="btn btn-accent btn-lg px-5 py-3"><i class="fas fa-bolt me-2"></i>Explore the Fleet</a>
            <?php if(!isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>auth/register_customer.php" class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill" style="border-width: 2px;">Secure Your Entry</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container py-5 my-3">
    <div class="text-center mb-5 fade-in">
        <h2 class="fw-bold glow-text">Featured Vehicles</h2>
        <p class="text-muted">High-performance machines, handpicked for the elite</p>
    </div>
    
    <div class="row g-4 justify-content-center">
        <?php if(count($featured_cars) > 0): ?>
            <?php foreach($featured_cars as $index => $car): ?>
                <div class="col-md-4 fade-in" style="animation-delay: <?= 0.1 * ($index + 1) ?>s;">
                    <div class="card h-100 glass-panel">
                        <?php if (!empty($car['main_photo'])): ?>
                            <div class="position-relative overflow-hidden" style="height: 240px;">
                                <img src="<?= BASE_URL ?>uploads/cars/<?= htmlspecialchars($car['main_photo']) ?>" class="card-img-top h-100 w-100" alt="<?= htmlspecialchars($car['company'] . ' ' . $car['car_name'] . ' ' . $car['model']) ?>" style="object-fit: cover;">
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge bg-accent bg-opacity-75 backdrop-blur px-3 py-2 border border-secondary shadow-sm text-white"><i class="fas fa-star me-1"></i> Featured</span>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="bg-secondary bg-opacity-10 d-flex justify-content-center align-items-center" style="height: 240px;">
                                <i class="fas fa-car-side fa-4x text-accent opacity-25"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <h4 class="card-title fw-800 mb-1 glow-text-subtle"><?= htmlspecialchars($car['company'] . ' ' . $car['car_name']) ?></h4>
                                    <p class="text-muted mb-0 small"><i class="fas fa-tag me-1"></i> <?= htmlspecialchars($car['model']) ?></p>
                                </div>
                                <div class="text-end">
                                    <div class="pricing-badge">
                                        <span class="glow-text fs-3">₹<?= number_format($car['rent_per_hour'], 0) ?></span>
                                        <span class="price-hr">/hr</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row g-2 text-center mb-4">
                                <div class="col-4">
                                    <div class="car-stat-box">
                                        <i class="fas fa-gas-pump text-accent"></i>
                                        <span><?= htmlspecialchars($car['fuel_type'] ?? 'Petrol') ?></span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="car-stat-box">
                                        <i class="fas fa-cogs text-secondary"></i>
                                        <span><?= htmlspecialchars($car['transmission'] ?? 'MT') ?></span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="car-stat-box">
                                        <i class="fas fa-users text-info"></i>
                                        <span><?= $car['seating_capacity'] ?> Seats</span>
                                    </div>
                                </div>
                            </div>
                            
                            <a href="<?= BASE_URL ?>customer/rent_car.php?id=<?= $car['id'] ?>" class="btn btn-accent w-100 rounded-pill fw-bold magnetic-btn">Secure the Keys</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="fas fa-car fa-4x mb-3 text-secondary opacity-25"></i>
                <h4 class="glow-text">The garage is empty.</h4>
                <p>Register as an agency to add your machine to the fleet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Features Section -->
<div class="py-5" style="background: linear-gradient(to bottom, #0F1115, #0a0c10);">
    <div class="container my-5">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 glass-panel h-100">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-block p-4 mb-3 border border-primary border-opacity-25">
                        <i class="fas fa-shield-alt fa-2x text-accent"></i>
                    </div>
                    <h5 class="fw-bold">Encrypted Ledger</h5>
                    <p class="text-muted small">Your data is secured at every node of the journey.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 glass-panel h-100">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-block p-4 mb-3 border border-warning border-opacity-25">
                        <i class="fas fa-tags fa-2x text-warning"></i>
                    </div>
                    <h5 class="fw-bold">Dynamic Pricing</h5>
                    <p class="text-muted small">Competitive rates from independent rental agencies.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 glass-panel h-100">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-block p-4 mb-3 border border-success border-opacity-25">
                        <i class="fas fa-clock fa-2x text-success"></i>
                    </div>
                    <h5 class="fw-bold">Instant Access</h5>
                    <p class="text-muted small">Real-time scheduling. No waiting. Just driving.</p>
                </div>
            </div>
        </div>
    </div>
</div>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
