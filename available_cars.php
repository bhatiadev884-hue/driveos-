<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Pagination
$per_page = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $per_page;

// Handling Search & Filters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$capacity = isset($_GET['capacity']) ? (int)$_GET['capacity'] : 0;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 0;
$car_type = isset($_GET['car_type']) ? sanitize($_GET['car_type']) : '';
$fuel_type = isset($_GET['fuel_type']) ? sanitize($_GET['fuel_type']) : '';
$transmission = isset($_GET['transmission']) ? sanitize($_GET['transmission']) : '';

$where_clauses = ["1=1"];
$params = [];

if ($search !== '') {
    $where_clauses[] = "(c.company LIKE ? OR c.car_name LIKE ? OR c.model LIKE ?)";
    $params[] = "%$search%";
}
if ($capacity > 0) {
    $where_clauses[] = "c.seating_capacity >= ?";
    $params[] = $capacity;
}
if ($max_price > 0) {
    $where_clauses[] = "c.rent_per_hour <= ?";
    $params[] = $max_price;
}
if ($car_type !== '') {
    $where_clauses[] = "c.car_type = ?";
    $params[] = $car_type;
}
if ($fuel_type !== '') {
    $where_clauses[] = "c.fuel_type = ?";
    $params[] = $fuel_type;
}
if ($transmission !== '') {
    $where_clauses[] = "c.transmission = ?";
    $params[] = $transmission;
}

$where_sql = implode(' AND ', $where_clauses);

// Count matching records
$count_sql = "SELECT COUNT(*) FROM cars c WHERE $where_sql";
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_cars = $count_stmt->fetchColumn();
$total_pages = ceil($total_cars / $per_page);

// Fetch matching records with agency name
$sql = "SELECT c.*, u.name as agency_name, 
        (SELECT photo_path FROM car_photos cp WHERE cp.car_id = c.id ORDER BY cp.is_primary DESC, cp.id ASC LIMIT 1) as main_photo 
        FROM cars c JOIN users u ON c.agency_id = u.id WHERE $where_sql ORDER BY c.created_at DESC LIMIT $per_page OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="row mb-5 align-items-center fade-in">
    <div class="col-md-8">
        <h1 class="fw-800 mb-1">Discover Your Perfect Ride</h1>
        <p class="text-muted mb-0">Premium vehicles for every occasion, starting from ₹150/hr.</p>
    </div>
</div>

