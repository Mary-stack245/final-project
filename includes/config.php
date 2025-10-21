<?php
// ==============================
// Database Configuration
// ==============================

$host = 'localhost';     // Database host
$dbname = 'osbms';       // Database name
$username = 'root';      // MySQL username
$password = '';          // MySQL password (leave empty for XAMPP default)

try {
    // Create a PDO connection
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Enable exceptions
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch results as associative arrays
            PDO::ATTR_EMULATE_PREPARES   => false                   // Use real prepared statements
        ]
    );
} catch (PDOException $e) {
    // Stop execution if connection fails
    die('<h3 style="color:red;text-align:center;">Database Connection Failed:</h3> ' . $e->getMessage());
}
?>
