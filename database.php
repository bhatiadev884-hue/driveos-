<?php
// config/database.php

$host = "localhost";
$db_name = "car_rental_db";
$username = "root"; // Update for hosting
$password = "";     // Update for hosting

try {
    $pdo = new PDO("mysql:host={$host};dbname={$db_name};charset=utf8mb4", $username, $password);
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Fetch result as an associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $exception) {
    die("Database Connection Error: " . $exception->getMessage());
}
?>
