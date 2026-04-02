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

$stmt = $pdo->prepare("SELECT COUNT(*) FROM cars WHERE agency_id = ?");
$stmt->execute([$agency_id]);
$total_cars = $stmt->fetchColumn();
$total_pages = ceil($total_cars / $per_page);

// Fetch cars
$stmt = $pdo->prepare("SELECT * FROM cars WHERE agency_id = ? ORDER BY created_at DESC LIMIT $per_page OFFSET $offset");
$stmt->execute([$agency_id]);
$cars = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-5 content-area">
    <div class="d-flex justify-content-between align-items-center mb-5 fade-in">
        <div>
            <h2 class="fw-bold text-white glow-text mb-1">My Fleet</h2>
            <p class="text-muted mb-0">Total vehicle inventory across all locations.</p>
        </div>
        <a href="add_car.php" class="btn btn-accent shadow-sm rounded-pill px-4 py-2 fw-bold"><i class="fas fa-plus me-2"></i>Add Vehicle</a>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden glass-panel">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="color: white !important;">
                    <thead style="background: rgba(255, 255, 255, 0.05);">
                        <tr class="text-white">
                            <th class="ps-4 text-white fw-900 border-0 py-4 opacity-100">MODEL</th>
                            <th class="text-white fw-900 border-0 py-4 opacity-100">VEHICLE NO.</th>
                            <th class="text-white fw-900 border-0 py-4 opacity-100">CAPACITY</th>
                            <th class="text-white fw-900 border-0 py-4 opacity-100">RENT/HR</th>
                            <th class="text-end pe-4 text-white fw-900 border-0 py-4 opacity-100">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($cars) > 0): ?>
                            <?php foreach($cars as $car): ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                                    <td class="ps-4 py-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-accent bg-opacity-10 rounded-3 p-2 me-3 text-accent text-center border border-accent border-opacity-25" style="width: 45px; height: 45px;">
                                                <i class="fas fa-car mt-1"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-white fs-6 mb-1"><?= htmlspecialchars($car['company'] . ' ' . $car['car_name']) ?></div>
                                                <div class="text-muted small fw-600" style="color: #CBD5E1 !important;"><?= htmlspecialchars($car['model']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-dark bg-opacity-75 text-white border border-secondary border-opacity-50 px-3 py-2" style="font-family: monospace; letter-spacing: 1px;"><?= htmlspecialchars($car['vehicle_number']) ?></span></td>
                                    <td><span class="badge bg-accent bg-opacity-10 text-accent border border-accent border-opacity-25 px-3 py-2 rounded-pill fw-bold"><?= htmlspecialchars($car['seating_capacity']) ?> Seats</span></td>
                                    <td class="fw-900 text-white fs-5">₹<?= number_format($car['rent_per_hour'], 0) ?><span class="text-muted small fw-normal ms-1">/hr</span></td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group gap-2">
                                            <a href="edit_car.php?id=<?= $car['id'] ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold border-opacity-25 mt-1" style="font-size: 0.75rem;">Manage</a>
                                            <a href="delete_car.php?id=<?= $car['id'] ?>" 
                                               class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold mt-1" 
                                               style="font-size: 0.75rem;"
                                               onclick="return confirm('⚠️ WARNING: This action is permanent! Are you absolutely sure you want to delete this vehicle and all its photos?');">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="bg-dark bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center p-4 mb-3 border border-secondary border-opacity-25" style="width: 100px; height: 100px;">
                                        <i class="fas fa-car fa-3x text-muted opacity-25"></i>
                                    </div>
                                    <h4 class="text-white">The garage is empty.</h4>
                                    <p class="text-muted mb-4">Add your first machine to the fleet to start earning.</p>
                                    <a href="add_car.php" class="btn btn-accent rounded-pill px-5">Host a Car</a>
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