<div class="row g-4">
        <!-- Filters Sidebar -->
        <div class="col-lg-3">
            <div class="card shadow-sm border-0 rounded-4 sticky-top fade-in glass-panel">
                <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold mb-0 text-main font-premium"><i class="fas fa-sliders text-accent me-2"></i>Filters</h5>
                </div>
                <div class="card-body p-4">
                    <form method="GET" action="">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Search Model</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control bg-light border-0 ps-0" placeholder="e.g. Honda" value="<?= htmlspecialchars($search) ?>">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Seating</label>
                            <select name="capacity" class="form-select bg-light border-0 py-2">
                                <option value="">Any</option>
                                <option value="2" <?= $capacity == 2 ? 'selected' : '' ?>>2+ Seats</option>
                                <option value="4" <?= $capacity == 4 ? 'selected' : '' ?>>4+ Seats</option>
                                <option value="5" <?= $capacity == 5 ? 'selected' : '' ?>>5+ Seats</option>
                                <option value="7" <?= $capacity == 7 ? 'selected' : '' ?>>7+ Seats</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Category</label>
                            <select name="car_type" class="form-select bg-light border-0 py-2">
                                <option value="">Any</option>
                                <option value="Hatchback" <?= $car_type == 'Hatchback' ? 'selected' : '' ?>>Hatchback</option>
                                <option value="Sedan" <?= $car_type == 'Sedan' ? 'selected' : '' ?>>Sedan</option>
                                <option value="SUV" <?= $car_type == 'SUV' ? 'selected' : '' ?>>SUV</option>
                                <option value="MUV" <?= $car_type == 'MUV' ? 'selected' : '' ?>>MUV</option>
                                <option value="Luxury" <?= $car_type == 'Luxury' ? 'selected' : '' ?>>Luxury</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Fuel</label>
                            <select name="fuel_type" class="form-select bg-light border-0 py-2">
                                <option value="">Any</option>
                                <option value="Petrol" <?= $fuel_type == 'Petrol' ? 'selected' : '' ?>>Petrol</option>
                                <option value="Diesel" <?= $fuel_type == 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                                <option value="CNG" <?= $fuel_type == 'CNG' ? 'selected' : '' ?>>CNG</option>
                                <option value="Electric" <?= $fuel_type == 'Electric' ? 'selected' : '' ?>>Electric</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Transmission</label>
                            <select name="transmission" class="form-select bg-light border-0 py-2">
                                <option value="">Any</option>
                                <option value="Manual" <?= $transmission == 'Manual' ? 'selected' : '' ?>>Manual</option>
                                <option value="Automatic" <?= $transmission == 'Automatic' ? 'selected' : '' ?>>Automatic</option>
                            </select>
                        </div>
                        <div class="mb-5">
                            <label class="form-label fw-bold text-muted small text-uppercase">Max. Price / Hr</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">₹</span>
                                <input type="number" name="max_price" step="1" class="form-control bg-light border-0 ps-0 py-2" placeholder="e.g. 150" value="<?= $max_price > 0 ? htmlspecialchars($max_price) : '' ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill shadow-sm fw-bold mb-3">Apply Filters</button>
                        <a href="available_cars.php" class="btn btn-light w-100 rounded-pill text-secondary fw-semibold">Reset</a>
                    </form>
                </div>
            </div>
        </div>

        <!-- Car Listings -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4 glass-panel p-3 rounded-3 shadow-sm border-0">
                <h6 class="fw-bold text-muted mb-0">Showing <?= count($cars) ?> of <?= $total_cars ?> cars</h6>
            </div>
            
            <div class="row g-4">
                <?php if(count($cars) > 0): ?>
                    <?php foreach($cars as $index => $car): ?>
                        <div class="col-md-6 col-xl-4 fade-in" style="animation-delay: <?= 0.05 * ($index + 1) ?>s;">
                            <div class="card h-100 overflow-hidden glass-panel border-0">
                                <?php if (!empty($car['main_photo'])): ?>
                                    <div class="position-relative overflow-hidden" style="height: 200px;">
                                        <img src="<?= BASE_URL ?>uploads/cars/<?= htmlspecialchars($car['main_photo']) ?>" class="card-img-top h-100 w-100" alt="<?= htmlspecialchars($car['company'] . ' ' . $car['car_name'] . ' ' . $car['model']) ?>" style="object-fit: cover;">
                                        <div class="position-absolute bottom-0 start-0 m-3">
                                            <span class="badge bg-dark bg-opacity-75 backdrop-blur shadow-sm"><i class="fas fa-location-dot text-danger me-1"></i> <?= htmlspecialchars($car['location']) ?></span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="bg-light d-flex justify-content-center align-items-center" style="height: 200px;">
                                        <i class="fas fa-car-side fa-4x text-primary opacity-50"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body p-3">
                                    <h5 class="fw-800 mb-1 glow-text-subtle"><?= htmlspecialchars($car['company'] . ' ' . $car['car_name']) ?></h5>
                                    <p class="text-muted small mb-3"><?= htmlspecialchars($car['model']) ?></p>
                                    
                                    <div class="row g-2 text-center mb-4">
                                        <div class="col-4">
                                            <div class="car-stat-box" style="padding: 8px 4px;">
                                                <i class="fas fa-gas-pump text-accent" style="font-size: 0.9rem;"></i>
                                                <span style="font-size: 0.65rem;"><?= htmlspecialchars($car['fuel_type']) ?></span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="car-stat-box" style="padding: 8px 4px;">
                                                <i class="fas fa-cogs text-secondary" style="font-size: 0.9rem;"></i>
                                                <span style="font-size: 0.65rem;"><?= htmlspecialchars($car['transmission']) ?></span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="car-stat-box" style="padding: 8px 4px;">
                                                <i class="fas fa-users text-info" style="font-size: 0.9rem;"></i>
                                                <span style="font-size: 0.65rem;"><?= $car['seating_capacity'] ?>s</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top border-secondary border-opacity-25">
                                        <div class="pricing-badge">
                                            <span class="glow-text fs-4">₹<?= number_format($car['rent_per_hour'], 0) ?></span>
                                            <span class="price-hr">/hr</span>
                                        </div>
                                        <a href="<?= BASE_URL ?>customer/rent_car.php?id=<?= $car['id'] ?>" class="btn btn-accent btn-sm rounded-pill px-4 shadow-sm">View</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 300px;">
                        <i class="fas fa-car-crash fa-4x text-muted opacity-50 mb-3"></i>
                        <h4>No cars matched your criteria.</h4>
                        <p class="text-muted">Try adjusting your filters or search terms.</p>
                        <a href="available_cars.php" class="btn btn-outline-primary rounded-pill mt-3 px-4">Clear all filters</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Pagination -->
            <?php if($total_pages > 1): ?>
                <nav class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link shadow-sm border-0 rounded-start-pill px-3" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&capacity=<?= $capacity ?>&max_price=<?= $max_price ?>&car_type=<?= urlencode($car_type) ?>&fuel_type=<?= urlencode($fuel_type) ?>&transmission=<?= urlencode($transmission) ?>"><i class="fas fa-chevron-left me-1"></i> Prev</a>
                        </li>
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                                <a class="page-link shadow-sm border-0 <?= $page == $i ? 'bg-primary text-white rounded' : 'text-primary' ?> mx-1" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&capacity=<?= $capacity ?>&max_price=<?= $max_price ?>&car_type=<?= urlencode($car_type) ?>&fuel_type=<?= urlencode($fuel_type) ?>&transmission=<?= urlencode($transmission) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                            <a class="page-link shadow-sm border-0 rounded-end-pill px-3" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&capacity=<?= $capacity ?>&max_price=<?= $max_price ?>&car_type=<?= urlencode($car_type) ?>&fuel_type=<?= urlencode($fuel_type) ?>&transmission=<?= urlencode($transmission) ?>">Next <i class="fas fa-chevron-right ms-1"></i></a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
