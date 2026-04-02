<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=car_rental_db;charset=utf8mb4", "root", "");
    echo "Connected successfully!";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
