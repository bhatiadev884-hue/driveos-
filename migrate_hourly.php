<?php
require_once __DIR__ . '/config/database.php';

try {
    // Modify cars table
    $pdo->exec("ALTER TABLE cars CHANGE rent_per_hour rent_per_hour DECIMAL(10,2) NOT NULL");
    
    // Modify bookings table securely handling existing data if any
    $pdo->exec("ALTER TABLE bookings ADD COLUMN start_datetime DATETIME NULL AFTER customer_id");
    $pdo->exec("ALTER TABLE bookings ADD COLUMN end_datetime DATETIME NULL AFTER start_datetime");
    $pdo->exec("ALTER TABLE bookings ADD COLUMN hours INT NULL AFTER end_datetime");
    
    // Migrate old data if any (just approximate to 12 PM start for existing days)
    $pdo->exec("UPDATE bookings SET start_datetime = CONCAT(start_date, ' 12:00:00'), end_datetime = DATE_ADD(CONCAT(start_date, ' 12:00:00'), INTERVAL days DAY), hours = days * 24 WHERE start_date IS NOT NULL");
    
    // Enforce NOT NULL and drop obsolete columns
    $pdo->exec("ALTER TABLE bookings MODIFY start_datetime DATETIME NOT NULL");
    $pdo->exec("ALTER TABLE bookings MODIFY end_datetime DATETIME NOT NULL");
    $pdo->exec("ALTER TABLE bookings MODIFY hours INT NOT NULL");
    $pdo->exec("ALTER TABLE bookings DROP COLUMN start_date");
    $pdo->exec("ALTER TABLE bookings DROP COLUMN days");

    echo "Hourly booking schema migrated successfully.\n";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
