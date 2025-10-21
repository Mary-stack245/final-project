<?php
require_once __DIR__.'/../includes/config.php';
// simple search API
$q = $_GET['q'] ?? '';
if($q){
$stmt = $pdo->prepare('SELECT s.*, r.name as route_name, r.origin, r.destination FROM schedules s JOIN routes r ON s.route_id=r.id WHERE r.origin LIKE ? OR r.destination LIKE ? AND s.departure_datetime>=NOW()');
$stmt->execute(["%$q%","%$q%"]); $rows = $stmt->fetchAll();
header('Content-Type: application/json'); echo json_encode($rows); exit;
}