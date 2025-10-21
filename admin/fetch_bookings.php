<?php
require_once __DIR__ . '/../includes/config.php';

// Get total bookings per day (last 7 days)
$stmt = $pdo->query("
  SELECT DATE(created_at) AS day, COUNT(*) AS total_bookings
  FROM bookings
  WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
  GROUP BY DATE(created_at)
  ORDER BY day ASC
");

$labels = [];
$data = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  $labels[] = $row['day'];
  $data[] = (int)$row['total_bookings'];
}

header('Content-Type: application/json');
echo json_encode(['labels' => $labels, 'data' => $data]);
?>
