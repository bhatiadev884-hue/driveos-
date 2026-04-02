<?php
require_once __DIR__ . '/config/database.php';

try {
    $pdo->exec("ALTER TABLE cars 
        ADD COLUMN car_type VARCHAR(50) DEFAULT 'Sedan' AFTER model,
        ADD COLUMN fuel_type VARCHAR(50) DEFAULT 'Petrol' AFTER car_type,
        ADD COLUMN transmission VARCHAR(50) DEFAULT 'Manual' AFTER fuel_type,
        ADD COLUMN location VARCHAR(255) DEFAULT 'Not Specified' AFTER seating_capacity,
        ADD COLUMN features TEXT NULL AFTER location");
    echo "cars table updated successfully.\n";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
