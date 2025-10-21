<?php
// api/revenue.php
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

$range = $_GET['range'] ?? 'weekly'; // daily|weekly|monthly
if ($range === 'daily') {
    // last 24 hours by hour
    $stmt = $pdo->prepare("SELECT HOUR(paid_at) as h, SUM(amount) as total FROM payments WHERE paid_at >= DATE_SUB(NOW(), INTERVAL 1 DAY) GROUP BY h ORDER BY h");
    $stmt->execute();
    $rows = $stmt->fetchAll();
    json_response(['range'=>'daily','data'=>$rows]);
}
if ($range === 'weekly') {
    $stmt = $pdo->prepare("SELECT DATE(paid_at) as day, SUM(amount) as total FROM payments WHERE paid_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY day ORDER BY day");
    $stmt->execute();
    json_response(['range'=>'weekly','data'=>$stmt->fetchAll()]);
}
if ($range === 'monthly') {
    $stmt = $pdo->prepare("SELECT DATE_FORMAT(paid_at,'%Y-%m') as month, SUM(amount) as total FROM payments WHERE paid_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) GROUP BY month ORDER BY month");
    $stmt->execute();
    json_response(['range'=>'monthly','data'=>$stmt->fetchAll()]);
}
json_response(['error'=>'Invalid range'],400);
