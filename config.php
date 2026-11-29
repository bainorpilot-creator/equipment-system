<?php
$host = 'localhost';
$dbName = 'equipment_db';
$username = 'root';      // XAMPP default. Change if your instructor gave other credentials.
$password = '';          // XAMPP default is an empty password.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php.');
}