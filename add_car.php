<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isAgency()) {
    redirect('../auth/login.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company = sanitize($_POST['company']);
    $car_name = sanitize($_POST['car_name']);
    $model = sanitize($_POST['model']);
    $car_type = sanitize($_POST['car_type']);
    $fuel_type = sanitize($_POST['fuel_type']);
    $transmission = sanitize($_POST['transmission']);
    $vehicle_number = sanitize($_POST['vehicle_number']);
    $seating_capacity = (int) $_POST['seating_capacity'];
    $location = sanitize($_POST['location']);
    $rent_per_hour = (float) $_POST['rent_per_hour'];
    $features = sanitize($_POST['features']);
    $agency_id = $_SESSION['user_id'];
    
    $photos = $_FILES['photos'] ?? null;
    $file_count = 0;
    if ($photos && is_array($photos['name'])) {
        foreach ($photos['name'] as $name) {
            if (!empty($name)) $file_count++;
        }
    }

    if (empty($company) || empty($car_name) || empty($model) || empty($vehicle_number) || empty($location) || $seating_capacity <= 0 || $rent_per_hour <= 0) {
        $error = "Please fill all mandatory fields correctly.";
    } elseif ($file_count < 5 || $file_count > 10) {
        $error = "You must upload between 5 and 10 photos of the car.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM cars WHERE vehicle_number = ?");
        $stmt->execute([$vehicle_number]);
        if ($stmt->fetch()) {
            $error = "Vehicle number already exists in the system.";
        } else {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("INSERT INTO cars (agency_id, company, car_name, model, car_type, fuel_type, transmission, vehicle_number, seating_capacity, location, rent_per_hour, features) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$agency_id, $company, $car_name, $model, $car_type, $fuel_type, $transmission, $vehicle_number, $seating_capacity, $location, $rent_per_hour, $features]);
                $car_id = $pdo->lastInsertId();
                
                $upload_dir = __DIR__ . '/../uploads/cars/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $photo_stmt = $pdo->prepare("INSERT INTO car_photos (car_id, photo_path, is_primary) VALUES (?, ?, ?)");
                $primary_index = isset($_POST['primary_photo']) ? (int)$_POST['primary_photo'] : 0;
                
                for ($i = 0; $i < count($photos['name']); $i++) {
                    if ($photos['error'][$i] === UPLOAD_ERR_OK) {
                        $tmp_name = $photos['tmp_name'][$i];
                        $name = basename($photos['name'][$i]);
                        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                        
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                            $new_name = uniqid('car_') . '_' . $i . '.' . $ext;
                            $dest = $upload_dir . $new_name;
                            $is_primary = ($i === $primary_index) ? 1 : 0;
                            if (move_uploaded_file($tmp_name, $dest)) {
                                $photo_stmt->execute([$car_id, $new_name, $is_primary]);
                            }
                        }
                    }
                }
                
                $pdo->commit();
                setFlashMessage('success', 'Car prominently added to your fleet with all details!');
                redirect('view_cars.php');
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Failed to add car: " . $e->getMessage();
            }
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
                    <h2 class="fw-800 mb-1">Host a Car</h2>
                    <p class="text-muted mb-0">List your vehicle and start earning within minutes.</p>
                </div>
                <a href="dashboard.php" class="btn btn-outline-dark rounded-pill px-4 fw-bold">Back to Hub</a>
            </div>
            
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-primary bg-opacity-5 border-0 py-3 px-4">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-file-signature me-2"></i>Vehicle Listing Form</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data" class="mt-2" id="addCarForm">
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted">Company Make <span class="text-danger">*</span></label>
                                <input type="text" name="company" class="form-control form-control-lg bg-light border-0" placeholder="e.g. Hyundai" required value="<?= isset($_POST['company']) ? htmlspecialchars($_POST['company']) : '' ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted">Car Name <span class="text-danger">*</span></label>
                                <input type="text" name="car_name" class="form-control form-control-lg bg-light border-0" placeholder="e.g. Creta" required value="<?= isset($_POST['car_name']) ? htmlspecialchars($_POST['car_name']) : '' ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted">Model / Year <span class="text-danger">*</span></label>
                                <input type="text" name="model" class="form-control form-control-lg bg-light border-0" placeholder="e.g. 2024 SX(O)" required value="<?= isset($_POST['model']) ? htmlspecialchars($_POST['model']) : '' ?>">
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted">Vehicle Registration Number <span class="text-danger">*</span></label>
                                <input type="text" name="vehicle_number" class="form-control form-control-lg bg-light border-0" placeholder="e.g. MH-01-AB-1234" required value="<?= isset($_POST['vehicle_number']) ? htmlspecialchars($_POST['vehicle_number']) : '' ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted">Available Location (City/Hub) <span class="text-danger">*</span></label>
                                <input type="text" name="location" class="form-control form-control-lg bg-light border-0" placeholder="e.g. Andheri East, Mumbai" required value="<?= isset($_POST['location']) ? htmlspecialchars($_POST['location']) : '' ?>">
                            </div>
                        </div>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted">Car Category <span class="text-danger">*</span></label>
                                <select name="car_type" class="form-select bg-light border-0" required>
                                    <option value="Hatchback">Hatchback</option>
                                    <option value="Sedan" selected>Sedan</option>
                                    <option value="SUV">SUV</option>
                                    <option value="MUV">MUV</option>
                                    <option value="Luxury">Luxury</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted">Fuel Type <span class="text-danger">*</span></label>
                                <select name="fuel_type" class="form-select bg-light border-0" required>
                                    <option value="Petrol" selected>Petrol</option>
                                    <option value="Diesel">Diesel</option>
                                    <option value="CNG">CNG</option>
                                    <option value="Electric">Electric</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted">Transmission <span class="text-danger">*</span></label>
                                <select name="transmission" class="form-select bg-light border-0" required>
                                    <option value="Manual" selected>Manual</option>
                                    <option value="Automatic">Automatic</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted">Seating Capacity <span class="text-danger">*</span></label>
                                <select name="seating_capacity" class="form-select bg-light border-0" required>
                                    <option value="2">2 Seats</option>
                                    <option value="4">4 Seats</option>
                                    <option value="5" selected>5 Seats</option>
                                    <option value="7">7 Seats</option>
                                    <option value="8">8+ Seats</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted">Key Features</label>
                            <textarea name="features" class="form-control bg-light border-0" rows="2" placeholder="e.g. Air Conditioning, Bluetooth, Sunroof, Backup Camera"><?= isset($_POST['features']) ? htmlspecialchars($_POST['features']) : '' ?></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted">Rent Per Hour <span class="text-danger">*</span></label>
                            <div class="input-group shadow-sm rounded overflow-hidden">
                                <span class="input-group-text bg-white border-end-0 border-light"><i class="fas fa-rupee-sign text-success"></i></span>
                                <input type="number" step="0.01" min="1" name="rent_per_hour" class="form-control border-start-0 border-light ps-0" placeholder="150" required value="<?= isset($_POST['rent_per_hour']) ? htmlspecialchars($_POST['rent_per_hour']) : '' ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted"><i class="fas fa-images me-2 text-primary"></i>Upload Vehicle Photos <span class="text-danger">*</span></label>
                            <div class="p-4 border border-2 border-dashed rounded-4 bg-light text-center">
                                <input type="file" id="car_photos" name="photos[]" multiple accept="image/jpeg, image/png, image/webp" class="form-control bg-white py-2 mb-2" required>
                                <small class="text-muted d-block mb-3">Upload exactly <strong>between 5 and 10 clear images</strong>. After selecting, pick your primary photo.</small>
                                
                                <!-- Photo Previews Container -->
                                <div id="photoPreviews" class="row g-3 justify-content-center mt-2"></div>
                                
                                <div id="photoError" class="text-danger mt-3 fw-bold" style="display:none; font-size: 0.9em;"><i class="fas fa-times-circle me-1"></i>Please select between 5 and 10 photos!</div>
                            </div>
                        </div>

                        <style>
                            .preview-card {
                                position: relative;
                                cursor: pointer;
                                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                                border-radius: 16px;
                                overflow: hidden;
                            }
                            .preview-card img {
                                height: 140px;
                                width: 100%;
                                object-fit: cover;
                                border: 3px solid transparent;
                            }
                            .preview-card.selected img {
                                border-color: var(--accent-color);
                                transform: scale(1.05);
                            }
                            .primary-badge {
                                position: absolute;
                                top: 12px;
                                right: 12px;
                                display: none;
                                background: var(--accent-color) !important;
                                font-size: 0.7rem;
                                text-transform: uppercase;
                                letter-spacing: 1px;
                            }
                            .preview-card.selected .primary-badge {
                                display: block;
                                animation: fadeIn 0.3s ease;
                            }
                            .preview-radio {
                                position: absolute;
                                opacity: 0;
                            }
                        </style>
                        
                        <button type="submit" class="btn btn-accent btn-lg w-100 py-3 rounded-4 shadow-sm fw-800 text-uppercase mt-4" style="letter-spacing: 1.5px;">Publish Listing</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const photoInput = document.getElementById('car_photos');
const previewsContainer = document.getElementById('photoPreviews');

photoInput.addEventListener('change', function() {
    previewsContainer.innerHTML = '';
    const files = Array.from(this.files);
    
    if (files.length > 0) {
        files.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-3 col-lg-2';
                col.innerHTML = `
                    <label class="preview-card w-100 ${index === 0 ? 'selected' : ''}" id="preview_label_${index}">
                        <input type="radio" name="primary_photo" value="${index}" class="preview-radio" ${index === 0 ? 'checked' : ''} onchange="updatePrimarySelection(${index})">
                        <img src="${e.target.result}" class="w-100 shadow-sm">
                        <span class="badge bg-primary primary-badge rounded-pill shadow-sm">Primary</span>
                    </label>
                `;
                previewsContainer.appendChild(col);
            }
            reader.readAsDataURL(file);
        });
    }
});

function updatePrimarySelection(index) {
    document.querySelectorAll('.preview-card').forEach(card => card.classList.remove('selected'));
    document.getElementById('preview_label_' + index).classList.add('selected');
}

document.getElementById('addCarForm').addEventListener('submit', function(e) {
    const files = photoInput.files;
    const errDiv = document.getElementById('photoError');
    if (files.length < 5 || files.length > 10) {
        e.preventDefault();
        errDiv.style.display = 'block';
    } else {
        errDiv.style.display = 'none';
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
