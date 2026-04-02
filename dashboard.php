<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isCustomer()) {
    redirect('../auth/login.php');
}

$customer_id = $_SESSION['user_id'];

// Get total bookings and total spent
$stmt = $pdo->prepare("SELECT COUNT(*) as total_bookings, SUM(total_price) as total_spent FROM bookings WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$stats = $stmt->fetch();
$total_bookings = $stats['total_bookings'] ?: 0;
$total_spent = $stats['total_spent'] ?: 0;

// Fetch upcoming trips (start_date >= today)
$stmt = $pdo->prepare("
    SELECT b.*, c.company, c.car_name, c.model, c.vehicle_number, u.name as agency_name 
    FROM bookings b 
    JOIN cars c ON b.car_id = c.id 
    JOIN users u ON c.agency_id = u.id 
    WHERE b.customer_id = ? AND b.start_datetime >= CURRENT_TIMESTAMP 
    ORDER BY b.start_datetime ASC LIMIT 5
");
$stmt->execute([$customer_id]);
$upcoming_trips = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-5 content-area">
    <div class="row mb-5 align-items-center fade-in">
        <div class="col-md-8">
            <h2 class="fw-bold text-white glow-text mb-1">Welcome back, <?= htmlspecialchars($_SESSION['name']) ?>!</h2>
            <p class="text-muted mb-0">Your next adventure with DriveOS is just a few clicks away.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="<?= BASE_URL ?>public/available_cars.php" class="btn btn-accent shadow-sm rounded-pill px-5 py-3 fw-bold"><i class="fas fa-search me-2"></i>Find a Car</a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6 fade-in" style="animation-delay: 0.1s;">
            <div class="card glass-panel h-100 p-4 border-0 shadow-lg">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-2 text-white fw-bold opacity-75 small tracking-widest">Total Bookings</h6>
                        <h2 class="fw-900 mb-0 display-4 text-white"><?= $total_bookings ?></h2>
                    </div>
                    <div class="bg-accent bg-opacity-10 p-3 rounded-4 border border-accent border-opacity-25">
                        <i class="fas fa-calendar-check fa-2x text-accent"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 fade-in" style="animation-delay: 0.2s;">
            <div class="card glass-panel h-100 p-4 border-0 shadow-lg" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(18, 18, 18, 0.85) 100%) !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-2 text-white fw-bold opacity-75 small tracking-widest">Total Spent</h6>
                        <h2 class="fw-900 mb-0 display-4 text-white">₹<?= number_format($total_spent, 0) ?></h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-4 border border-success border-opacity-25">
                        <i class="fas fa-wallet fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden glass-panel fade-in" style="animation-delay: 0.3s;">
        <div class="card-header bg-transparent py-4 px-4 border-bottom border-secondary border-opacity-10">
            <h5 class="mb-0 fw-bold text-white"><i class="fas fa-route text-accent me-2"></i>Upcoming Trips</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-white">
                    <thead style="background: rgba(255, 255, 255, 0.03);">
                        <tr>
                            <th class="ps-4 py-4 text-white small text-uppercase fw-900" style="letter-spacing: 1px;">Trip Schedule</th>
                            <th class="py-4 text-white small text-uppercase fw-900" style="letter-spacing: 1px;">Vehicle Details</th>
                            <th class="py-4 text-white small text-uppercase fw-900" style="letter-spacing: 1px;">Agency</th>
                            <th class="py-4 text-white small text-uppercase fw-900" style="letter-spacing: 1px;">Duration</th>
                            <th class="text-end pe-4 py-4 text-white small text-uppercase fw-900" style="letter-spacing: 1px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($upcoming_trips) > 0): ?>
                            <?php foreach($upcoming_trips as $trip): ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                                    <td class="ps-4 py-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-dark bg-opacity-50 rounded-3 p-2 me-3 text-center border border-secondary border-opacity-25" style="width: 55px; height: 55px;">
                                                <span class="d-block small text-muted text-uppercase" style="font-size: 0.65rem;"><?= date('M', strtotime($trip['start_datetime'])) ?></span>
                                                <span class="d-block fs-5 fw-900 text-white"><?= date('d', strtotime($trip['start_datetime'])) ?></span>
                                            </div>
                                            <div>
                                                <div class="text-white fw-bold"><?= date('h:i A', strtotime($trip['start_datetime'])) ?></div>
                                                <div class="small text-muted"><?= date('D, Y', strtotime($trip['start_datetime'])) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-accent bg-opacity-10 rounded-3 p-2 me-3 text-accent text-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-car mt-1"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-white"><?= htmlspecialchars($trip['company'] . ' ' . $trip['car_name']) ?></div>
                                                <div class="text-muted small"><?= htmlspecialchars($trip['model']) ?> (<?= htmlspecialchars($trip['vehicle_number']) ?>)</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-dark bg-opacity-50 text-muted border border-secondary border-opacity-25 px-2 py-1"><i class="fas fa-building me-1"></i><?= htmlspecialchars($trip['agency_name']) ?></span></td>
                                    <td><span class="badge bg-accent bg-opacity-10 text-accent px-3 py-2 rounded-pill"><?= htmlspecialchars($trip['hours']) ?> Hours</span></td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex flex-column align-items-end">
                                            <div class="text-white fw-900 fs-5 mb-1">₹<?= number_format($trip['total_price'], 0) ?></div>
                                            <a href="cancel_booking.php?id=<?= $trip['id'] ?>" 
                                               class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold mt-1" 
                                               style="font-size: 0.65rem;"
                                               onclick="return confirm('Are you sure you want to cancel this booking? This action cannot be undone.');">
                                                Cancel Trip
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="bg-dark bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center p-4 mb-3 border border-secondary border-opacity-25" style="width: 100px; height: 100px;">
                                        <i class="fas fa-map-marked-alt fa-3x text-muted opacity-25"></i>
                                    </div>
                                    <h4 class="text-white">No active journeys.</h4>
                                    <p class="text-muted mb-4">Start exploring our premium fleet today!</p>
                                    <a href="<?= BASE_URL ?>public/available_cars.php" class="btn btn-accent rounded-pill px-5">Browse Fleet</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
