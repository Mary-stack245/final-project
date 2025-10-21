<?php
// Enable error reporting (optional for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ Include Composer autoloader (after installing dompdf)
require_once '../vendor/autoload.php';
require_once '../includes/config.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// =========================
// 1️⃣ Fetch Data from Database
// =========================

// Booking trends (last 7 days)
$stmt = $pdo->prepare("
    SELECT DATE(booking_date) AS day, COUNT(*) AS total
    FROM bookings
    WHERE booking_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(booking_date)
    ORDER BY DATE(booking_date)
");
$stmt->execute();
$trendRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Shuttle demand (by route)
$stmt = $pdo->prepare("
    SELECT CONCAT(r.origin, ' - ', r.destination) AS route,
           COUNT(b.booking_id) AS total
    FROM routes r
    LEFT JOIN bookings b ON b.route_id = r.route_id
    GROUP BY r.route_id
    ORDER BY total DESC
");
$stmt->execute();
$demandRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Driver performance (completed trips last 30 days)
$stmt = $pdo->prepare("
    SELECT d.name AS driver, COUNT(t.trip_id) AS completed
    FROM drivers d
    LEFT JOIN trips t 
      ON t.driver_id = d.id
      AND t.status = 'Completed'
      AND t.departure_time >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY d.id
    ORDER BY completed DESC
");
$stmt->execute();
$driverRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// =========================
// 2️⃣ Generate HTML Content
// =========================
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Shuttle Booking Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 20px;
            color: #333;
        }
        h1, h2 {
            text-align: center;
            color: #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 13px;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .section-title {
            background: #007bff;
            color: white;
            padding: 8px;
            border-radius: 4px;
            margin-top: 20px;
        }
        footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: gray;
        }
    </style>
</head>
<body>

    <h1>📊 Shuttle Booking System</h1>
    <h2>Monthly Performance Report</h2>

    <div class="section-title">📅 Booking Trends (Last 7 Days)</div>
    <table>
        <thead>
            <tr><th>Date</th><th>Total Bookings</th></tr>
        </thead>
        <tbody>';
foreach ($trendRows as $row) {
    $html .= "<tr><td>{$row['day']}</td><td>{$row['total']}</td></tr>";
}
$html .= '</tbody></table>';

$html .= '
    <div class="section-title">🚐 Shuttle Demand by Route</div>
    <table>
        <thead>
            <tr><th>Route</th><th>Total Bookings</th></tr>
        </thead>
        <tbody>';
foreach ($demandRows as $row) {
    $html .= "<tr><td>{$row['route']}</td><td>{$row['total']}</td></tr>";
}
$html .= '</tbody></table>';

$html .= '
    <div class="section-title">🧑‍✈️ Driver Performance (Last 30 Days)</div>
    <table>
        <thead>
            <tr><th>Driver</th><th>Completed Trips</th></tr>
        </thead>
        <tbody>';
foreach ($driverRows as $row) {
    $html .= "<tr><td>{$row['driver']}</td><td>{$row['completed']}</td></tr>";
}
$html .= '</tbody></table>';

$html .= '
    <footer>
        Generated on ' . date('F j, Y, g:i a') . '<br>
        Shuttle Booking Management System © ' . date('Y') . '
    </footer>
</body>
</html>
';

// =========================
// 3️⃣ Create PDF
// =========================
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Stream the file to the browser
$dompdf->stream("shuttle_report_" . date('Ymd') . ".pdf", ["Attachment" => true]);
exit;
?>
