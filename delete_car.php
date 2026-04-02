<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isAgency()) {
    redirect('../auth/login.php');
}

$agency_id = $_SESSION['user_id'];
$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($car_id <= 0) {
    setFlashMessage('danger', 'Invalid vehicle identifier.');
    redirect('view_cars.php');
}

// 1. Verify ownership and existence
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ? AND agency_id = ?");
$stmt->execute([$car_id, $agency_id]);
$car = $stmt->fetch();

if (!$car) {
    setFlashMessage('danger', 'Vehicle not found or you do not have permission to delete it.');
    redirect('view_cars.php');
}

// 2. Check for active/upcoming bookings
$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE car_id = ? AND end_datetime >= NOW()");
$stmt->execute([$car_id]);
$active_bookings = $stmt->fetchColumn();

if ($active_bookings > 0) {
    setFlashMessage('warning', 'Cannot delete vehicle: There are active or upcoming bookings associated with it.');
    redirect('view_cars.php');
}

try {
    $pdo->beginTransaction();

    // 3. Fetch and delete photos from filesystem
    $stmt = $pdo->prepare("SELECT photo_path FROM car_photos WHERE car_id = ?");
    $stmt->execute([$car_id]);
    $photos = $stmt->fetchAll();

    foreach ($photos as $photo) {
        $file_path = __DIR__ . '/../uploads/cars/' . $photo['photo_path'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    // 4. Delete photo records from DB
    $stmt = $pdo->prepare("DELETE FROM car_photos WHERE car_id = ?");
    $stmt->execute([$car_id]);

    // 5. Delete car record
    $stmt = $pdo->prepare("DELETE FROM cars WHERE id = ?");
    $stmt->execute([$car_id]);

    $pdo->commit();
    setFlashMessage('success', 'Vehicle and all associated data have been permanently removed.');
} catch (Exception $e) {
    $pdo->rollBack();
    setFlashMessage('danger', 'An error occurred while attempting to delete the vehicle: ' . $e->getMessage());
}

redirect('view_cars.php');
