<?php
require_once __DIR__ . '/config/database.php';

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS car_photos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        car_id INT NOT NULL,
        photo_path VARCHAR(255) NOT NULL,
        uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
    )");
    echo "car_photos table created successfully.\n";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
