<?php
require_once __DIR__ . '/../includes/config.php';

// Fetch last 7 days of bookings
$bookingsStmt = $pdo->query("
  SELECT DATE(created_at) AS day, COUNT(*) AS total_bookings
  FROM bookings
  WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
  GROUP BY day
  ORDER BY day ASC
");
$bookingsData = $bookingsStmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Fetch last 7 days of revenue
$revenueStmt = $pdo->query("
  SELECT DATE(created_at) AS day, SUM(amount) AS total_revenue
  FROM payments
  WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
  GROUP BY day
  ORDER BY day ASC
");
$revenueData = $revenueStmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Combine into consistent labels (past 7 days)
$labels = [];
$dataBookings = [];
$dataRevenue = [];

for ($i = 6; $i >= 0; $i--) {
  $day = date('Y-m-d', strtotime("-$i days"));
  $labels[] = $day;
  $dataBookings[] = $bookingsData[$day] ?? 0;
  $dataRevenue[] = $revenueData[$day] ?? 0;
}

echo json_encode([
  'labels' => $labels,
  'bookings' => $dataBookings,
  'revenue' => $dataRevenue
]);
?>
