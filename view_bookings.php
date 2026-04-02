<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isAgency()) {
    redirect('../auth/login.php');
}

$agency_id = $_SESSION['user_id'];

// Pagination
$per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $per_page;

$stmt = $pdo->prepare("SELECT COUNT(b.id) FROM bookings b JOIN cars c ON b.car_id = c.id WHERE c.agency_id = ?");
$stmt->execute([$agency_id]);
$total_bookings = $stmt->fetchColumn();
$total_pages = ceil($total_bookings / $per_page);

// Fetch Bookings with Details
$stmt = $pdo->prepare("
    SELECT b.*, c.company, c.car_name, c.model, c.vehicle_number, u.name as customer_name, u.email as customer_email 
    FROM bookings b 
    JOIN cars c ON b.car_id = c.id 
    JOIN users u ON b.customer_id = u.id 
    WHERE c.agency_id = ? 
    ORDER BY b.created_at DESC 
    LIMIT $per_page OFFSET $offset
");
$stmt->execute([$agency_id]);
$bookings = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5 fade-in">
        <div>
            <h2 class="fw-800 text-white glow-text mb-1">Reservation Logs</h2>
            <p class="text-muted mb-0">Overview of all current and past bookings for your fleet.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-light rounded-pill px-4 fw-bold border-opacity-25">Back to Hub</a>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden glass-panel">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead style="background: rgba(255, 255, 255, 0.05);">
                        <tr>
                            <th class="ps-4">BOOKING ID</th>
                            <th class="">CUSTOMER</th>
                            <th class="">CAR INFO</th>
                            <th class="">START DATE</th>
                            <th class="">DURATION</th>
                            <th class="text-end pe-4">TOTAL AMOUNT</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($bookings) > 0): ?>
                            <?php foreach($bookings as $b): ?>
                                <tr>
                                    <td class="ps-4">
                                        <span class="fw-bold text-white fs-6" style="opacity: 0.9;">#<?= str_pad($b['id'], 5, '0', STR_PAD_LEFT) ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-800 text-white mb-1 fs-6"><?= htmlspecialchars($b['customer_name']) ?></span>
                                            <small class="text-muted" style="color: #CBD5E1 !important;"><i class="fas fa-envelope me-1"></i><?= htmlspecialchars($b['customer_email']) ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-800 text-accent mb-1 fs-6"><?= htmlspecialchars($b['company'] . ' ' . $b['car_name']) ?></span>
                                            <div><small class="badge bg-dark bg-opacity-75 text-white border border-secondary border-opacity-25 px-2 py-1" style="font-family: monospace; letter-spacing: 1px;"><?= htmlspecialchars($b['vehicle_number']) ?></small></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-bold text-white fs-6"><?= date('D, M d', strtotime($b['start_datetime'])) ?></div>
                                        <div class="small text-muted" style="color: #CBD5E1 !important;"><?= date('h:i A', strtotime($b['start_datetime'])) ?></div>
                                    </td>
                                    <td><span class="badge bg-accent bg-opacity-10 text-accent px-3 py-2 rounded-pill"><?= htmlspecialchars($b['hours']) ?> Hours</span></td>
                                    <td class="text-end pe-4 text-white fw-900 fs-5">₹<?= number_format($b['total_price'], 0) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center p-4 mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-clipboard-list fa-2x opacity-50"></i>
                                    </div>
                                    <h5 class="fw-bold">No bookings received yet.</h5>
                                    <p class="text-muted">When customers book your cars, they will appear here.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <?php if($total_pages > 1): ?>
        <div class="card-footer bg-white border-0 py-3">
            <ul class="pagination justify-content-center mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link shadow-sm border-0" href="?page=<?= $page - 1 ?>"><i class="fas fa-chevron-left"></i> Previous</a>
                </li>
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                        <a class="page-link shadow-sm border-0 <?= $page == $i ? 'bg-primary' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                    <a class="page-link shadow-sm border-0" href="?page=<?= $page + 1 ?>">Next <i class="fas fa-chevron-right"></i></a>
                </li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
