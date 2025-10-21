<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../includes/config.php'; // Database connection

// ===============================
// 1️⃣ Booking trends (last 7 days)
// ===============================
$stmt = $pdo->prepare("
    SELECT DATE(booking_date) AS day, COUNT(*) AS total
    FROM bookings
    WHERE booking_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(booking_date)
    ORDER BY DATE(booking_date)
");
$stmt->execute();
$rows = $stmt->fetchAll();
$trend_labels = [];
$trend_data = [];
$dayMap = [];
foreach ($rows as $r) {
    $trend_labels[] = date('D', strtotime($r['day']));
    $trend_data[] = (int)$r['total'];
    $dayMap[$r['day']] = true;
}
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    if (!isset($dayMap[$d])) {
        $trend_labels[] = date('D', strtotime($d));
        $trend_data[] = 0;
    }
}

// ===============================
// 2️⃣ Shuttle demand (bookings per route)
// ===============================
$stmt = $pdo->prepare("
    SELECT 
        CONCAT(r.origin, ' - ', r.destination) AS route,
        COUNT(b.booking_id) AS total
    FROM routes r
    LEFT JOIN bookings b ON b.route_id = r.route_id
    GROUP BY r.route_id
    ORDER BY total DESC
");
$stmt->execute();
$demand_rows = $stmt->fetchAll();
$demand_labels = array_column($demand_rows, 'route');
$demand_data   = array_map('intval', array_column($demand_rows, 'total'));

// ===============================
// 3️⃣ Driver performance (completed trips per driver last 30 days)
// ===============================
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
$driver_rows = $stmt->fetchAll();
$driver_labels = array_column($driver_rows, 'driver');
$driver_data   = array_map('intval', array_column($driver_rows, 'completed'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>📊 Reports - Shuttle Booking System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #e3f2fd, #f8f9fa);
      margin: 0;
      padding: 0;
      color: #2c3e50;
    }

    header {
      background: linear-gradient(90deg, #ff00c8ff, #00c6ff);
      color: #fff;
      text-align: center;
      padding: 20px 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    header h2 {
      margin: 0;
      font-size: 1.9rem;
      letter-spacing: 0.5px;
    }

    .export-btn {
      display: flex;
      justify-content: center;
      padding: 15px;
      background: #f0f3f7;
      position: sticky;
      top: 70px;
      z-index: 9;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .export-btn button {
      background: linear-gradient(135deg, #007bff, #00b4d8);
      color: #fff;
      border: none;
      padding: 10px 25px;
      border-radius: 50px;
      cursor: pointer;
      font-size: 15px;
      font-weight: 500;
      box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
      transition: all 0.3s ease;
    }

    .export-btn button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
    }

    .charts {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
      gap: 30px;
      padding: 30px;
    }

    .chart-card {
      background: linear-gradient(135deg, #ffffff, #f3f7fa);
      border-radius: 20px;
      padding: 25px 30px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .chart-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 14px 28px rgba(0,0,0,0.12);
    }

    .chart-card h3 {
      font-size: 1.2rem;
      color: #007bff;
      margin-bottom: 15px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .chart-card canvas {
      width: 100% !important;
      height: 300px !important;
    }

    footer {
      text-align: center;
      font-size: 0.9rem;
      color: #777;
      padding: 20px 0;
      border-top: 1px solid #ddd;
      background: #f8f9fa;
    }

    @media (max-width: 768px) {
      header h2 { font-size: 1.4rem; }
      .chart-card h3 { font-size: 1rem; }
      .chart-card canvas { height: 240px !important; }
    }
  </style>
</head>
<body>

  <header>
    <h2>🚍 Shuttle Booking System - Analytics Dashboard</h2>
  </header>

  <div class="export-btn">
    <button id="exportPDF">📄 Export Dashboard to PDF</button>
  </div>

  <div class="charts">
    <div class="chart-card">
      <h3>📅 Booking Trends (Last 7 Days)</h3>
      <canvas id="bookingsChart"></canvas>
    </div>

    <div class="chart-card">
      <h3>🚐 Shuttle Demand (by Route)</h3>
      <canvas id="routesChart"></canvas>
    </div>

    <div class="chart-card">
      <h3>🧑‍✈️ Driver Performance (Last 30 Days)</h3>
      <canvas id="driversChart"></canvas>
    </div>
  </div>

  <footer>
    &copy; <?= date('Y') ?> Shuttle Booking Management System — All Rights Reserved
  </footer>

  <script>
    const bookingLabels = <?= json_encode(array_values($trend_labels)) ?>;
    const bookingData   = <?= json_encode(array_values($trend_data)) ?>;
    const demandLabels  = <?= json_encode($demand_labels) ?>;
    const demandData    = <?= json_encode($demand_data) ?>;
    const driverLabels  = <?= json_encode($driver_labels) ?>;
    const driverData    = <?= json_encode($driver_data) ?>;

    const COLORS = {
      blue: "#3131afff",
      green: "#28a745",
      orange: "#ff9800",
      bgBlue: "rgba(0, 47, 255, 0.2)",
      bgGreen: "rgba(40,167,69,0.2)",
      bgOrange: "rgba(255,152,0,0.2)"
    };

    new Chart(document.getElementById("bookingsChart"), {
      type: "line",
      data: {
        labels: bookingLabels,
        datasets: [{
          label: "Bookings",
          data: bookingData,
          borderColor: COLORS.blue,
          backgroundColor: COLORS.bgBlue,
          tension: 0.4,
          fill: true
        }]
      },
      options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById("routesChart"), {
      type: "bar",
      data: {
        labels: demandLabels,
        datasets: [{
          label: "Bookings per Route",
          data: demandData,
          backgroundColor: COLORS.green
        }]
      },
      options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById("driversChart"), {
      type: "bar",
      data: {
        labels: driverLabels,
        datasets: [{
          label: "Completed Trips",
          data: driverData,
          backgroundColor: COLORS.orange
        }]
      },
      options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
  </script>

  <!-- 📦 PDF Export -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script>
  document.getElementById('exportPDF').addEventListener('click', async () => {
    const { jsPDF } = window.jspdf;
    const dashboard = document.body;
    const canvas = await html2canvas(dashboard, { scale: 2 });

    const imgData = canvas.toDataURL('image/png');
    const pdf = new jsPDF('p', 'mm', 'a4');

    const imgWidth = 210;
    const pageHeight = 297;
    const imgHeight = canvas.height * imgWidth / canvas.width;
    let heightLeft = imgHeight;
    let position = 0;

    pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
    heightLeft -= pageHeight;

    while (heightLeft > 0) {
      position = heightLeft - imgHeight;
      pdf.addPage();
      pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
      heightLeft -= pageHeight;
    }

    pdf.save('Shuttle_Reports.pdf');
  });
  </script>

</body>
</html>
