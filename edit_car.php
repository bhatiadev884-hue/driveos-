<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isAgency()) {
    redirect('../auth/login.php');
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ? AND agency_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$car = $stmt->fetch();

if (!$car) {
    setFlashMessage('danger', 'Car not found or unauthorized.');
    redirect('view_cars.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company = sanitize($_POST['company']);
    $car_name = sanitize($_POST['car_name']);
    $model = sanitize($_POST['model']);
    $car_type = sanitize($_POST['car_type']);
    $fuel_type = sanitize($_POST['fuel_type']);
    $transmission = sanitize($_POST['transmission']);
    $seating_capacity = (int) $_POST['seating_capacity'];
    $location = sanitize($_POST['location']);
    $rent_per_hour = (float) $_POST['rent_per_hour'];
    $features = sanitize($_POST['features']);

    if (empty($company) || empty($car_name) || empty($model) || empty($location) || $seating_capacity <= 0 || $rent_per_hour <= 0) {
        $error = "Please fill all fields correctly.";
    } else {
        $stmt = $pdo->prepare("UPDATE cars SET company = ?, car_name = ?, model = ?, car_type = ?, fuel_type = ?, transmission = ?, seating_capacity = ?, location = ?, rent_per_hour = ?, features = ? WHERE id = ? AND agency_id = ?");
        if ($stmt->execute([$company, $car_name, $model, $car_type, $fuel_type, $transmission, $seating_capacity, $location, $rent_per_hour, $features, $id, $_SESSION['user_id']])) {
            setFlashMessage('success', 'Car updated successfully!');
            redirect('view_cars.php');
        } else {
            $error = "Failed to update car.";
        }
    }
}
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

    <div class="row justify-content-center">
        <div class="col-lg-10 fade-in">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-800 mb-1">Edit Listing</h2>
                    <p class="text-muted mb-0">Refine your vehicle details and pricing on DriveOS.</p>
                </div>
                <a href="view_cars.php" class="btn btn-outline-dark rounded-pill px-4 fw-bold">Back to Fleet</a>
            </div>
            
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-primary bg-opacity-5 border-0 py-3 px-4">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-edit me-2"></i>Edit Vehicle Details</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="mt-2">

                        <div class="row g-4 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted">Company Make <span class="text-danger">*</span></label>
                                <input type="text" name="company" class="form-control bg-light border-0" required value="<?= htmlspecialchars($car['company']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted">Car Name <span class="text-danger">*</span></label>
                                <input type="text" name="car_name" class="form-control bg-light border-0" required value="<?= htmlspecialchars($car['car_name']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted">Model / Year <span class="text-danger">*</span></label>
                                <input type="text" name="model" class="form-control bg-light border-0" required value="<?= htmlspecialchars($car['model']) ?>">
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted">Vehicle Registration Number</label>
                                <input type="text" class="form-control bg-light border-0 text-muted" value="<?= htmlspecialchars($car['vehicle_number']) ?>" disabled>
                                <small class="text-muted">Vehicle Number cannot be modified once hosted.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted">Available Location (City/Hub) <span class="text-danger">*</span></label>
                                <input type="text" name="location" class="form-control bg-light border-0" required value="<?= htmlspecialchars($car['location'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted">Car Category <span class="text-danger">*</span></label>
                                <select name="car_type" class="form-select bg-light border-0" required>
                                    <option value="Hatchback" <?= $car['car_type']=='Hatchback'?'selected':'' ?>>Hatchback</option>
                                    <option value="Sedan" <?= $car['car_type']=='Sedan'?'selected':'' ?>>Sedan</option>
                                    <option value="SUV" <?= $car['car_type']=='SUV'?'selected':'' ?>>SUV</option>
                                    <option value="MUV" <?= $car['car_type']=='MUV'?'selected':'' ?>>MUV</option>
                                    <option value="Luxury" <?= $car['car_type']=='Luxury'?'selected':'' ?>>Luxury</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted">Fuel Type <span class="text-danger">*</span></label>
                                <select name="fuel_type" class="form-select bg-light border-0" required>
                                    <option value="Petrol" <?= $car['fuel_type']=='Petrol'?'selected':'' ?>>Petrol</option>
                                    <option value="Diesel" <?= $car['fuel_type']=='Diesel'?'selected':'' ?>>Diesel</option>
                                    <option value="CNG" <?= $car['fuel_type']=='CNG'?'selected':'' ?>>CNG</option>
                                    <option value="Electric" <?= $car['fuel_type']=='Electric'?'selected':'' ?>>Electric</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted">Transmission <span class="text-danger">*</span></label>
                                <select name="transmission" class="form-select bg-light border-0" required>
                                    <option value="Manual" <?= $car['transmission']=='Manual'?'selected':'' ?>>Manual</option>
                                    <option value="Automatic" <?= $car['transmission']=='Automatic'?'selected':'' ?>>Automatic</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted">Seating Capacity <span class="text-danger">*</span></label>
                                <select name="seating_capacity" class="form-select bg-light border-0" required>
                                    <option value="2" <?= $car['seating_capacity']==2?'selected':'' ?>>2 Seats</option>
                                    <option value="4" <?= $car['seating_capacity']==4?'selected':'' ?>>4 Seats</option>
                                    <option value="5" <?= $car['seating_capacity']==5?'selected':'' ?>>5 Seats</option>
                                    <option value="7" <?= $car['seating_capacity']==7?'selected':'' ?>>7 Seats</option>
                                    <option value="8" <?= $car['seating_capacity']==8?'selected':'' ?>>8+ Seats</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted">Key Features</label>
                            <textarea name="features" class="form-control bg-light border-0" rows="2"><?= htmlspecialchars($car['features'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="mb-5">
                            <label class="form-label fw-semibold text-muted">Rent Per Hour <span class="text-danger">*</span></label>
                            <div class="input-group shadow-sm rounded overflow-hidden">
                                <span class="input-group-text bg-white border-end-0 border-light"><i class="fas fa-rupee-sign text-success"></i></span>
                                <input type="number" step="0.01" min="1" name="rent_per_hour" class="form-control border-start-0 border-light ps-0" required value="<?= htmlspecialchars($car['rent_per_hour']) ?>">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-accent btn-lg w-100 py-3 rounded-4 shadow-sm fw-800 text-uppercase mt-4" style="letter-spacing: 1.5px;">Update Listing</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
