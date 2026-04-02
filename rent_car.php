<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$car_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT c.*, u.name as agency_name FROM cars c JOIN users u ON c.agency_id = u.id WHERE c.id = ?");
$stmt->execute([$car_id]);
$car = $stmt->fetch();

$stmt_photos = $pdo->prepare("SELECT * FROM car_photos WHERE car_id = ? ORDER BY is_primary DESC, id ASC");
$stmt_photos->execute([$car_id]);
$car_photos = $stmt_photos->fetchAll();

if (!$car) {
    setFlashMessage('danger', 'Car not found.');
    redirect('../public/available_cars.php');
}

// Redirect logic
if (!isLoggedIn()) {
    setFlashMessage('warning', 'Please login to rent a vehicle.');
    redirect('../auth/login.php');
}

if (isAgency()) {
    setFlashMessage('warning', 'Agencies cannot rent cars. Please register as a customer to proceed.');
    redirect('../agency/dashboard.php');
}

$customer_id = $_SESSION['user_id'];
$error = '';

$time_options = [];
for ($h = 0; $h < 24; $h++) {
    for ($m = 0; $m < 60; $m += 30) {
        $time = mktime($h, $m);
        $time_options[date('H:i', $time)] = date('h:i A', $time);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start_date = $_POST['start_date'];
    $start_time = $_POST['start_time'];
    $end_date = $_POST['end_date'];
    $end_time = $_POST['end_time'];

    $start_datetime = $start_date . ' ' . $start_time;
    $end_datetime = $end_date . ' ' . $end_time;

    $now = new DateTime();
    $start = new DateTime($start_datetime);
    $end = new DateTime($end_datetime);

    // Calculate difference in hours
    $interval = $start->diff($end);
    $hours = ($interval->days * 24) + $interval->h + ($interval->i > 0 ? 1 : 0); // Round up partial hours

    if (empty($start_date) || empty($start_time) || empty($end_date) || empty($end_time)) {
        $error = "Please specify both pickup and drop-off times completely.";
    } elseif ($start < $now) {
        $error = "Pickup time must be in the future.";
    } elseif ($end <= $start) {
        $error = "Drop-off time must be after the pickup time.";
    } else {
        $total_price = $hours * $car['rent_per_hour'];
        $stmt = $pdo->prepare("INSERT INTO bookings (car_id, customer_id, start_datetime, end_datetime, hours, total_price) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$car_id, $customer_id, $start_datetime, $end_datetime, $hours, $total_price])) {
            setFlashMessage('success', 'Car successfully booked! Have a safe trip.');
            redirect('my_bookings.php');
        } else {
            $error = "Booking failed. Please try again.";
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="row g-4">
    <div class="col-lg-7 fade-in">
        <!-- Image Carousel -->
        <div id="carCarousel" class="carousel slide shadow-lg rounded-4 overflow-hidden mb-4" data-bs-ride="carousel">
            <div class="carousel-inner" style="height: 450px;">
                <?php if (count($car_photos) > 0): ?>
                    <?php foreach ($car_photos as $index => $photo): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?> h-100">
                                <img src="<?= BASE_URL ?>uploads/cars/<?= htmlspecialchars($photo['photo_path']) ?>" class="d-block w-100 h-100" style="object-fit: cover;" alt="Car Photo">
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="carousel-item active h-100 bg-light d-flex align-items-center justify-content-center">
                            <i class="fas fa-car fa-5x text-muted opacity-25"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon p-3 bg-dark bg-opacity-50 rounded-circle" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon p-3 bg-dark bg-opacity-50 rounded-circle" aria-hidden="true"></span>
                </button>
            </div>

            <!-- Car Highlights -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 glass-panel">
                <h4 class="fw-bold mb-4 text-white">Vehicle Highlights</h4>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="highlight-box">
                            <i class="fas fa-gas-pump text-accent fs-4 mb-2"></i>
                            <div class="stat-label">Fuel Type</div>
                            <div class="stat-value"><?= htmlspecialchars($car['fuel_type']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="highlight-box">
                            <i class="fas fa-cogs text-secondary fs-4 mb-2"></i>
                            <div class="stat-label">Transmission</div>
                            <div class="stat-value"><?= htmlspecialchars($car['transmission']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="highlight-box">
                            <i class="fas fa-users text-info fs-4 mb-2"></i>
                            <div class="stat-label">Seats</div>
                            <div class="stat-value"><?= $car['seating_capacity'] ?> Passengers</div>
                        </div>
                    </div>
                </div>
                <hr class="my-4 opacity-25" style="border-color: #ffffff;">
                <h5 class="fw-bold mb-3 text-white">Key Features</h5>
                <div class="d-flex flex-wrap gap-2">
                    <?php 
                    $features_list = explode(',', $car['features']);
                    foreach($features_list as $f): if(trim($f)): ?>
                        <span class="badge bg-dark bg-opacity-50 text-white border border-secondary border-opacity-50 px-3 py-2 fw-bold" style="letter-spacing: 0.5px;"><i class="fas fa-check text-success me-2"></i><?= htmlspecialchars(trim($f)) ?></span>
                    <?php endif; endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5 col-xl-4 ms-auto fade-in" style="animation-delay: 0.2s;">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden sticky-top glass-panel" style="top: 100px;">
                <div class="card-body p-4 p-xl-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-800 mb-0 text-main">Book Now</h4>
                        <div class="bg-accent bg-opacity-10 text-accent px-3 py-1 rounded-pill fw-bold">₹<?= number_format($car['rent_per_hour'], 0) ?>/hr</div>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger px-3 py-2 small mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form action="" method="POST" id="bookingForm">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase">Pickup Schedule</label>
                            <div class="row g-2">
                                <div class="col-7">
                                    <input type="date" name="start_date" id="start_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-5">
                                    <select name="start_time" id="start_time" class="form-select" required>
                                        <?php for($i=0; $i<24; $i++): 
                                            $hour = $i % 12 ?: 12;
                                            $am_pm = $i < 12 ? 'AM' : 'PM';
                                            $val = sprintf('%02d:00', $i);
                                            echo "<option value='$val'>$hour:00 $am_pm</option>";
                                        endfor; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase">Drop-off Schedule</label>
                            <div class="row g-2">
                                <div class="col-7">
                                    <input type="date" name="end_date" id="end_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-5">
                                    <select name="end_time" id="end_time" class="form-select" required>
                                        <?php for($i=0; $i<24; $i++): 
                                            $hour = $i % 12 ?: 12;
                                            $am_pm = $i < 12 ? 'AM' : 'PM';
                                            $val = sprintf('%02d:00', $i);
                                            echo "<option value='$val'>$hour:00 $am_pm</option>";
                                        endfor; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div id="priceBreakdown" class="p-3 bg-dark bg-opacity-50 rounded-4 mb-4 border border-secondary border-opacity-25" style="display:none;">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Duration</span>
                                <span class="fw-bold" id="totalHours">0 Hours</span>
                            </div>
                            <div class="d-flex justify-content-between pt-2 border-top">
                                <span class="fw-bold">Estimated Total</span>
                                <span class="fw-800 text-accent fs-4" id="totalPrice">₹0.00</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-accent btn-lg w-100 py-3 shadow-sm mt-2"><i class="fas fa-key me-2"></i>Confirm Booking</button>
                    </form>
                    
                    <div class="mt-4 text-center">
                        <small class="text-muted"><i class="fas fa-shield-halved me-1"></i> Secure Booking & Instant Confirmation</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
const start_date = document.getElementById('start_date');
const end_date = document.getElementById('end_date');
const start_time = document.getElementById('start_time');
const end_time = document.getElementById('end_time');
const priceBreakdown = document.getElementById('priceBreakdown');
const totalHoursSpan = document.getElementById('totalHours');
const totalPriceSpan = document.getElementById('totalPrice');
const rentPerHour = <?= $car['rent_per_hour'] ?>;

function calculatePrice() {
    if (start_date.value && end_date.value && start_time.value && end_time.value) {
        const start = new Date(start_date.value + 'T' + start_time.value);
        const end = new Date(end_date.value + 'T' + end_time.value);
        
        const diffMs = end - start;
        if (diffMs > 0) {
            const diffHrs = Math.ceil(diffMs / (1000 * 60 * 60));
            const total = diffHrs * rentPerHour;
            
            totalHoursSpan.innerText = diffHrs + (diffHrs === 1 ? ' Hour' : ' Hours');
            totalPriceSpan.innerText = '₹' + total.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            priceBreakdown.style.display = 'block';
        } else {
            priceBreakdown.style.display = 'none';
        }
    }
}

[start_date, end_date, start_time, end_time].forEach(el => {
    el.addEventListener('change', calculatePrice);
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
