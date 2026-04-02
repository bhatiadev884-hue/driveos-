<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isCustomer()) {
    redirect('../auth/login.php');
}

$customer_id = $_SESSION['user_id'];
$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($booking_id <= 0) {
    setFlashMessage('danger', 'Invalid booking identifier.');
    redirect('my_bookings.php');
}

// 1. Verify ownership and existence
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND customer_id = ?");
$stmt->execute([$booking_id, $customer_id]);
$booking = $stmt->fetch();

if (!$booking) {
    setFlashMessage('danger', 'Booking not found or you do not have permission to cancel it.');
    redirect('my_bookings.php');
}

// 2. Check if the trip has already ended
if (strtotime($booking['end_datetime']) <= time()) {
    setFlashMessage('warning', 'Cancellation failed: This trip is already completed.');
    redirect('my_bookings.php');
}

try {
    // 3. Delete the booking
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->execute([$booking_id]);

    setFlashMessage('success', 'Your booking has been successfully cancelled.');
} catch (Exception $e) {
    setFlashMessage('danger', 'An error occurred while attempting to cancel the booking: ' . $e->getMessage());
}

redirect('my_bookings.php');
