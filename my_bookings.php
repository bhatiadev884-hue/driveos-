<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isCustomer()) {
    redirect('../auth/login.php');
}

$customer_id = $_SESSION['user_id'];

// Pagination
$per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $per_page;

$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$total_bookings = $stmt->fetchColumn();
$total_pages = ceil($total_bookings / $per_page);

// Fetch Bookings
$stmt = $pdo->prepare("
    SELECT b.*, c.company, c.car_name, c.model, c.vehicle_number, u.name as agency_name 
    FROM bookings b 
    JOIN cars c ON b.car_id = c.id 
    JOIN users u ON c.agency_id = u.id 
    WHERE b.customer_id = ? 
    ORDER BY b.created_at DESC 
    LIMIT $per_page OFFSET $offset
");
$stmt->execute([$customer_id]);
$bookings = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-5 content-area">
    <div class="d-flex justify-content-between align-items-center mb-5 fade-in">
        <div>
            <h2 class="fw-bold text-white glow-text mb-1">Trip History</h2>
            <p class="text-muted mb-0">Record of all your premium journeys on DriveOS.</p>
        </div>
        <a href="<?= BASE_URL ?>public/available_cars.php" class="btn btn-accent shadow-sm rounded-pill px-4 py-2 fw-bold"><i class="fas fa-car me-2"></i>Rent Another Car</a>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden glass-panel">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-white">
                    <thead style="background: rgba(255, 255, 255, 0.03);">
                        <tr>
                            <th class="ps-4 py-4 text-white small text-uppercase fw-900" style="letter-spacing: 1px;">Booking ID</th>
                            <th class="py-4 text-muted small text-uppercase fw-800">Vehicle</th>
                            <th class="py-4 text-muted small text-uppercase fw-800">Agency</th>
                            <th class="py-4 text-muted small text-uppercase fw-800">Schedule</th>
                            <th class="py-4 text-muted small text-uppercase fw-800">Status</th>
                            <th class="text-end pe-4 py-4 text-muted small text-uppercase fw-800">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($bookings) > 0): ?>
                            <?php foreach($bookings as $b): 
                                $start_time = strtotime($b['start_datetime']);
                                $end_time = strtotime($b['end_datetime']);
                                $now = time();
                                $is_future = $start_time > $now;
                                $is_active = $start_time <= $now && $end_time > $now;
                                $can_cancel = $end_time > $now;
                            ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                                    <td class="ps-4">
                                        <span class="fw-bold text-white fs-6" style="opacity: 0.9;">#<?= str_pad($b['id'], 5, '0', STR_PAD_LEFT) ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-accent bg-opacity-10 rounded-3 p-2 me-3 text-accent text-center border border-accent border-opacity-25" style="width: 40px; height: 40px;">
                                                <i class="fas fa-car mt-1"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-white"><?= htmlspecialchars($b['company'] . ' ' . $b['car_name']) ?></div>
                                                <div class="text-muted small"><?= htmlspecialchars($b['model']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-dark bg-opacity-50 text-muted border border-secondary border-opacity-25 px-2 py-1"><i class="fas fa-building me-1"></i><?= htmlspecialchars($b['agency_name']) ?></span></td>
                                    <td>
                                        <div class="small fw-bold text-white"><?= date('D, M d', strtotime($b['start_datetime'])) ?></div>
                                        <div class="small text-muted"><?= date('h:i A', strtotime($b['start_datetime'])) ?></div>
                                    </td>
                                    <td>
                                        <?php if($is_future): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill small">Confirmed</span>
                                        <?php elseif($is_active): ?>
                                            <span class="badge bg-accent bg-opacity-10 text-accent border border-accent border-opacity-25 px-3 py-2 rounded-pill small">In Progress</span>
                                        <?php else: ?>
                                            <span class="badge bg-dark bg-opacity-50 text-muted border border-secondary border-opacity-25 px-3 py-2 rounded-pill small uppercase">Completed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex flex-column align-items-end">
                                            <div class="text-white fw-900 fs-5 mb-1">₹<?= number_format($b['total_price'], 0) ?></div>
                                            <?php if($can_cancel): ?>
                                                <a href="cancel_booking.php?id=<?= $b['id'] ?>" 
                                                   class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold mt-1" 
                                                   style="font-size: 0.65rem;"
                                                   onclick="return confirm('<?= $is_active ? 'Ending this trip early?' : 'Are you sure you want to cancel this booking?' ?> This action cannot be undone.');">
                                                    Cancel Trip
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="bg-dark bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center p-4 mb-3 border border-secondary border-opacity-25" style="width: 100px; height: 100px;">
                                        <i class="fas fa-car-crash fa-3x text-muted opacity-25"></i>
                                    </div>
                                    <h4 class="text-white">No active journeys.</h4>
                                    <p class="text-muted mb-4">You haven't rented any machines yet.</p>
                                    <a href="<?= BASE_URL ?>public/available_cars.php" class="btn btn-accent rounded-pill px-5">Browse Fleet</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <?php if($total_pages > 1): ?>
        <div class="card-footer bg-transparent border-top border-secondary border-opacity-10 py-4">
            <ul class="pagination justify-content-center mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link glass-panel border-0 text-muted px-3" href="?page=<?= $page - 1 ?>"><i class="fas fa-chevron-left"></i></a>
                </li>
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                        <a class="page-link glass-panel border-0 mx-1 <?= $page == $i ? 'bg-accent text-white' : 'text-muted' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                    <a class="page-link glass-panel border-0 text-muted px-3" href="?page=<?= $page + 1 ?>"><i class="fas fa-chevron-right"></i></a>
                </li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
