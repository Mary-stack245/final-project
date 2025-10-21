<?php
// File: /c:/xampp/htdocs/shuttlesystem/api/report_data.php

header('Content-Type: application/json');

// Database connection
$host = 'localhost';
$db   = 'shuttlesystem';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Example: Get report data (e.g., shuttle usage summary)
$sql = "SELECT shuttle_id, COUNT(*) AS total_trips, SUM(passenger_count) AS total_passengers
        FROM trips
        GROUP BY shuttle_id
        ORDER BY total_trips DESC";

$stmt = $pdo->query($sql);
$reports = $stmt->fetchAll();

echo json_encode(['reports' => $reports]);