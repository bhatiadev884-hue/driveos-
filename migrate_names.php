<?php
require_once __DIR__ . '/config/database.php';

try {
    $pdo->exec("ALTER TABLE cars ADD COLUMN company VARCHAR(100) NOT NULL AFTER agency_id");
    $pdo->exec("ALTER TABLE cars ADD COLUMN car_name VARCHAR(100) NOT NULL AFTER company");
    $pdo->exec("UPDATE cars SET company='Generic', car_name='Vehicle'");
    echo "Columns added successfully.\n";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
