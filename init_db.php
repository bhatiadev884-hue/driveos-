<?php
$host = "localhost";
$username = "root";
$password = "";

try {
    // Connect without database to create it first
    $pdo = new PDO("mysql:host={$host};charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read and execute the SQL dump
    $sql = file_get_contents(__DIR__ . '/database.sql');
    $pdo->exec($sql);
    
    echo "Database initialized successfully.\n";
} catch(PDOException $e) {
    echo "MySQL Connection failed. Make sure MySQL (e.g. via XAMPP) is running. Error: " . $e->getMessage() . "\n";
}
?>
